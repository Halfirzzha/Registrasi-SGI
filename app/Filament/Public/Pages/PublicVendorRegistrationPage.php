<?php

declare(strict_types=1);

namespace App\Filament\Public\Pages;

use App\Events\VendorRegistered;
use App\Providers\AppServiceProvider;
use App\Http\Requests\VendorRegistrationRequest;
use App\Models\MasterVendor;
use Asmit\FilamentUpload\Enums\PdfViewFit;
use Asmit\FilamentUpload\Forms\Components\AdvancedFileUpload;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use DanHarrin\LivewireRateLimiting\WithRateLimiting;
use Filament\Forms\Components\Actions\Action as WizardAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\CanUseDatabaseTransactions;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\IconPosition;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PublicVendorRegistrationPage extends Page
{
    use CanUseDatabaseTransactions;
    use InteractsWithFormActions;
    use WithRateLimiting;

    private const int SUBMIT_RATE_LIMIT = 2;

    /** @var view-string */
    protected static string $view = 'filament-panels::pages.auth.register';

    protected static string $layout = 'filament-panels::components.layout.simple';

    protected static bool $shouldRegisterNavigation = false;

    protected ?string $maxContentWidth = 'full';

    public ?array $data = [];

    /** Unix timestamp when the form page was first loaded — used for bot timing detection. */
    public int $formLoadedAt = 0;

    public function mount(): void
    {
        // Record page load time. Submissions arriving in < 3 s are rejected as bots.
        $this->formLoadedAt = now()->unix();

        $this->form->fill([
            'vendor_code_suffix' => null,
            'public_consent' => false,
            '_turnstile_token' => null,
            'entity_type' => 'badan_hukum',
            'vendor_status' => 'pending',
            'registration_source' => 'public_form',
            'company_status' => 'non_pkp',
            'income_tax_status' => 'pph_23_2_jasa',
            'fleet_ownership' => 'campuran',
            'total_fleet_own' => 0,
            'total_fleet_subcontractor' => 0,
            'legal_document_files' => [],
            'additional_documents' => [],
            'fleet_details' => [
                [
                    'vehicle_type' => null,
                    'tonase' => null,
                    'total_unit' => null,
                ],
            ],
            'pic_details' => [
                'owner_executive' => [$this->emptyPicRow()],
                'vendor_management' => [$this->emptyPicRow()],
                'operational' => [$this->emptyPicRow()],
                'proof_of_delivery' => [$this->emptyPicRow()],
                'finance' => [$this->emptyPicRow()],
            ],
        ]);
    }

    public function register(): void
    {
        // ── Honeypot check ────────────────────────────────────────────────────
        // The _hp_website field is visually hidden via CSS. Real users never fill
        // it. Bots that crawl and auto-fill forms will populate it.
        // Silent return (no error) so bots get no feedback about detection.
        if (filled($this->data['_hp_website'] ?? null)) {
            \Illuminate\Support\Facades\Log::warning('[PT Strategis Global Industri] Honeypot triggered on vendor registration.', [
                'ip' => request()->ip(),
            ]);

            return;
        }

        // ── Timing check ──────────────────────────────────────────────────────
        // A form spanning 6 wizard steps cannot be legitimately submitted in
        // under 3 seconds. Instant submissions are bot activity.
        if ($this->formLoadedAt > 0 && (now()->unix() - $this->formLoadedAt) < 3) {
            \Illuminate\Support\Facades\Log::warning('[PT Strategis Global Industri] Timing check failed on vendor registration (too fast).', [
                'ip'            => request()->ip(),
                'elapsed_secs'  => now()->unix() - $this->formLoadedAt,
            ]);

            return;
        }

        try {
            $rawState = $this->form->getState();

            Validator::make(
                $rawState,
                [
                    'vendor_code_suffix' => ['required', 'regex:/^[A-Za-z]{3}$/'],
                    'public_consent' => ['accepted'],
                ],
                [
                    'vendor_code_suffix.required' => 'Vendor Code wajib diisi.',
                    'vendor_code_suffix.regex' => 'Vendor Code harus tepat 3 huruf (A-Z).',
                    'public_consent.accepted' => 'Anda wajib menyetujui pernyataan persetujuan sebelum mengirim registrasi.',
                ],
            )->validate();

            if ($this->isTurnstileEnabled()) {
                $turnstileToken = (string) ($rawState['_turnstile_token'] ?? '');

                if (! $this->verifyTurnstileToken($turnstileToken)) {
                    Notification::make()
                        ->title('Verifikasi keamanan gagal')
                        ->body('Validasi Turnstile tidak berhasil. Muat ulang widget lalu coba lagi.')
                        ->danger()
                        ->send();

                    return;
                }
            }

            // ── Per-session rate limit (existing) ───────────────────────────
            $this->rateLimit(self::SUBMIT_RATE_LIMIT);

            // ── Per-IP rate limit (additional layer) ─────────────────────────
            // Protects against bots that bypass session-based limit by
            // opening new tabs or clearing cookies.
            // Limit: 10 submissions per IP per hour.
            $ipKey = 'vendor-registration:'.hash_hmac(
                'sha256',
                (string) request()->ip(),
                (string) config('app.key', 'portalpro-sgi'),
            );
            if (RateLimiter::tooManyAttempts($ipKey, 10)) {
                $seconds = RateLimiter::availableIn($ipKey);

                Notification::make()
                    ->title('Terlalu banyak percobaan dari jaringan ini')
                    ->body("Silakan coba lagi dalam {$seconds} detik.")
                    ->danger()
                    ->send();

                return;
            }
            RateLimiter::hit($ipKey, 3600);

            $request = new VendorRegistrationRequest;
            $sanitized = VendorRegistrationRequest::sanitize($rawState);
            $rules = $request->rules();
            $rules['company_status'] = ['required', Rule::in(array_keys(MasterVendor::companyStatusOptions()))];
            $rules['income_tax_status'] = ['required', Rule::in(array_keys(MasterVendor::incomeTaxStatusOptions()))];
            $rules['skb_file_path'] = [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(static fn () => str_starts_with((string) ($sanitized['income_tax_status'] ?? ''), 'skb_')),
            ];
            $rules['skb_expired_at'] = [
                'nullable',
                'date',
                Rule::requiredIf(static fn () => str_starts_with((string) ($sanitized['income_tax_status'] ?? ''), 'skb_')),
            ];
            $validated = Validator::make($sanitized, $rules, $request->messages())->validate();

            // Code generation is intentionally inside wrapInDatabaseTransaction so that
            // nextVendorCodeSequence() runs within the same DB transaction that holds
            // the lockForUpdate() row lock, preventing concurrent duplicate codes.
            $suffix = (string) ($rawState['vendor_code_suffix'] ?? '');

            $vendor = $this->wrapInDatabaseTransaction(function () use ($validated, $suffix): MasterVendor {
                $validated['code'] = MasterVendor::composeVendorCodeFromSuffix($suffix);

                return MasterVendor::create($this->prepareVendorPayload($validated));
            });

            event(new VendorRegistered($vendor));

            try {
                $httpRequest = request();
                $device      = AppServiceProvider::buildDeviceMetadata($httpRequest);

                activity()
                    ->performedOn($vendor)
                    ->tap(static fn ($log) => $log->event = 'vendor.registered')
                    ->withProperties([
                        'summary'          => 'Vendor baru mendaftar via public portal',
                        'vendor_code'      => $vendor->code,
                        'vendor_name'      => $vendor->vendor_name,
                        'entity_type'      => $vendor->entity_type,
                        'registration_source' => 'public_form',
                        'consent'          => [
                            'given'           => (bool) ($rawState['public_consent'] ?? false),
                            'consent_required' => true,
                            'note'            => 'Portal publik memerlukan persetujuan syarat & kebijakan privasi.',
                        ],
                        'device'           => $device,
                    ])
                    ->log('Vendor baru mendaftar via public portal');
            } catch (\Throwable) {
                // Jangan biarkan logging error menggagalkan registrasi.
            }

            Notification::make()
                ->title('Registrasi berhasil dikirim')
                ->body('Data vendor telah tersimpan dan akan diverifikasi oleh tim internal SGI.')
                ->success()
                ->send();

            session()->flash('public_vendor_registered_code', (string) $vendor->code);

            $this->redirect(
                VendorRegistrationSuccessPage::getUrl(
                    parameters: ['code' => $vendor->code],
                    panel: Filament::getCurrentPanel()?->getId(),
                ),
                navigate: true,
            );
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title('Terlalu banyak percobaan')
                ->body("Silakan coba lagi dalam {$exception->secondsUntilAvailable} detik.")
                ->danger()
                ->send();
        } catch (\Illuminate\Validation\ValidationException $exception) {
            // Re-throw so Filament/Livewire renders inline field-level errors
            // instead of the generic "Registrasi belum dapat diproses" notification.
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            // Show a more actionable message based on exception type.
            // InvalidArgumentException comes from the MasterVendor saving observer
            // (e.g. NPWP format invalid, KTP missing, fleet ownership mismatch).
            $body = $exception instanceof \InvalidArgumentException
                ? $exception->getMessage()
                : 'Terjadi kendala saat menyimpan data. Silakan periksa seluruh field lalu coba kembali.';

            Notification::make()
                ->title('Registrasi belum dapat diproses')
                ->body($body)
                ->danger()
                ->send();
        }
    }

    public static function getSlug(): string
    {
        return '';
    }

    public function getTitle(): string
    {
        return 'Registrasi Vendor SGI';
    }

    public function getHeading(): string
    {
        return 'Vendor & Transporter Onboarding Portal';
    }

    public function getSubheading(): string
    {
        return 'Lengkapi seluruh data master vendor secara bertahap. Pengajuan akan masuk ke antrean verifikasi internal SGI tanpa proses login.';
    }

    public function hasLogo(): bool
    {
        return true;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // ── Honeypot ─────────────────────────────────────────────────
                // Rendered in DOM but hidden via CSS — real users never see or
                // fill this field. Auto-fill bots will populate it, triggering
                // silent rejection in register(). Must NOT be type="hidden"
                // (bots skip those). aria-hidden keeps screen readers unaffected.
                TextInput::make('_hp_website')
                    ->label('')
                    ->hiddenLabel()
                    ->dehydrated(false)
                    ->columnSpanFull()
                    ->extraAttributes([
                        'tabindex'     => '-1',
                        'autocomplete' => 'nope',
                        'aria-hidden'  => 'true',
                    ])
                    ->extraFieldWrapperAttributes([
                        'style'      => 'position:absolute!important;left:-9999px!important;top:-9999px!important;width:1px!important;height:1px!important;opacity:0!important;pointer-events:none!important;overflow:hidden!important;',
                        'aria-hidden' => 'true',
                    ]),

                Wizard::make([
                    $this->coreIdentityStep(),
                    $this->contactAndBankingStep(),
                    $this->legalIdentityStep(),
                    $this->taxComplianceStep(),
                    $this->transporterStep(),
                    $this->picStructureStep(),
                ])
                    ->columnSpanFull()
                    ->persistStepInQueryString('register_step')
                    ->startOnStep(1)
                    ->nextAction(static fn (WizardAction $action): WizardAction => $action
                        ->label('Lanjut')
                        ->icon('heroicon-m-arrow-right')
                        ->iconPosition(IconPosition::After))
                    ->previousAction(static fn (WizardAction $action): WizardAction => $action
                        ->label('Kembali')
                        ->icon('heroicon-m-arrow-left'))
                    ->submitAction(new HtmlString(Blade::render(<<<'HTML'
<x-filament::button
    color="primary"
    icon="heroicon-m-paper-airplane"
    icon-position="after"
    type="submit"
    wire:target="register"
    wire:loading.attr="disabled"
    class="w-full sm:w-auto"
>
    <span wire:loading.remove wire:target="register">Kirim Registrasi Vendor</span>
    <span wire:loading wire:target="register">Sedang mengirim...</span>
</x-filament::button>
HTML
                    ))),
            ])
            ->columns(1)
            ->statePath('data');
    }

    private function isTurnstileEnabled(): bool
    {
        return (bool) config('services.turnstile.enabled', false);
    }

    private function verifyTurnstileToken(?string $token): bool
    {
        if (! $this->isTurnstileEnabled()) {
            return true;
        }

        if ((bool) config('services.turnstile.test_mode', false)) {
            return hash_equals(
                (string) config('services.turnstile.test_token', 'k6-turnstile-valid-token'),
                (string) ($token ?? ''),
            );
        }

        $secretKey = (string) config('services.turnstile.secret_key', '');

        if (blank($secretKey) || blank($token)) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(6)
                ->post((string) config('services.turnstile.verify_url', 'https://challenges.cloudflare.com/turnstile/v0/siteverify'), [
                    'secret' => $secretKey,
                    'response' => $token,
                    'remoteip' => request()->ip(),
                ]);

            if (! $response->ok()) {
                return false;
            }

            return (bool) data_get($response->json(), 'success', false);
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareVendorPayload(array $data): array
    {
        // Normalize optional array fields: empty array → null so the DB column
        // (now nullable) stores a clean NULL rather than a meaningless '[]'.
        // The model casts these back to [] on read, so consumers are unaffected.
        foreach (['legal_document_files', 'additional_documents'] as $field) {
            if (isset($data[$field]) && is_array($data[$field]) && count($data[$field]) === 0) {
                $data[$field] = null;
            }
        }

        return array_merge(
            $data,
            [
                'vendor_status'      => 'pending',
                'registration_source' => 'public_form',
                'transporter_manager' => null,
            ],
        );
    }

    private function coreIdentityStep(): Step
    {
        return Step::make('Identitas Utama')
            ->icon('heroicon-o-building-office-2')
            ->description('Identitas inti vendor dan narasi profil perusahaan.')
            ->schema([
                Section::make('Identitas Utama')
                    ->icon('heroicon-o-identification')
                    ->description('Informasi identitas utama untuk pembentukan master vendor.')
                    ->schema([
                        Select::make('entity_type')
                            ->label('Jenis Entitas')
                            ->required()
                            ->default('badan_hukum')
                            ->native(false)
                            ->searchable()
                            ->prefixIcon('heroicon-m-identification')
                            ->options($this->entityTypeOptions())
                            ->columnSpan(1),
                        TextInput::make('vendor_code_suffix')
                            ->label('Kode Vendor')
                            ->required()
                            ->minLength(3)
                            ->maxLength(3)
                            ->rule('regex:/^[A-Za-z]{3}$/')
                            ->prefixIcon('heroicon-m-qr-code')
                            ->helperText('Masukkan 3 huruf kode vendor. Contoh: PT Strategis Global Industri menggunakan kode SGI.')
                            ->live(onBlur: true)
                            ->afterStateUpdated(static function (?string $state, callable $set): void {
                                $set('vendor_code_suffix', strtoupper(substr((string) $state, 0, 3)));
                            })
                            ->extraInputAttributes([
                                'maxlength' => 3,
                                'oninput' => 'this.value = this.value.replace(/[^a-zA-Z]/g, "").slice(0, 3).toUpperCase()',
                                'style' => 'text-transform: uppercase;',
                                'aria-label' => 'Vendor Code',
                            ])
                            ->columnSpan(1),
                        TextInput::make('vendor_name')
                            ->label('Nama Vendor')
                            ->required()
                            ->maxLength(255)
                            ->prefixIcon('heroicon-m-building-office')
                            ->extraInputAttributes([
                                'autocomplete' => 'organization',
                                'aria-label' => 'Vendor Name',
                            ])
                            ->columnSpan(['default' => 1, 'sm' => 2, 'md' => 1]),
                    ])
                    ->columns(['default' => 1, 'sm' => 2, 'md' => 3]),
                Section::make('Alamat dan Catatan')
                    ->icon('heroicon-o-map-pin')
                    ->description('Alamat operasional dan catatan onboarding.')
                    ->schema([
                        Textarea::make('garage_address')
                            ->label('Alamat Garasi')
                            ->rows(3)
                            ->maxLength(5000)
                            ->placeholder('Contoh: Jl. Industri No. 5, Kawasan MM2100, Cikarang Barat, Bekasi 17520'),
                        Textarea::make('address')
                            ->label('Alamat Kantor')
                            ->rows(3)
                            ->maxLength(5000)
                            ->placeholder('Contoh: Jl. Sudirman No. 1, Karet Tengsin, Jakarta Pusat 10220'),
                        Textarea::make('vendor_note')
                            ->label('Catatan')
                            ->rows(3)
                            ->maxLength(5000)
                            ->placeholder('Catatan tambahan terkait operasional vendor (opsional).')
                            ->columnSpanFull(),
                    ])
                    ->columns(['default' => 1, 'md' => 2]),
            ]);
    }

    private function contactAndBankingStep(): Step
    {
        return Step::make('Kontak & Perbankan')
            ->icon('heroicon-o-credit-card')
            ->description('Kontak perusahaan dan rekening pembayaran.')
            ->schema([
                Section::make('Kontak')
                    ->icon('heroicon-o-phone')
                    ->schema([
                        TextInput::make('phone')
                            ->label('Telepon Perusahaan')
                            ->required()
                            ->tel()
                            ->maxLength(32)
                            ->rule('regex:/^(?:\+62\s8\d{2}(?:-\d{3,4}){1,3}|\(0\d{2,4}\)\s\d{5,12})$/')
                            ->prefixIcon('heroicon-m-phone')
                            ->helperText('Format otomatis profesional: (021) 8842344 atau +62 812-1235-0164.')
                            ->live(onBlur: true)
                            ->afterStateUpdated(static function (?string $state, callable $set): void {
                                $set('phone', MasterVendor::formatCompanyPhone($state));
                            })
                            ->extraInputAttributes([
                                'autocomplete' => 'tel',
                                'aria-label' => 'Company Phone',
                            ])
                            ->columnSpan(1),
                        TextInput::make('email')
                            ->label('Email Perusahaan')
                            ->required()
                            ->email()
                            ->maxLength(255)
                            ->prefixIcon('heroicon-m-envelope')
                            ->extraInputAttributes([
                                'autocomplete' => 'email',
                                'aria-label' => 'Company Email',
                            ])
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'sm' => 2]),
                Section::make('Perbankan')
                    ->icon('heroicon-o-building-library')
                    ->schema([
                        Select::make('bank_name')
                            ->label('Nama Bank')
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->prefixIcon('heroicon-m-building-library')
                            ->options(MasterVendor::bankNameOptions())
                            ->columnSpan(1),
                        TextInput::make('bank_account_number')
                            ->label('Nomor Rekening')
                            ->maxLength(64)
                            ->inputMode('numeric')
                            ->extraInputAttributes($this->digitsOnlyInputAttributes())
                            ->prefixIcon('heroicon-m-hashtag')
                            ->columnSpan(1),
                        TextInput::make('bank_account_holder')
                            ->label('Nama Pemilik Rekening')
                            ->maxLength(160)
                            ->prefixIcon('heroicon-m-user')
                            ->live(onBlur: true)
                            ->afterStateUpdated(static function (?string $state, callable $set): void {
                                $set('bank_account_holder', MasterVendor::formatPersonName($state));
                            })
                            ->columnSpan(['default' => 1, 'md' => 2, 'xl' => 1]),
                    ])
                    ->columns(['default' => 1, 'md' => 2, 'xl' => 3]),
            ]);
    }

    private function legalIdentityStep(): Step
    {
        return Step::make('Identitas & Legal')
            ->icon('heroicon-o-document-text')
            ->description('Nomor identitas, dokumen legal utama, dan lampiran pendukung.')
            ->schema([
                Section::make('Nomor Identitas')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        TextInput::make('npwp_number')
                            ->label('Nomor NPWP')
                            ->required()
                            ->minLength(15)
                            ->maxLength(16)
                            ->inputMode('numeric')
                            ->extraInputAttributes([
                                ...$this->digitsOnlyInputAttributes(),
                                'maxlength' => 16,
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "").slice(0, 16)',
                            ])
                            ->rule('regex:/^[0-9]{15,16}$/')
                            ->prefixIcon('heroicon-m-identification')
                            ->helperText('Gunakan NPWP 15 digit (lama) atau 16 digit (format baru). Hanya angka, maksimal 16 digit.')
                            ->columnSpan(1),
                        TextInput::make('ktp_number')
                            ->label('Nomor KTP')
                            ->maxLength(32)
                            ->inputMode('numeric')
                            ->extraInputAttributes($this->digitsOnlyInputAttributes())
                            ->rule('regex:/^[0-9]{16}$/')
                            ->prefixIcon('heroicon-m-identification')
                            ->visible(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                            ->required(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                            ->columnSpan(1),
                        TextInput::make('siup_number')
                            ->label('Nomor SIUP')
                            ->maxLength(64)
                            ->prefixIcon('heroicon-m-document-text')
                            ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                            ->columnSpan(1),
                        TextInput::make('nib_number')
                            ->label('Nomor NIB')
                            ->maxLength(64)
                            ->prefixIcon('heroicon-m-document-check')
                            ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'md' => 2, 'xl' => 3]),
                Section::make('Dokumen Identitas Utama')
                    ->icon('heroicon-o-folder-open')
                    ->schema([
                        AdvancedFileUpload::make('npwp_file_path')
                            ->label('File NPWP (PDF)')
                            ->required()
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('npwp'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->pdfPreviewHeight(280)
                            ->pdfDisplayPage(1)
                            ->pdfToolbar(false)
                            ->pdfZoomLevel(100)
                            ->pdfFitType(PdfViewFit::FIT)
                            ->pdfNavPanes(false)
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(['default' => 1, 'md' => 1, 'xl' => 2]),
                        FileUpload::make('ktp_file_path')
                            ->label('File KTP')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('ktp'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->visible(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                            ->required(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(['default' => 1, 'md' => 1, 'xl' => 2]),
                        FileUpload::make('siup_file_path')
                            ->label('File SIUP')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('siup'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(['default' => 1, 'md' => 1, 'xl' => 2]),
                        FileUpload::make('nib_file_path')
                            ->label('File NIB')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('nib'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(['default' => 1, 'md' => 1, 'xl' => 2]),
                        FileUpload::make('akta_perusahaan_file_path')
                            ->label('Akta Perusahaan')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('akta'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(['default' => 1, 'xl' => 3]),
                        FileUpload::make('skt_djp_file_path')
                            ->label('File SKT DJP')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('skt-djp'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(['default' => 1, 'xl' => 3]),
                    ])
                    ->columns(['default' => 1, 'md' => 2, 'xl' => 6]),
                Section::make('Surat Pernyataan')
                    ->icon('heroicon-o-document-duplicate')
                    ->schema([
                        FileUpload::make('surat_pernyataan_non_pkp_file_path')
                            ->label('Surat Pernyataan Non PKP')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('surat-pernyataan/non-pkp'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(1),
                        FileUpload::make('surat_pernyataan_domisili_file_path')
                            ->label('Surat Pernyataan Domisili')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('surat-pernyataan/domisili'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(1),
                        FileUpload::make('surat_pernyataan_bank_account_file_path')
                            ->label('Surat Pernyataan Rekening Bank')
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('surat-pernyataan/bank-account'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'md' => 2, 'xl' => 3]),
                Section::make('Lampiran Legal')
                    ->icon('heroicon-o-paper-clip')
                    ->description('Semua field di seksi ini bersifat OPSIONAL. Lewati bagian ini jika belum ada lampiran tambahan.')
                    ->schema([
                        FileUpload::make('legal_document_files')
                            ->label('File Lampiran Legal')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->maxSize(15360)
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('lampiran-legal'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Opsional. Upload satu atau lebih dokumen/gambar pendukung.')
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(1),
                        FileUpload::make('additional_documents')
                            ->label('Dokumen Tambahan')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->maxSize(15360)
                            ->disk('public')
                            ->directory($this->identityLegalDirectory('lampiran-legal/additional'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('Opsional. Bisa menampung banyak file tambahan.')
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'xl' => 2]),
            ]);
    }

    private function taxComplianceStep(): Step
    {
        return Step::make('Pajak & Kepatuhan')
            ->icon('heroicon-o-shield-check')
            ->description('Profil PPN/PKP, PPh, dan dokumen SKB jika berlaku.')
            ->schema([
                Section::make('Profil Pajak')
                    ->icon('heroicon-o-receipt-percent')
                    ->schema([
                        Select::make('company_status')
                            ->label('Status Perusahaan (PPN/PKP)')
                            ->required()
                            ->searchable()
                            ->native(false)
                            ->prefixIcon('heroicon-m-receipt-percent')
                            ->options(MasterVendor::companyStatusOptions())
                            ->live()
                            ->columnSpan(1),
                        TextInput::make('company_status_other')
                            ->label('Status Perusahaan Lainnya')
                            ->maxLength(160)
                            ->prefixIcon('heroicon-m-pencil-square')
                            ->visible(fn (Get $get): bool => $get('company_status') === 'lainnya')
                            ->required(fn (Get $get): bool => $get('company_status') === 'lainnya')
                            ->dehydrated(fn (Get $get): bool => $get('company_status') === 'lainnya')
                            ->columnSpan(1),
                        Select::make('income_tax_status')
                            ->label('Status PPh')
                            ->required()
                            ->searchable()
                            ->native(false)
                            ->prefixIcon('heroicon-m-calculator')
                            ->options(MasterVendor::incomeTaxStatusOptions())
                            ->live()
                            ->columnSpan(1),
                        TextInput::make('income_tax_status_other')
                            ->label('Status PPh Lainnya')
                            ->maxLength(160)
                            ->prefixIcon('heroicon-m-pencil-square')
                            ->visible(fn (Get $get): bool => $get('income_tax_status') === 'lainnya')
                            ->required(fn (Get $get): bool => $get('income_tax_status') === 'lainnya')
                            ->dehydrated(fn (Get $get): bool => $get('income_tax_status') === 'lainnya')
                            ->columnSpan(1),
                        FileUpload::make('skb_file_path')
                            ->label('File SKB (PDF)')
                            ->disk('public')
                            ->directory($this->taxDirectory('skb'))
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->visible(fn (Get $get): bool => str_starts_with((string) $get('income_tax_status'), 'skb_'))
                            ->required(fn (Get $get): bool => str_starts_with((string) $get('income_tax_status'), 'skb_'))
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $this->generateReadableStorageFileName($file))
                            ->columnSpan(1),
                        DatePicker::make('skb_expired_at')
                            ->label('Berlaku Sampai (SKB)')
                            ->native(false)
                            ->visible(fn (Get $get): bool => str_starts_with((string) $get('income_tax_status'), 'skb_'))
                            ->required(fn (Get $get): bool => str_starts_with((string) $get('income_tax_status'), 'skb_'))
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'sm' => 2]),
            ]);
    }

    private function transporterStep(): Step
    {
        return Step::make('Transporter')
            ->icon('heroicon-o-truck')
            ->description('Profil layanan, komposisi armada, coverage, dan monitoring.')
            ->schema([
                Section::make('Cakupan Layanan')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        Select::make('service_types')
                            ->label('Jenis Layanan')
                            ->multiple()
                            ->required()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->placeholder('Pilih layanan transporter')
                            ->prefixIcon('heroicon-m-briefcase')
                            ->options($this->serviceTypeOptions())
                            ->columnSpan(1),
                        Select::make('support_customers')
                            ->label('Pelanggan yang Dilayani')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->placeholder('Pilih segment customer')
                            ->prefixIcon('heroicon-m-user-group')
                            ->options($this->supportCustomerOptions())
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'sm' => 2]),
                Section::make('Komposisi Armada')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        Select::make('fleet_ownership')
                            ->label('Kepemilikan Armada')
                            ->required()
                            ->native(false)
                            ->placeholder('Pilih komposisi armada')
                            ->prefixIcon('heroicon-m-truck')
                            ->options($this->fleetOwnershipOptions())
                            ->live()
                            ->afterStateUpdated(static function (?string $state, callable $set): void {
                                if ($state === '100_sendiri') {
                                    $set('total_fleet_subcontractor', 0);
                                }

                                if ($state === '100_subcontractor') {
                                    $set('total_fleet_own', 0);
                                }
                            })
                            ->columnSpan(1),
                        TextInput::make('total_fleet_own')
                            ->label('Total Armada Sendiri')
                            ->numeric()
                            ->type('text')
                            ->inputMode('numeric')
                            ->extraInputAttributes($this->digitsOnlyInputAttributes())
                            ->default(0)
                            ->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(static function ($state, Get $get, callable $set): void {
                                $own = max(0, (int) ($state ?? 0));
                                $subcontractor = max(0, (int) ($get('total_fleet_subcontractor') ?? 0));

                                if ($own > 0 && $subcontractor > 0) {
                                    $set('fleet_ownership', 'campuran');

                                    return;
                                }

                                if ($own > 0) {
                                    $set('fleet_ownership', '100_sendiri');

                                    return;
                                }

                                if ($subcontractor > 0) {
                                    $set('fleet_ownership', '100_subcontractor');
                                }
                            })
                            ->suffix('unit')
                            ->readOnly(fn (Get $get): bool => $get('fleet_ownership') === '100_subcontractor')
                            ->prefixIcon('heroicon-m-hashtag')
                            ->columnSpan(1),
                        TextInput::make('total_fleet_subcontractor')
                            ->label('Total Armada Subkontraktor')
                            ->numeric()
                            ->type('text')
                            ->inputMode('numeric')
                            ->extraInputAttributes($this->digitsOnlyInputAttributes())
                            ->default(0)
                            ->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(static function ($state, Get $get, callable $set): void {
                                $subcontractor = max(0, (int) ($state ?? 0));
                                $own = max(0, (int) ($get('total_fleet_own') ?? 0));

                                if ($own > 0 && $subcontractor > 0) {
                                    $set('fleet_ownership', 'campuran');

                                    return;
                                }

                                if ($subcontractor > 0) {
                                    $set('fleet_ownership', '100_subcontractor');

                                    return;
                                }

                                if ($own > 0) {
                                    $set('fleet_ownership', '100_sendiri');
                                }
                            })
                            ->suffix('unit')
                            ->readOnly(fn (Get $get): bool => $get('fleet_ownership') === '100_sendiri')
                            ->prefixIcon('heroicon-m-hashtag')
                            ->columnSpan(['default' => 1, 'md' => 2, 'xl' => 1]),
                    ])
                    ->columns(['default' => 1, 'md' => 2, 'xl' => 3]),
                Section::make('Detail Armada')
                    ->icon('heroicon-o-archive-box')
                    ->schema([
                        Repeater::make('fleet_details')
                            ->label('Detail Armada')
                            ->schema([
                                TextInput::make('vehicle_type')
                                    ->label('Jenis Kendaraan')
                                    ->required()
                                    ->maxLength(120)
                                    ->placeholder('CDD / Fuso / Wingbox')
                                    ->prefixIcon('heroicon-m-truck')
                                    ->columnSpan(1),
                                TextInput::make('tonase')
                                    ->label('Tonase')
                                    ->maxLength(64)
                                    ->placeholder('8 ton')
                                    ->prefixIcon('heroicon-m-scale')
                                    ->columnSpan(1),
                                TextInput::make('total_unit')
                                    ->label('Jumlah Unit')
                                    ->required()
                                    ->numeric()
                                    ->type('text')
                                    ->inputMode('numeric')
                                    ->extraInputAttributes($this->digitsOnlyInputAttributes())
                                    ->minValue(0)
                                    ->prefixIcon('heroicon-m-hashtag')
                                    ->columnSpan(1),
                            ])
                            ->itemLabel(static fn (array $state): ?string => filled($state['vehicle_type'] ?? null) ? (string) $state['vehicle_type'] : null)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->addActionLabel('Tambah Detail Armada')
                            ->addActionAlignment(Alignment::Left)
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->cloneable()
                            ->columns(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
                Section::make('Cakupan & Monitoring')
                    ->icon('heroicon-o-globe-alt')
                    ->schema([
                        Select::make('work_areas')
                            ->label('Area Kerja')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->placeholder('Pilih area operasional')
                            ->prefixIcon('heroicon-m-map')
                            ->options($this->workAreaOptions())
                            ->columnSpan(1),
                        Select::make('monitoring_methods')
                            ->label('Metode Monitoring')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->placeholder('Pilih metode monitoring')
                            ->prefixIcon('heroicon-m-signal')
                            ->options($this->monitoringMethodOptions())
                            ->columnSpan(1),
                    ])
                    ->columns(['default' => 1, 'sm' => 2]),
            ]);
    }

    private function picStructureStep(): Step
    {
        $schema = [
            Section::make('PIC Multi Peran')
                ->icon('heroicon-o-user-group')
                ->description('Setiap kategori dapat berisi lebih dari satu kontak penanggung jawab.')
                ->schema([
                    $this->picRepeater('owner_executive', 'Pemilik Atau Atasan PIC', 'Tambah PIC Pemilik/Atasan', 'heroicon-m-user-circle'),
                    $this->picRepeater('vendor_management', 'Vendor Management PIC', 'Tambah PIC Vendor Management', 'heroicon-m-briefcase'),
                    $this->picRepeater('operational', 'Operational PIC', 'Tambah PIC Operational', 'heroicon-m-cog-6-tooth'),
                    $this->picRepeater('proof_of_delivery', 'Proof of Delivery PIC', 'Tambah PIC POD', 'heroicon-m-document-check'),
                    $this->picRepeater('finance', 'Finance PIC', 'Tambah PIC Finance', 'heroicon-m-banknotes'),
                ])
                ->columns(1),
            $this->verificationAndConsentSection(),
        ];

        return Step::make('Struktur PIC')
            ->icon('heroicon-o-users')
            ->description('Struktur PIC lintas fungsi untuk komunikasi operasional.')
            ->schema($schema);
    }

    private function verificationAndConsentSection(): Section
    {
        return Section::make('Verifikasi & Persetujuan')
            ->description('Tahap akhir sebelum pengiriman registrasi vendor.')
            ->schema([
                Checkbox::make('public_consent')
                    ->label('Saya menyetujui syarat penggunaan dan kebijakan privasi PT Strategis Global Industri.')
                    ->accepted()
                    ->required()
                    ->live()
                    ->visible(static fn (Get $get): bool => ! (bool) $get('public_consent'))
                    ->validationMessages([
                        'accepted' => 'Anda wajib menyetujui pernyataan persetujuan sebelum mengirim registrasi.',
                    ])
                    ->columnSpanFull(),
                Placeholder::make('public_consent_approved')
                    ->label('')
                    ->hiddenLabel()
                    ->visible(static fn (Get $get): bool => (bool) $get('public_consent'))
                    ->content(new HtmlString('<div class="rounded-lg border border-success-500/40 bg-success-500/10 px-3 py-2 text-sm text-success-600">Persetujuan telah diberikan. Silakan lanjutkan kirim registrasi.</div>'))
                    ->columnSpanFull(),
                TextInput::make('_turnstile_token')
                    ->label('')
                    ->hiddenLabel()
                    ->visible(fn (): bool => $this->isTurnstileEnabled())
                    ->extraAttributes([
                        'id' => 'data._turnstile_token',
                        'autocomplete' => 'off',
                    ])
                    ->extraFieldWrapperAttributes([
                        'style' => 'position:absolute!important;left:-9999px!important;top:-9999px!important;width:1px!important;height:1px!important;opacity:0!important;pointer-events:none!important;overflow:hidden!important;',
                        'aria-hidden' => 'true',
                    ])
                    ->dehydrated(true)
                    ->columnSpanFull(),
                Placeholder::make('turnstile_widget')
                    ->label('')
                    ->hiddenLabel()
                    ->visible(fn (): bool => $this->isTurnstileEnabled() && filled((string) config('services.turnstile.site_key', '')))
                    ->content(function (): HtmlString {
                        $siteKey = e((string) config('services.turnstile.site_key', ''));

                        return new HtmlString("<div class=\"cf-turnstile\" data-sitekey=\"{$siteKey}\" data-callback=\"onTurnstileSuccess\" data-expired-callback=\"onTurnstileExpired\" data-error-callback=\"onTurnstileError\"></div>");
                    })
                    ->columnSpanFull(),
                Placeholder::make('turnstile_missing_config')
                    ->label('')
                    ->hiddenLabel()
                    ->visible(fn (): bool => $this->isTurnstileEnabled() && blank((string) config('services.turnstile.site_key', '')))
                    ->content(new HtmlString('<div class="text-sm text-danger-600">Turnstile aktif tetapi site key belum dikonfigurasi.</div>'))
                    ->columnSpanFull(),
            ])
            ->columnSpanFull();
    }

    private function picRepeater(string $statePath, string $label, string $addActionLabel, string $icon): Repeater
    {
        return Repeater::make("pic_details.{$statePath}")
            ->label($label)
            ->afterStateHydrated(function (Repeater $component, ?array $state): void {
                if (! is_array($state) || $state === []) {
                    $component->state([$this->emptyPicRow()]);
                }
            })
            ->schema([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(160)
                    ->prefixIcon('heroicon-m-user')
                    ->live(onBlur: true)
                    ->afterStateUpdated(static function (?string $state, callable $set): void {
                        $set('name', MasterVendor::formatPersonName($state));
                    })
                    ->columnSpan(1),
                TextInput::make('phone')
                    ->label('Nomor HP')
                    ->required()
                    ->tel()
                    ->maxLength(32)
                    ->rule('regex:/^\+62\s8\d{2}(?:-\d{3,4}){1,3}$/')
                    ->prefixIcon('heroicon-m-phone')
                    ->placeholder('+62 812-1235-0164')
                    ->helperText('Format: +62 812-1235-0164.')
                    ->live(onBlur: true)
                    ->afterStateUpdated(static function (?string $state, callable $set): void {
                        $set('phone', MasterVendor::formatPicPhone($state));
                    })
                    ->dehydrateStateUsing(static fn (?string $state): ?string => MasterVendor::formatPicPhone($state))
                    ->columnSpan(1),
                TextInput::make('email')
                    ->label('Email')
                    ->required()
                    ->email()
                    ->maxLength(255)
                    ->prefixIcon('heroicon-m-envelope')
                    ->columnSpan(1),
            ])
            ->itemLabel(static fn (?array $state): ?string => filled($state['name'] ?? null) ? (string) $state['name'] : null)
            ->defaultItems(1)
            ->minItems(1)
            ->columns(3)
            ->addActionLabel($addActionLabel)
            ->addActionAlignment(Alignment::Left)
            ->reorderable()
            ->columnSpanFull();
    }

    /**
     * @return array{name: null, phone: null, email: null}
     */
    private function emptyPicRow(): array
    {
        return [
            'name' => null,
            'phone' => null,
            'email' => null,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function entityTypeOptions(): array
    {
        return [
            'perorangan' => 'Perorangan',
            'badan_hukum' => 'Badan Hukum',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function fleetOwnershipOptions(): array
    {
        return [
            '100_sendiri' => '100% Sendiri',
            '100_subcontractor' => '100% Subcontractor',
            'campuran' => 'Campuran',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function serviceTypeOptions(): array
    {
        return [
            'trucking' => 'Trucking',
            'ltl_konsol' => 'LTL / Konsol',
            'air' => 'Air Freight',
            'handling_exim' => 'Handling EXIM',
            'seafreight_domestic' => 'Seafreight Domestic',
            'seafreight_international' => 'Seafreight International',
            'train' => 'Train',
            'warehouse' => 'Warehouse',
            'last_mile' => 'Last Mile',
            'lainnya' => 'Lainnya',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function workAreaOptions(): array
    {
        return [
            'jabodetabek' => 'Jabodetabek',
            'jawa_barat_utara' => 'Jawa Barat Area Utara',
            'jawa_barat_selatan' => 'Jawa Barat Area Selatan',
            'jawa_tengah' => 'Jawa Tengah',
            'jawa_timur' => 'Jawa Timur',
            'bali_nusra' => 'Bali & Nusra',
            'sumatera' => 'Sumatera',
            'aceh' => 'Aceh',
            'kalimantan' => 'Kalimantan',
            'sulawesi' => 'Sulawesi',
            'maluku_papua' => 'Maluku & Papua',
            'nasional' => 'Nasional',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function monitoringMethodOptions(): array
    {
        return [
            'app_driver_logisly' => 'Aplikasi Driver Logisly',
            'gps_integration' => 'Integrasi GPS',
            'manual_reporting' => 'Manual Reporting WhatsApp/Email',
            'telematics_platform' => 'Telematics Platform',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function supportCustomerOptions(): array
    {
        return [
            'shopee' => 'Shopee',
            'non_shopee' => 'Non Shopee',
            'fmcg' => 'FMCG',
            'manufacturing' => 'Manufacturing',
            'project_cargo' => 'Project Cargo',
            'lainnya' => 'Lainnya',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function digitsOnlyInputAttributes(): array
    {
        return [
            'inputmode' => 'numeric',
            'pattern' => '[0-9]*',
            'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "")',
        ];
    }

    private function identityLegalDirectory(string $subFolder): string
    {
        return 'backoffice/master-vendors/identity-legal/'.trim($subFolder, '/').'/'.now()->format('Y/m/d');
    }

    private function taxDirectory(string $subFolder): string
    {
        return 'backoffice/master-vendors/tax/'.trim($subFolder, '/').'/'.now()->format('Y/m/d');
    }

    private function generateReadableStorageFileName(TemporaryUploadedFile $file): string
    {
        $baseName = (string) Str::of(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '-')
            ->trim('-');

        if ($baseName === '') {
            $baseName = 'document';
        }

        $baseName = substr($baseName, 0, 80);
        $extension = strtolower($file->getClientOriginalExtension());
        $timestamp = now()->format('YmdHis');
        $suffix = Str::lower(Str::random(6));

        return "{$baseName}-{$timestamp}-{$suffix}".($extension !== '' ? ".{$extension}" : '');
    }

}
