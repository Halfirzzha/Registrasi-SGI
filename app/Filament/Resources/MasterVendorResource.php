<?php

namespace App\Filament\Resources;

use AlperenErsoy\FilamentExport\Actions\FilamentExportBulkAction;
use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use App\Filament\Resources\MasterVendorResource\Pages;
use App\Models\MasterVendor;
use App\Models\User;
use Asmit\FilamentUpload\Enums\PdfViewFit;
use Asmit\FilamentUpload\Forms\Components\AdvancedFileUpload;
use Awcodes\FilamentBadgeableColumn\Components\BadgeableColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordCheckboxPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Rmsramos\Activitylog\Actions\ActivityLogTimelineTableAction;
use Rmsramos\Activitylog\RelationManagers\ActivitylogRelationManager;

/**
 * Filament resource responsible for enterprise vendor lifecycle management.
 *
 * This class intentionally centralizes table/form orchestration while
 * domain-specific data normalization remains in the model/request layers.
 */
class MasterVendorResource extends Resource
{
    protected static ?string $model = MasterVendor::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Procurement';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'vendor_name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Master Vendor Form')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identitas Utama')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Section::make('Identitas Utama')
                                    ->description('Profil identitas utama dan sumber pendaftaran vendor.')
                                    ->schema([
                                        TextInput::make('code')
                                            ->label('Kode Vendor')
                                            ->required(fn (string $operation): bool => $operation === 'create')
                                            ->dehydrated(fn (string $operation): bool => $operation === 'create')
                                            ->disabled(fn (string $operation): bool => $operation === 'edit')
                                            ->prefixIcon('heroicon-m-hashtag')
                                            ->prefix(fn (string $operation): ?string => $operation === 'create'
                                                ? MasterVendor::nextVendorCodePrefix()
                                                : null)
                                            ->placeholder('Isi suffix, contoh: amu123')
                                            ->dehydrateStateUsing(static fn (string $state): string => strtoupper($state))
                                            ->rule('regex:/^[A-Za-z0-9][A-Za-z0-9-]*$/', fn (string $operation): bool => $operation === 'create')
                                            ->maxLength(24)
                                            ->helperText(fn (string $operation): string => $operation === 'create'
                                                ? 'Prefix dan sequence otomatis. Isi suffix saja, sistem akan menyimpan dalam huruf besar.'
                                                : 'Vendor code tidak dapat diubah setelah dibuat.')
                                            ->columnSpan(2),
                                        Select::make('entity_type')
                                            ->label('Jenis Entitas')
                                            ->required()
                                            ->default('badan_hukum')
                                            ->native(false)
                                            ->live()
                                            ->prefixIcon('heroicon-m-identification')
                                            ->options(self::entityTypeOptions())
                                            ->columnSpan(2),
                                        TextInput::make('vendor_name')
                                            ->label('Nama Vendor')
                                            ->required()
                                            ->maxLength(255)
                                            ->prefixIcon('heroicon-m-building-office')
                                            ->columnSpan(2),
                                        Select::make('vendor_status')
                                            ->label('Status Vendor')
                                            ->required()
                                            ->default('pending')
                                            ->native(false)
                                            ->prefixIcon('heroicon-m-shield-check')
                                            ->options(fn (): array => MasterVendor::vendorStatusOptions())
                                            ->columnSpan(2),
                                        Select::make('registration_source')
                                            ->label('Sumber Pendaftaran')
                                            ->required()
                                            ->default('admin')
                                            ->native(false)
                                            ->prefixIcon('heroicon-m-arrow-path')
                                            ->disabled(fn (string $operation): bool => $operation === 'edit')
                                            ->dehydrated(fn (string $operation): bool => $operation === 'create')
                                            ->options(self::registrationSourceOptions())
                                            ->helperText('Admin untuk input internal, public_form untuk registrasi tanpa login.')
                                            ->columnSpan(2),
                                        Select::make('transporter_manager')
                                            ->label('Manager Transporter')
                                            ->required(fn (Get $get): bool => $get('registration_source') === 'admin')
                                            ->searchable()
                                            ->preload()
                                            ->native(false)
                                            ->prefixIcon('heroicon-m-user-circle')
                                            ->options(fn (Get $get): array => self::transporterManagerOptions($get('transporter_manager')))
                                            ->getSearchResultsUsing(static fn (string $search): array => self::transporterManagerSearchResults($search))
                                            ->getOptionLabelUsing(static fn ($value): ?string => self::transporterManagerOptionLabel($value))
                                            ->default(static fn (string $operation): ?string => $operation === 'create'
                                                ? Auth::user()?->name
                                                : null)
                                            ->helperText('Terisi otomatis dari full name user login saat create admin, dan dapat dipilih ulang berdasarkan nama lengkap.')
                                            ->columnSpan(2),
                                    ])
                                    ->columns(6),

                                Section::make('Alamat dan Catatan')
                                    ->description('Alamat operasional perusahaan dan catatan tambahan.')
                                    ->schema([
                                        TiptapEditor::make('garage_address')
                                            ->label('Alamat Garasi')
                                            ->profile('simple')
                                            ->disk('public')
                                            ->directory('backoffice/master-vendors/editor/garage-address')
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'image/jpeg',
                                                'image/png',
                                                'image/webp',
                                                'application/pdf',
                                            ])
                                            ->maxSize(5120)
                                            ->maxContentWidth('full')
                                            ->extraInputAttributes(['style' => 'min-height: 12rem;'])
                                            ->columnSpan(3),
                                        TiptapEditor::make('address')
                                            ->label('Alamat')
                                            ->profile('simple')
                                            ->disk('public')
                                            ->directory('backoffice/master-vendors/editor/address')
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'image/jpeg',
                                                'image/png',
                                                'image/webp',
                                                'application/pdf',
                                            ])
                                            ->maxSize(5120)
                                            ->maxContentWidth('full')
                                            ->extraInputAttributes(['style' => 'min-height: 12rem;'])
                                            ->columnSpan(3),
                                        TiptapEditor::make('vendor_note')
                                            ->label('Catatan')
                                            ->profile('full')
                                            ->disk('public')
                                            ->directory('backoffice/master-vendors/editor/vendor-note')
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'image/jpeg',
                                                'image/png',
                                                'image/webp',
                                                'application/pdf',
                                            ])
                                            ->maxSize(10240)
                                            ->maxContentWidth('full')
                                            ->extraInputAttributes(['style' => 'min-height: 16rem;'])
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(6),
                            ]),

                        Tab::make('Kontak & Perbankan')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Section::make('Kontak')
                                    ->schema([
                                        TextInput::make('phone')
                                            ->label('Telepon Perusahaan')
                                            ->tel()
                                            ->maxLength(32)
                                            ->rule('regex:/^(?:\\+62\\s8\\d{2}(?:-\\d{3,4}){1,3}|\\(0\\d{2,4}\\)\\s\\d{5,12})$/')
                                            ->prefixIcon('heroicon-m-phone')
                                            ->helperText('Format otomatis profesional: (021) 8842344 atau +62 812-1235-0164.')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(static function (?string $state, Set $set): void {
                                                $set('phone', MasterVendor::formatCompanyPhone($state));
                                            })
                                            ->columnSpan(3),
                                        TextInput::make('email')
                                            ->label('Email Perusahaan')
                                            ->email()
                                            ->maxLength(255)
                                            ->prefixIcon('heroicon-m-envelope')
                                            ->columnSpan(3),
                                    ])
                                    ->columns(6),

                                Section::make('Perbankan')
                                    ->schema([
                                        Select::make('bank_name')
                                            ->label('Nama Bank')
                                            ->searchable()
                                            ->preload()
                                            ->native(false)
                                            ->prefixIcon('heroicon-m-building-library')
                                            ->options(fn (): array => MasterVendor::bankNameOptions())
                                            ->columnSpan(2),
                                        TextInput::make('bank_account_number')
                                            ->label('Nomor Rekening')
                                            ->maxLength(64)
                                            ->inputMode('numeric')
                                            ->extraInputAttributes(self::digitsOnlyInputAttributes())
                                            ->prefixIcon('heroicon-m-hashtag')
                                            ->columnSpan(2),
                                        TextInput::make('bank_account_holder')
                                            ->label('Nama Pemilik Rekening')
                                            ->maxLength(160)
                                            ->prefixIcon('heroicon-m-user')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(static function (?string $state, Set $set): void {
                                                $set('bank_account_holder', MasterVendor::formatPersonName($state));
                                            })
                                            ->columnSpan(2),
                                    ])
                                    ->columns(6),
                            ]),

                        Tab::make('Identitas & Legal')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Identitas dan Dokumen Legal')
                                    ->description('Dokumen disusun per kategori untuk mempermudah input dan verifikasi legal.')
                                    ->schema([
                                        Section::make('Nomor Identitas')
                                            ->description('Isi nomor identitas utama sesuai jenis entitas vendor.')
                                            ->schema([
                                                TextInput::make('npwp_number')
                                                    ->label('Nomor NPWP')
                                                    ->maxLength(32)
                                                    ->inputMode('numeric')
                                                    ->extraInputAttributes(self::digitsOnlyInputAttributes())
                                                    ->rule('regex:/^[0-9]{15,16}$/')
                                                    ->prefixIcon('heroicon-m-identification')
                                                    ->helperText('15 atau 16 digit angka tanpa tanda baca.')
                                                    ->columnSpan(2),
                                                TextInput::make('ktp_number')
                                                    ->label('Nomor KTP')
                                                    ->maxLength(32)
                                                    ->inputMode('numeric')
                                                    ->extraInputAttributes(self::digitsOnlyInputAttributes())
                                                    ->rule('regex:/^[0-9]{16}$/')
                                                    ->prefixIcon('heroicon-m-identification')
                                                    ->visible(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                                                    ->required(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                                                    ->columnSpan(2),
                                                TextInput::make('siup_number')
                                                    ->label('Nomor SIUP')
                                                    ->maxLength(64)
                                                    ->prefixIcon('heroicon-m-document-text')
                                                    ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                                                    ->columnSpan(2),
                                                TextInput::make('nib_number')
                                                    ->label('Nomor NIB')
                                                    ->maxLength(64)
                                                    ->prefixIcon('heroicon-m-document-check')
                                                    ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                                                    ->columnSpan(2),
                                            ])
                                            ->columns(6),
                                        Section::make('Dokumen Identitas Utama')
                                            ->description('Unggah dokumen legal inti untuk validasi vendor.')
                                            ->schema([
                                                AdvancedFileUpload::make('npwp_file_path')
                                                    ->label('File NPWP')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('npwp'))
                                                    ->visibility('public')
                                                    ->required()
                                                    ->acceptedFileTypes([
                                                        'application/pdf',
                                                    ])
                                                    ->maxSize(10240)
                                                    ->pdfPreviewHeight(320)
                                                    ->pdfDisplayPage(1)
                                                    ->pdfToolbar(true)
                                                    ->pdfZoomLevel(100)
                                                    ->pdfFitType(PdfViewFit::FIT)
                                                    ->pdfNavPanes(false)
                                                    ->previewable()
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                                AdvancedFileUpload::make('ktp_file_path')
                                                    ->label('File KTP')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('ktp'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->visible(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                                                    ->required(fn (Get $get): bool => $get('entity_type') === 'perorangan')
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                                AdvancedFileUpload::make('siup_file_path')
                                                    ->label('File SIUP')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('siup'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                                AdvancedFileUpload::make('nib_file_path')
                                                    ->label('File NIB')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('nib'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->visible(fn (Get $get): bool => $get('entity_type') === 'badan_hukum')
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                                AdvancedFileUpload::make('akta_perusahaan_file_path')
                                                    ->label('Akta Perusahaan')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('akta'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(3),
                                                AdvancedFileUpload::make('skt_djp_file_path')
                                                    ->label('SKT DJP File')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('skt-djp'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(3),
                                            ])
                                            ->columns(6),
                                        Section::make('Surat Pernyataan')
                                            ->description('Dokumen pernyataan pendukung status legal dan pembayaran.')
                                            ->schema([
                                                AdvancedFileUpload::make('surat_pernyataan_non_pkp_file_path')
                                                    ->label('Surat Pernyataan Non PKP')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('surat-pernyataan/non-pkp'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                                AdvancedFileUpload::make('surat_pernyataan_domisili_file_path')
                                                    ->label('Surat Pernyataan Domisili')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('surat-pernyataan/domisili'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                                AdvancedFileUpload::make('surat_pernyataan_bank_account_file_path')
                                                    ->label('Surat Pernyataan Bank Account')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('surat-pernyataan/bank-account'))
                                                    ->visibility('public')
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(10240)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(2),
                                            ])
                                            ->columns(6),
                                        Section::make('Lampiran Legal')
                                            ->description('Lampiran legal bersifat opsional, dapat mengunggah lebih dari satu file dokumen/gambar.')
                                            ->schema([
                                                AdvancedFileUpload::make('legal_document_files')
                                                    ->label('File Lampiran Legal')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('lampiran-legal'))
                                                    ->visibility('public')
                                                    ->multiple()
                                                    ->reorderable()
                                                    ->appendFiles()
                                                    ->maxSize(15360)
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->previewable()
                                                    ->openable()
                                                    ->downloadable()
                                                    ->helperText('Opsional. Upload satu atau lebih dokumen/gambar pendukung.')
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(3),
                                                AdvancedFileUpload::make('additional_documents')
                                                    ->label('Dokumen Tambahan')
                                                    ->disk('public')
                                                    ->directory(self::identityLegalDirectory('lampiran-legal/additional'))
                                                    ->visibility('public')
                                                    ->multiple()
                                                    ->reorderable()
                                                    ->appendFiles()
                                                    ->acceptedFileTypes(self::standardDocumentFileTypes())
                                                    ->maxSize(15360)
                                                    ->openable()
                                                    ->downloadable()
                                                    ->helperText('Opsional. Bisa menampung banyak file tambahan.')
                                                    ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                                    ->columnSpan(3),
                                            ])
                                            ->columns(6),
                                    ])
                                    ->columns(6),
                            ]),

                        Tab::make('Pajak & Kepatuhan')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Section::make('Profil Pajak')
                                    ->schema([
                                        Select::make('company_status')
                                            ->label('Status Perusahaan (PPN/PKP)')
                                            ->required()
                                            ->searchable()
                                            ->native(false)
                                            ->prefixIcon('heroicon-m-receipt-percent')
                                            ->options(fn (): array => MasterVendor::companyStatusOptions())
                                            ->live()
                                            ->columnSpan(3),
                                        TextInput::make('company_status_other')
                                            ->label('Status Perusahaan Lainnya')
                                            ->maxLength(160)
                                            ->prefixIcon('heroicon-m-pencil-square')
                                            ->visible(fn (Get $get): bool => $get('company_status') === 'lainnya')
                                            ->required(fn (Get $get): bool => $get('company_status') === 'lainnya')
                                            ->dehydrated(fn (Get $get): bool => $get('company_status') === 'lainnya')
                                            ->columnSpan(3),
                                        Select::make('income_tax_status')
                                            ->label('Status PPh')
                                            ->required()
                                            ->searchable()
                                            ->native(false)
                                            ->prefixIcon('heroicon-m-calculator')
                                            ->options(fn (): array => MasterVendor::incomeTaxStatusOptions())
                                            ->live()
                                            ->columnSpan(3),
                                        TextInput::make('income_tax_status_other')
                                            ->label('Status PPh Lainnya')
                                            ->maxLength(160)
                                            ->prefixIcon('heroicon-m-pencil-square')
                                            ->visible(fn (Get $get): bool => $get('income_tax_status') === 'lainnya')
                                            ->required(fn (Get $get): bool => $get('income_tax_status') === 'lainnya')
                                            ->dehydrated(fn (Get $get): bool => $get('income_tax_status') === 'lainnya')
                                            ->columnSpan(3),
                                        AdvancedFileUpload::make('skb_file_path')
                                            ->label('File SKB')
                                            ->disk('public')
                                            ->directory(self::taxDirectory('skb'))
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'application/pdf',
                                            ])
                                            ->maxSize(10240)
                                            ->visible(fn (Get $get): bool => self::isSkbStatus($get('income_tax_status')))
                                            ->required(fn (Get $get): bool => self::isSkbStatus($get('income_tax_status')))
                                            ->openable()
                                            ->downloadable()
                                            ->getUploadedFileNameForStorageUsing(static fn (TemporaryUploadedFile $file): string => self::generateReadableStorageFileName($file))
                                            ->columnSpan(3),
                                        DatePicker::make('skb_expired_at')
                                            ->label('Berlaku Sampai (SKB)')
                                            ->native(false)
                                            ->visible(fn (Get $get): bool => self::isSkbStatus($get('income_tax_status')))
                                            ->required(fn (Get $get): bool => self::isSkbStatus($get('income_tax_status')))
                                            ->columnSpan(3),
                                    ])
                                    ->columns(6),
                            ]),

                        Tab::make('Transporter')
                            ->icon('heroicon-o-truck')
                            ->schema([
                                Section::make('Profil Operasional')
                                    ->description('Susun profil operasional transporter secara bertahap: layanan, komposisi armada, detail armada, dan area monitoring.')
                                    ->schema([
                                        Section::make('Cakupan Layanan')
                                            ->description('Tentukan jenis layanan dan segment customer yang didukung.')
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
                                                    ->options(self::serviceTypeOptions())
                                                    ->helperText('Pilih satu atau lebih layanan utama transporter.')
                                                    ->columnSpan(3),
                                                Select::make('support_customers')
                                                    ->label('Pelanggan yang Dilayani')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->preload()
                                                    ->native(false)
                                                    ->placeholder('Pilih segment customer')
                                                    ->prefixIcon('heroicon-m-user-group')
                                                    ->options(self::supportCustomerOptions())
                                                    ->helperText('Segment customer yang sudah pernah atau siap dilayani.')
                                                    ->columnSpan(3),
                                            ])
                                            ->columns(6)
                                            ->columnSpanFull(),
                                        Section::make('Komposisi Armada')
                                            ->description('Komposisi armada dan jumlah unit berdasarkan kepemilikan.')
                                            ->schema([
                                                Select::make('fleet_ownership')
                                                    ->label('Kepemilikan Armada')
                                                    ->required()
                                                    ->native(false)
                                                    ->placeholder('Pilih komposisi armada')
                                                    ->prefixIcon('heroicon-m-truck')
                                                    ->options(self::fleetOwnershipOptions())
                                                    ->live()
                                                    ->afterStateUpdated(static function (?string $state, Set $set): void {
                                                        if ($state === '100_sendiri') {
                                                            $set('total_fleet_subcontractor', 0);
                                                        }

                                                        if ($state === '100_subcontractor') {
                                                            $set('total_fleet_own', 0);
                                                        }
                                                    })
                                                    ->helperText('Pilih komposisi kepemilikan armada untuk mencegah data tidak konsisten.')
                                                    ->columnSpan(2),
                                                TextInput::make('total_fleet_own')
                                                    ->label('Total Armada Sendiri')
                                                    ->numeric()
                                                    ->type('text')
                                                    ->inputMode('numeric')
                                                    ->extraInputAttributes(self::digitsOnlyInputAttributes())
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(static function ($state, Get $get, Set $set): void {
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
                                                    ->placeholder('0')
                                                    ->readOnly(fn (Get $get): bool => $get('fleet_ownership') === '100_subcontractor')
                                                    ->prefixIcon('heroicon-m-truck')
                                                    ->helperText(fn (Get $get): ?string => $get('fleet_ownership') === '100_subcontractor'
                                                        ? 'Terkunci karena komposisi armada 100% subcontractor.'
                                                        : null)
                                                    ->columnSpan(2),
                                                TextInput::make('total_fleet_subcontractor')
                                                    ->label('Total Armada Subkontraktor')
                                                    ->numeric()
                                                    ->type('text')
                                                    ->inputMode('numeric')
                                                    ->extraInputAttributes(self::digitsOnlyInputAttributes())
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(static function ($state, Get $get, Set $set): void {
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
                                                    ->placeholder('0')
                                                    ->readOnly(fn (Get $get): bool => $get('fleet_ownership') === '100_sendiri')
                                                    ->prefixIcon('heroicon-m-truck')
                                                    ->helperText(fn (Get $get): ?string => $get('fleet_ownership') === '100_sendiri'
                                                        ? 'Terkunci karena komposisi armada 100% sendiri.'
                                                        : null)
                                                    ->columnSpan(2),
                                            ])
                                            ->columns(6)
                                            ->columnSpanFull(),
                                        Section::make('Detail Armada')
                                            ->description('Rincikan jenis kendaraan, tonase, dan jumlah unit armada.')
                                            ->schema([
                                                Repeater::make('fleet_details')
                                                    ->label('Detail Armada')
                                                    ->schema([
                                                        TextInput::make('vehicle_type')
                                                            ->label('Jenis Kendaraan')
                                                            ->required()
                                                            ->placeholder('Contoh: CDD, Fuso, Wingbox')
                                                            ->prefixIcon('heroicon-m-truck')
                                                            ->maxLength(120),
                                                        TextInput::make('tonase')
                                                            ->label('Tonase')
                                                            ->placeholder('Contoh: 8 ton')
                                                            ->prefixIcon('heroicon-m-scale')
                                                            ->maxLength(64),
                                                        TextInput::make('total_unit')
                                                            ->label('Jumlah Unit')
                                                            ->numeric()
                                                            ->type('text')
                                                            ->inputMode('numeric')
                                                            ->extraInputAttributes(self::digitsOnlyInputAttributes())
                                                            ->minValue(0)
                                                            ->placeholder('0')
                                                            ->prefixIcon('heroicon-m-hashtag')
                                                            ->required(),
                                                    ])
                                                    ->itemLabel(static fn (array $state): ?string => filled($state['vehicle_type'] ?? null)
                                                        ? (string) $state['vehicle_type']
                                                        : null)
                                                    ->defaultItems(1)
                                                    ->minItems(1)
                                                    ->addActionLabel('Tambah Detail Armada')
                                                    ->addActionAlignment(Alignment::Left)
                                                    ->reorderable()
                                                    ->reorderableWithButtons()
                                                    ->collapsible()
                                                    ->cloneable()
                                                    ->helperText('Pastikan detail jenis kendaraan dan jumlah unit sesuai komposisi armada.')
                                                    ->columns(3)
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(6)
                                            ->columnSpanFull(),
                                        Section::make('Cakupan & Monitoring')
                                            ->description('Area layanan dan metode monitoring armada saat berjalan.')
                                            ->schema([
                                                Select::make('work_areas')
                                                    ->label('Area Kerja')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->preload()
                                                    ->native(false)
                                                    ->placeholder('Pilih area operasional')
                                                    ->prefixIcon('heroicon-m-map')
                                                    ->options(self::workAreaOptions())
                                                    ->helperText('Pilih cakupan area operasional transporter.')
                                                    ->columnSpan(3),
                                                Select::make('monitoring_methods')
                                                    ->label('Metode Monitoring')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->preload()
                                                    ->native(false)
                                                    ->placeholder('Pilih metode monitoring')
                                                    ->prefixIcon('heroicon-m-signal')
                                                    ->options(self::monitoringMethodOptions())
                                                    ->helperText('Pilih metode monitoring yang aktif digunakan.')
                                                    ->columnSpan(3),
                                            ])
                                            ->columns(6)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(6),
                            ]),

                        Tab::make('Struktur PIC')
                            ->icon('heroicon-o-users')
                            ->schema([
                                Section::make('PIC Multi Peran')
                                    ->description('Struktur PIC profesional: Pemilik/Atasan, Vendor Management, Operational, Proof of Delivery, dan Finance. Setiap kategori dapat berisi lebih dari satu kontak.')
                                    ->schema([
                                        self::picContactRepeater(
                                            statePath: 'pic_details.owner_executive',
                                            label: 'Pemilik Atau Atasan PIC',
                                            addActionLabel: 'Tambah PIC Pemilik/Atasan',
                                        )
                                            ->helperText('Isi pemilik, direktur, atau atasan utama sebagai decision maker.'),
                                        self::picContactRepeater(
                                            statePath: 'pic_details.vendor_management',
                                            label: 'Vendor Management PIC',
                                            addActionLabel: 'Tambah PIC Vendor Management',
                                        )
                                            ->helperText('Isi tim pengelola vendor untuk koordinasi operasional harian.'),
                                        self::picContactRepeater(
                                            statePath: 'pic_details.operational',
                                            label: 'Operational PIC',
                                            addActionLabel: 'Tambah PIC Operational',
                                        ),
                                        self::picContactRepeater(
                                            statePath: 'pic_details.proof_of_delivery',
                                            label: 'Proof of Delivery PIC',
                                            addActionLabel: 'Tambah PIC POD',
                                        ),
                                        self::picContactRepeater(
                                            statePath: 'pic_details.finance',
                                            label: 'Finance PIC',
                                            addActionLabel: 'Tambah PIC Finance',
                                        ),
                                    ])
                                    ->columns(6),
                            ]),
                    ])
                    ->persistTabInQueryString(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Code Vendor')
                    ->icon('heroicon-m-hashtag')
                    ->iconColor('gray')
                    ->weight(FontWeight::SemiBold)
                    ->copyable()
                    ->copyMessage('Kode vendor disalin')
                    ->searchable()
                    ->sortable()
                    ->width('13rem')
                    ->extraHeaderAttributes([
                        'class' => 'mv-col-sticky-code w-[13rem] min-w-[13rem] max-w-[13rem]',
                    ])
                    ->extraCellAttributes([
                        'class' => 'mv-col-sticky-code w-[13rem] min-w-[13rem] max-w-[13rem]',
                    ])
                    ->extraAttributes(['class' => 'tracking-wide whitespace-nowrap overflow-hidden text-ellipsis'])
                    ->toggleable(),

                TextColumn::make('vendor_name')
                    ->label('Nama Vendor')
                    ->icon('heroicon-m-building-office-2')
                    ->iconColor('primary')
                    ->weight(FontWeight::Bold)
                    ->formatStateUsing(static fn (?string $state): string => (string) Str::of((string) $state)->replaceMatches('/\s+/', ' ')->trim())
                    ->searchable(['vendor_name', 'code'])
                    ->sortable()
                    ->width('18rem')
                    ->extraHeaderAttributes([
                        'class' => 'mv-col-sticky-name w-[18rem] min-w-[18rem] max-w-[18rem]',
                    ])
                    ->extraCellAttributes([
                        'class' => 'mv-col-sticky-name w-[18rem] min-w-[18rem] max-w-[18rem]',
                    ])
                    ->extraAttributes(['class' => 'whitespace-nowrap overflow-hidden text-ellipsis'])
                    ->toggleable(),

                BadgeableColumn::make('entity_type')
                    ->label('Jenis Entitas')
                    ->icon('heroicon-m-tag')
                    ->iconColor('primary')
                    ->formatStateUsing(fn (?string $state): string => self::entityTypeOptions()[$state ?? ''] ?? '-')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'badan_hukum' ? 'primary' : 'warning')
                    ->asPills()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(),

                BadgeableColumn::make('vendor_status')
                    ->label('Status Vendor')
                    ->icon(fn (?string $state): string => match ($state) {
                        'active' => 'heroicon-m-check-badge',
                        'inactive' => 'heroicon-m-x-circle',
                        'hold' => 'heroicon-m-no-symbol',
                        'pending' => 'heroicon-m-clock',
                        default => 'heroicon-m-question-mark-circle',
                    })
                    ->iconColor(fn (?string $state): string => self::vendorStatusColor($state))
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'hold' => 'Suspended',
                        default => MasterVendor::vendorStatusLabel((string) $state),
                    })
                    ->badge()
                    ->color(fn (?string $state): string => self::vendorStatusColor($state))
                    ->asPills()
                    ->sortable()
                    ->alignCenter()
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->toggleable(),

                TextColumn::make('phone')
                    ->label('Telepon & Email')
                    ->icon('heroicon-m-phone')
                    ->iconColor('gray')
                    ->formatStateUsing(fn (?string $state): string => self::formatPhone($state) ?? '—')
                    ->description(fn (MasterVendor $record): string => $record->email ?: '—')
                    ->copyable()
                    ->copyableState(fn (MasterVendor $record): string => trim(
                        (self::formatPhone($record->phone) ?? '-')
                        ."\n"
                        .($record->email ?? '-')
                    ))
                    ->copyMessage('Nomor telepon disalin')
                    ->searchable(['phone', 'email'])
                    ->toggleable(),

                TextColumn::make('bank_name')
                    ->label('Nama Bank')
                    ->icon('heroicon-m-building-library')
                    ->iconColor('gray')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? MasterVendor::bankNameLabel($state) : '—')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('bank_account_number')
                    ->label('Nomor Rekening')
                    ->icon('heroicon-m-credit-card')
                    ->iconColor('gray')
                    ->placeholder('—')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor rekening disalin')
                    ->extraAttributes(['class' => 'whitespace-nowrap'])
                    ->toggleable(),

                TextColumn::make('bank_account_holder')
                    ->label('Nama Penerima')
                    ->icon('heroicon-m-user')
                    ->iconColor('gray')
                    ->placeholder('—')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nama penerima disalin')
                    ->toggleable(),

                BadgeableColumn::make('company_status')
                    ->label('Status PPN/PKP')
                    ->icon('heroicon-m-receipt-percent')
                    ->iconColor('gray')
                    ->formatStateUsing(static fn (?string $state): string => MasterVendor::companyStatusLabel((string) $state))
                    ->badge()
                    ->color(static fn (?string $state): string => $state === 'non_pkp' ? 'gray' : 'warning')
                    ->searchable()
                    ->toggleable(),

                BadgeableColumn::make('income_tax_status')
                    ->label('Status PPh')
                    ->icon('heroicon-m-calculator')
                    ->iconColor('gray')
                    ->formatStateUsing(static fn (?string $state): string => MasterVendor::incomeTaxStatusLabel((string) $state))
                    ->badge()
                    ->color(static fn (?string $state): string => $state === 'lainnya' ? 'gray' : 'danger')
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('vendor_status')
                    ->label('Status Vendor')
                    ->options(fn (): array => MasterVendor::vendorStatusOptions())
                    ->searchable()
                    ->multiple(),
                SelectFilter::make('entity_type')
                    ->label('Jenis Entitas')
                    ->options(self::entityTypeOptions())
                    ->searchable(),
                SelectFilter::make('company_status')
                    ->label('Status Perusahaan')
                    ->options(fn (): array => MasterVendor::companyStatusOptions())
                    ->searchable(),
                SelectFilter::make('income_tax_status')
                    ->label('Status PPh')
                    ->options(fn (): array => MasterVendor::incomeTaxStatusOptions())
                    ->searchable(),
                SelectFilter::make('bank_name')
                    ->label('Bank')
                    ->options(fn (): array => MasterVendor::bankNameOptions())
                    ->searchable(),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->headerActions([
                FilamentExportHeaderAction::make('exportAll')
                    ->label('Ekspor')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->extraAttributes(['class' => 'hidden'])
                    ->directDownload()
                    ->disablePreview()
                    ->tooltip('Ekspor data vendor ke Excel/CSV/PDF')
                    ->mountUsing(static function (FilamentExportHeaderAction $action): void {
                        if (! MasterVendor::query()->exists()) {
                            Notification::make()
                                ->title('Tidak Ada Data untuk Diekspor')
                                ->body('Belum ada vendor yang terdaftar. Tambahkan data vendor terlebih dahulu.')
                                ->warning()
                                ->duration(6000)
                                ->send();
                            $action->halt();
                        }
                    })
                    ->fileName('master-vendors_'.now()->format('d-M-Y'))
                    ->defaultFormat('xlsx')
                    ->defaultPageOrientation('landscape')
                    ->timeFormat('d-M-Y_H-i')
                    ->withColumns([
                        TextColumn::make('code')
                            ->label('Code Vendor'),
                        TextColumn::make('vendor_name')
                            ->label('Nama Vendor'),
                        TextColumn::make('phone')
                            ->label('Telepon'),
                        TextColumn::make('email')
                            ->label('Email'),
                        TextColumn::make('vendor_status')
                            ->label('Status Vendor')
                            ->formatStateUsing(static fn (?string $state): string => MasterVendor::vendorStatusLabel((string) $state)),
                        TextColumn::make('entity_type')
                            ->label('Jenis Entitas')
                            ->formatStateUsing(static fn (?string $state): string => self::entityTypeOptions()[$state ?? ''] ?? ($state ?? '-')),
                        TextColumn::make('company_status')
                            ->label('Status PPN/PKP')
                            ->formatStateUsing(static fn (?string $state): string => MasterVendor::companyStatusLabel((string) $state)),
                        TextColumn::make('income_tax_status')
                            ->label('Status PPh')
                            ->formatStateUsing(static fn (?string $state): string => MasterVendor::incomeTaxStatusLabel((string) $state)),
                        TextColumn::make('bank_name')
                            ->label('Nama Bank'),
                        TextColumn::make('bank_account_number')
                            ->label('No. Rekening'),
                        TextColumn::make('bank_account_holder')
                            ->label('Nama Penerima'),
                        TextColumn::make('created_at')
                            ->label('Terdaftar Pada')
                            ->dateTime('d M Y, H:i'),
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('View')
                        ->icon('heroicon-o-eye')
                        ->color('info')
                        ->slideOver()
                        ->modalWidth('7xl'),
                    ActivityLogTimelineTableAction::make()
                        ->label('Riwayat')
                        ->icon('heroicon-o-clock')
                        ->color('gray')
                        ->limit(20),
                    Tables\Actions\EditAction::make()
                        ->label('Edit'),
                    Tables\Actions\DeleteAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Vendor')
                        ->modalDescription('Apakah Anda yakin ingin menghapus vendor ini? Data akan dipindahkan ke tempat sampah dan masih dapat dipulihkan.')
                        ->modalSubmitActionLabel('Ya, Hapus'),
                    Tables\Actions\RestoreAction::make()
                        ->label('Pulihkan')
                        ->icon('heroicon-o-arrow-uturn-left'),
                    Tables\Actions\ForceDeleteAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Permanen Vendor')
                        ->modalDescription('Apakah Anda yakin ingin menghapus vendor ini secara permanen? Tindakan ini tidak dapat dibatalkan.')
                        ->modalSubmitActionLabel('Ya, Hapus Permanen'),
                ])
                    ->dropdown(true)
                    ->icon('heroicon-o-ellipsis-horizontal-circle')
                    ->label('Aksi')
                    ->tooltip('Tindakan'),
            ])
            ->bulkActions([
                FilamentExportBulkAction::make('exportSelected')
                    ->label('Export Selected')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->directDownload()
                    ->disablePreview()
                    ->fileName('vendors_selected_'.now()->format('d-M-Y'))
                    ->defaultFormat('xlsx')
                    ->defaultPageOrientation('landscape')
                    ->timeFormat('d-M-Y_H-i')
                    ->withColumns([
                        TextColumn::make('code')
                            ->label('Code Vendor'),
                        TextColumn::make('vendor_name')
                            ->label('Nama Vendor'),
                        TextColumn::make('phone')
                            ->label('Telepon'),
                        TextColumn::make('email')
                            ->label('Email'),
                        TextColumn::make('vendor_status')
                            ->label('Status Vendor')
                            ->formatStateUsing(static fn (?string $state): string => MasterVendor::vendorStatusLabel((string) $state)),
                        TextColumn::make('entity_type')
                            ->label('Jenis Entitas')
                            ->formatStateUsing(static fn (?string $state): string => self::entityTypeOptions()[$state ?? ''] ?? ($state ?? '-')),
                        TextColumn::make('company_status')
                            ->label('Status PPN/PKP')
                            ->formatStateUsing(static fn (?string $state): string => MasterVendor::companyStatusLabel((string) $state)),
                        TextColumn::make('income_tax_status')
                            ->label('Status PPh')
                            ->formatStateUsing(static fn (?string $state): string => MasterVendor::incomeTaxStatusLabel((string) $state)),
                        TextColumn::make('bank_name')
                            ->label('Nama Bank'),
                        TextColumn::make('bank_account_number')
                            ->label('No. Rekening'),
                        TextColumn::make('bank_account_holder')
                            ->label('Nama Penerima'),
                        TextColumn::make('created_at')
                            ->label('Terdaftar Pada')
                            ->dateTime('d M Y, H:i'),
                    ]),
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('markActive')
                        ->label('Set Active')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(static function (Collection $records): void {
                            $records->each(static fn (MasterVendor $record): bool => $record->update(['vendor_status' => 'active']));

                            Notification::make()
                                ->title('Status vendor diperbarui')
                                ->body(number_format($records->count()).' vendor ditandai sebagai Active.')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('markInactive')
                        ->label('Set Inactive')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(static function (Collection $records): void {
                            $records->each(static fn (MasterVendor $record): bool => $record->update(['vendor_status' => 'inactive']));

                            Notification::make()
                                ->title('Status vendor diperbarui')
                                ->body(number_format($records->count()).' vendor ditandai sebagai Inactive.')
                                ->warning()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('markHold')
                        ->label('Set Suspended')
                        ->icon('heroicon-o-no-symbol')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(static function (Collection $records): void {
                            $records->each(static fn (MasterVendor $record): bool => $record->update(['vendor_status' => 'hold']));

                            Notification::make()
                                ->title('Status vendor diperbarui')
                                ->body(number_format($records->count()).' vendor ditandai sebagai Suspended.')
                                ->warning()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Vendor Terpilih')
                        ->modalDescription('Apakah Anda yakin ingin menghapus vendor yang dipilih? Data akan dipindahkan ke tempat sampah.')
                        ->modalSubmitActionLabel('Ya, Hapus'),
                    Tables\Actions\RestoreBulkAction::make()
                        ->label('Pulihkan'),
                    Tables\Actions\ForceDeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Permanen Vendor Terpilih')
                        ->modalDescription('Apakah Anda yakin ingin menghapus semua vendor yang dipilih secara permanen? Tindakan ini tidak dapat dibatalkan.')
                        ->modalSubmitActionLabel('Ya, Hapus Permanen'),
                ]),
            ])
            ->recordCheckboxPosition(RecordCheckboxPosition::BeforeCells)
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->searchOnBlur()
            ->searchPlaceholder('Cari code vendor, nama vendor, telepon, email, bank, atau rekening...')
            ->deferLoading()
            ->paginationPageOptions([10, 25, 50, 100])
            ->filtersFormColumns(2)
            ->columnToggleFormColumns(2)
            ->persistSearchInSession()
            ->persistSortInSession()
            ->persistFiltersInSession()
            ->recordClasses(fn (MasterVendor $record): string => match ($record->vendor_status) {
                'inactive' => 'opacity-60',
                'hold' => 'border-l-2 border-l-danger-400',
                default => '',
            })
            ->emptyStateIcon('heroicon-o-building-office-2')
            ->emptyStateHeading('Vendor Directory Masih Kosong')
            ->emptyStateDescription('Belum ada data vendor terdaftar. Bangun vendor database yang profesional untuk memperkuat proses procurement dan compliance perusahaan Anda.')
            ->emptyStateActions([
                Tables\Actions\Action::make('createFirstVendor')
                    ->label('Daftarkan Vendor Pertama')
                    ->icon('heroicon-m-sparkles')
                    ->color('primary')
                    ->tooltip('Buka form pendaftaran vendor baru')
                    ->url(static fn (): string => static::getUrl('create')),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ActivitylogRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterVendors::route('/'),
            'create' => Pages\CreateMasterVendor::route('/create'),
            'edit' => Pages\EditMasterVendor::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [
            'code',
            'vendor_name',
            'vendor_status',
            'registration_source',
            'entity_type',
            'transporter_manager',
            'phone',
            'email',
            'npwp_number',
            'bank_account_number',
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * @return array<string, string>
     */
    public static function entityTypeOptions(): array
    {
        return [
            'perorangan' => 'Perorangan',
            'badan_hukum' => 'Badan Hukum',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function registrationSourceOptions(): array
    {
        return [
            'admin' => 'Admin',
            'public_form' => 'Public Form',
        ];
    }

    private static function picContactRepeater(string $statePath, string $label, string $addActionLabel): Repeater
    {
        return Repeater::make($statePath)
            ->label($label)
            ->afterStateHydrated(static function (Repeater $component, ?array $state): void {
                if (! is_array($state) || $state === []) {
                    $component->state([
                        [],
                    ]);
                }
            })
            ->schema([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(160)
                    ->prefixIcon('heroicon-m-user')
                    ->live(onBlur: true)
                    ->afterStateUpdated(static function (?string $state, Set $set): void {
                        $set('name', MasterVendor::formatPersonName($state));
                    })
                    ->columnSpan(['default' => 1, 'sm' => 1]),
                TextInput::make('phone')
                    ->label('Nomor HP')
                    ->required()
                    ->tel()
                    ->maxLength(32)
                    ->rule('regex:/^\+62\s8\d{2}(?:-\d{3,4}){1,3}$/')
                    ->prefixIcon('heroicon-m-phone')
                    ->helperText('Format: +62 812-1235-0164.')
                    ->live(onBlur: true)
                    ->afterStateUpdated(static function (?string $state, Set $set): void {
                        $set('phone', MasterVendor::formatPicPhone($state));
                    })
                    ->dehydrateStateUsing(static fn (?string $state): ?string => MasterVendor::formatPicPhone($state))
                    ->columnSpan(['default' => 1, 'sm' => 1]),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->prefixIcon('heroicon-m-envelope')
                    ->columnSpan(['default' => 1, 'sm' => 1]),
            ])
            ->defaultItems(1)
            ->minItems(1)
            ->columns(['default' => 1, 'sm' => 3])
            ->addActionLabel($addActionLabel)
            ->addActionAlignment(Alignment::Left)
            ->reorderable()
            ->columnSpanFull();
    }

    /**
     * @return array<string, string>
     */
    private static function transporterManagerOptions(?string $currentValue = null): array
    {
        $options = User::query()
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->orderBy('name')
            ->limit(200)
            ->pluck('name', 'name')
            ->all();

        if (filled($currentValue)) {
            $selectedUser = self::resolveTransporterManagerUser($currentValue);

            if ($selectedUser !== null) {
                $selectedLabel = self::formatTransporterManagerLabel($selectedUser);
                $options[$selectedLabel] = $selectedLabel;
            } else {
                $currentLabel = trim((string) $currentValue);

                if ($currentLabel !== '') {
                    $options[$currentLabel] = $currentLabel;
                }
            }
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    private static function transporterManagerSearchResults(string $search): array
    {
        $query = User::query()
            ->select(['id', 'username', 'name'])
            ->orderBy('name');

        $query->where(function (Builder $builder) use ($search): void {
            $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%");
        });

        return $query
            ->limit(50)
            ->get()
            ->mapWithKeys(static fn (User $user): array => [
                self::formatTransporterManagerLabel($user) => self::formatTransporterManagerLabel($user),
            ])
            ->all();
    }

    private static function transporterManagerOptionLabel(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        static $labelCache = [];

        $cacheKey = (string) $value;

        if (isset($labelCache[$cacheKey])) {
            return $labelCache[$cacheKey];
        }

        $user = self::resolveTransporterManagerUser($cacheKey);
        $label = $user !== null
            ? self::formatTransporterManagerLabel($user)
            : $cacheKey;

        $labelCache[$cacheKey] = $label;

        return $label;
    }

    private static function resolveTransporterManagerUser(string $value): ?User
    {
        $query = User::query()->select(['id', 'username', 'name']);

        if (is_numeric($value)) {
            return $query->find((int) $value);
        }

        return $query
            ->where('name', $value)
            ->orWhere('username', $value)
            ->first();
    }

    private static function formatTransporterManagerLabel(User $user): string
    {
        $name = trim((string) $user->name);

        if ($name !== '') {
            return $name;
        }

        return trim((string) $user->username) !== ''
            ? (string) $user->username
            : (string) $user->id;
    }

    /**
     * @return array<string, string>
     */
    private static function fleetOwnershipOptions(): array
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
    private static function serviceTypeOptions(): array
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
    private static function workAreaOptions(): array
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
    private static function monitoringMethodOptions(): array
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
    private static function supportCustomerOptions(): array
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
     * @return list<string>
     */
    private static function standardDocumentFileTypes(): array
    {
        return [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp',
        ];
    }

    private static function generateReadableStorageFileName(TemporaryUploadedFile $file): string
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

    private static function identityLegalDirectory(string $subFolder): string
    {
        return 'backoffice/master-vendors/identity-legal/'.trim($subFolder, '/').'/'.now()->format('Y/m/d');
    }

    private static function taxDirectory(string $subFolder): string
    {
        return 'backoffice/master-vendors/tax/'.trim($subFolder, '/').'/'.now()->format('Y/m/d');
    }

    private static function extractFirstMediaPath(mixed $value): ?string
    {
        if (is_string($value)) {
            return filled($value) ? $value : null;
        }

        if (! is_array($value)) {
            return null;
        }

        foreach ($value as $path) {
            if (is_string($path) && filled($path)) {
                return $path;
            }
        }

        return null;
    }

    private static function extractFirstExistingMediaPath(mixed $value): ?string
    {
        $firstPath = self::extractFirstMediaPath($value);

        return self::mediaPathExists($firstPath) ? $firstPath : null;
    }

    private static function publicStorageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $disk = Storage::disk('public');

        if (! $disk instanceof FilesystemAdapter) {
            return null;
        }

        return $disk->url((string) $path);
    }

    private static function mediaPathExists(?string $path): bool
    {
        return filled($path) && Storage::disk('public')->exists((string) $path);
    }

    private static function isSkbStatus(?string $state): bool
    {
        return filled($state) && Str::startsWith($state, 'skb_');
    }

    private static function vendorStatusColor(?string $status): string
    {
        return match ($status) {
            'active' => 'success',
            'inactive' => 'gray',
            'pending' => 'warning',
            'hold' => 'danger',
            default => 'gray',
        };
    }

    private static function isNewWithin24Hours(MasterVendor $record): bool
    {
        if ($record->created_at === null) {
            return false;
        }

        // OCTANE SAFE: Do NOT use static caching for time-based values.
        // Static variables survive across requests in the same worker process,
        // causing the threshold to become permanently stale after the first request.
        return $record->created_at->greaterThanOrEqualTo(now()->subHours(24));
    }

    private static function formatPhone(?string $phone): ?string
    {
        if (blank($phone)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with((string) $digits, '62') && strlen((string) $digits) >= 11) {
            $local = substr((string) $digits, 2);
            $p1 = substr($local, 0, 3);
            $p2 = substr($local, 3, 4);
            $p3 = substr($local, 7);

            return "+62 {$p1}-{$p2}-{$p3}";
        }

        return $phone;
    }

    /**
     * @return array<string, string>
     */
    private static function digitsOnlyInputAttributes(): array
    {
        return [
            'pattern' => '[0-9]*',
            'oninput' => "this.value = this.value.replace(/[^0-9]/g, '')",
        ];
    }
}
