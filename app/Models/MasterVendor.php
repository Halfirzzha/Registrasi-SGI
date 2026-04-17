<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use App\Providers\AppServiceProvider;
use Rmsramos\Activitylog\Traits\HasCustomActivityResource;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Throwable;

/**
 * Aggregate root for vendor master data.
 *
 * The model contains normalization and option-mapping helpers used by
 * Filament resources, request validation, and import/export flows.
 *
 * @property string|null $code
 */
class MasterVendor extends Model
{
    use HasCustomActivityResource;
    use LogsActivity;
    use SoftDeletes;

    public const VENDOR_CODE_COMPANY_PREFIX = 'SGI';

    public const VENDOR_CODE_PREFIX = 'VND';

    /**
     * @var array<string, array<string, string>>
     */
    protected static array $enumOptionsCache = [];

    /**
     * @var array<string, string>
     */
    public const COMPANY_STATUS_OPTIONS = [
        'non_pkp' => 'NON PKP',
        'lainnya' => 'LAINNYA',
    ];

    /**
     * @var array<string, string>
     */
    public const INCOME_TAX_STATUS_OPTIONS = [
        'pph_23_2_jasa' => 'PPH 23 2% JASA',
        'lainnya' => 'LAINNYA',
    ];

    /**
     * @var array<string, string>
     */
    public const VENDOR_STATUS_OPTIONS = [
        'pending' => 'Pending',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'hold' => 'Hold',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'entity_type',
        'vendor_name',
        'vendor_status',
        'registration_source',
        'phone',
        'email',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'npwp_number',
        'npwp_file_path',
        'ktp_number',
        'ktp_file_path',
        'siup_number',
        'siup_file_path',
        'nib_number',
        'nib_file_path',
        'akta_perusahaan_file_path',
        'skt_djp_file_path',
        'surat_pernyataan_non_pkp_file_path',
        'surat_pernyataan_domisili_file_path',
        'surat_pernyataan_bank_account_file_path',
        'legal_document_files',
        'additional_documents',
        'garage_address',
        'address',
        'company_status',
        'company_status_other',
        'income_tax_status',
        'income_tax_status_other',
        'skb_file_path',
        'skb_expired_at',
        'transporter_manager',
        'service_types',
        'fleet_ownership',
        'total_fleet_own',
        'total_fleet_subcontractor',
        'fleet_details',
        'work_areas',
        'monitoring_methods',
        'support_customers',
        'pic_details',
        'vendor_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skb_expired_at' => 'date',
            'total_fleet_own' => 'integer',
            'total_fleet_subcontractor' => 'integer',
            'legal_document_files' => 'array',
            'additional_documents' => 'array',
            'service_types' => 'array',
            'fleet_details' => 'array',
            'work_areas' => 'array',
            'monitoring_methods' => 'array',
            'support_customers' => 'array',
            'pic_details' => 'array',
        ];
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            set: static fn (?string $value): ?string => static::normalizeVendorCodeForStorage($value),
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            set: static fn (?string $value): ?string => static::normalizeCompanyPhone($value),
        );
    }

    protected function bankAccountHolder(): Attribute
    {
        return Attribute::make(
            set: static fn (?string $value): ?string => static::formatPersonName($value),
        );
    }

    protected function npwpFilePath(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): ?string => static::normalizeStoragePath($value),
        );
    }

    protected function legalDocumentFiles(): Attribute
    {
        return Attribute::make(
            set: static function (mixed $value): ?string {
                $normalized = static::normalizeStoragePathArray($value);
                return $normalized !== [] ? (json_encode($normalized) ?: null) : null;
            },
        );
    }

    protected function additionalDocuments(): Attribute
    {
        return Attribute::make(
            set: static function (mixed $value): ?string {
                $normalized = static::normalizeStoragePathArray($value);
                return $normalized !== [] ? (json_encode($normalized) ?: null) : null;
            },
        );
    }

    protected function serviceTypes(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): string => json_encode(static::normalizeStringArray($value)) ?: '[]',
        );
    }

    protected function workAreas(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): string => json_encode(static::normalizeStringArray($value)) ?: '[]',
        );
    }

    protected function monitoringMethods(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): string => json_encode(static::normalizeStringArray($value)) ?: '[]',
        );
    }

    protected function supportCustomers(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): string => json_encode(static::normalizeStringArray($value)) ?: '[]',
        );
    }

    protected function fleetDetails(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): string => json_encode(static::normalizeFleetDetails($value)) ?: '[]',
        );
    }

    protected function picDetails(): Attribute
    {
        return Attribute::make(
            set: static function (mixed $value): ?string {
                $normalized = static::normalizePicDetails($value);
                return $normalized !== null ? (json_encode($normalized) ?: null) : null;
            },
        );
    }

    protected static function booted(): void
    {
        static::creating(function (self $vendor): void {
            if (blank($vendor->code)) {
                $vendor->code = static::generateNextCode();
            }
        });

        static::saving(function (self $vendor): void {
            $pathColumns = [
                'npwp_file_path',
                'ktp_file_path',
                'siup_file_path',
                'nib_file_path',
                'akta_perusahaan_file_path',
                'skt_djp_file_path',
                'surat_pernyataan_non_pkp_file_path',
                'surat_pernyataan_domisili_file_path',
                'surat_pernyataan_bank_account_file_path',
                'skb_file_path',
            ];

            foreach ($pathColumns as $pathColumn) {
                $vendor->{$pathColumn} = static::normalizeStoragePath($vendor->{$pathColumn});
            }

            $vendor->npwp_number = static::normalizeDigitsOnly($vendor->npwp_number);
            $vendor->ktp_number = static::normalizeDigitsOnly($vendor->ktp_number);

            if (blank($vendor->entity_type)) {
                $vendor->entity_type = 'badan_hukum';
            }

            if (blank($vendor->registration_source)) {
                $vendor->registration_source = 'admin';
            }

            if (blank($vendor->vendor_status)) {
                $vendor->vendor_status = 'pending';
            }

            if ($vendor->registration_source === 'admin' && blank($vendor->transporter_manager)) {
                throw new InvalidArgumentException('Transporter Manager wajib diisi untuk source admin.');
            }

            if ($vendor->company_status !== 'lainnya') {
                $vendor->company_status_other = null;
            }

            if ($vendor->income_tax_status !== 'lainnya') {
                $vendor->income_tax_status_other = null;
            }

            $isSkbStatus = Str::startsWith((string) $vendor->income_tax_status, 'skb_');

            if (blank($vendor->npwp_file_path)) {
                throw new InvalidArgumentException('File NPWP wajib diisi.');
            }

            if (! static::isPdfStoragePath($vendor->npwp_file_path)) {
                throw new InvalidArgumentException('File NPWP wajib berformat PDF.');
            }


            if ($vendor->company_status === 'lainnya' && blank($vendor->company_status_other)) {
                throw new InvalidArgumentException('Company Status Other wajib diisi jika company status = lainnya.');
            }

            if ($vendor->income_tax_status === 'lainnya' && blank($vendor->income_tax_status_other)) {
                throw new InvalidArgumentException('Income Tax Status Other wajib diisi jika income tax status = lainnya.');
            }

            if (filled($vendor->npwp_number) && preg_match('/^[0-9]{15,16}$/', (string) $vendor->npwp_number) !== 1) {
                throw new InvalidArgumentException('NPWP wajib 15 atau 16 digit angka.');
            }

            if ($vendor->entity_type === 'perorangan') {
                if (preg_match('/^[0-9]{16}$/', (string) $vendor->ktp_number) !== 1) {
                    throw new InvalidArgumentException('KTP wajib 16 digit angka untuk vendor perorangan.');
                }

                if (blank($vendor->ktp_file_path)) {
                    throw new InvalidArgumentException('File KTP wajib diisi untuk vendor perorangan.');
                }
            }

            if ($isSkbStatus) {
                if (blank($vendor->skb_file_path) || blank($vendor->skb_expired_at)) {
                    throw new InvalidArgumentException('File SKB dan tanggal expired SKB wajib diisi untuk status SKB.');
                }
            } else {
                $vendor->skb_file_path = null;
                $vendor->skb_expired_at = null;
            }

            $vendor->total_fleet_own = max(0, (int) ($vendor->total_fleet_own ?? 0));
            $vendor->total_fleet_subcontractor = max(0, (int) ($vendor->total_fleet_subcontractor ?? 0));

            if ($vendor->fleet_ownership === '100_sendiri' && $vendor->total_fleet_subcontractor > 0) {
                throw new InvalidArgumentException('Fleet ownership 100_sendiri tidak boleh memiliki total subcontractor > 0.');
            }

            if ($vendor->fleet_ownership === '100_subcontractor' && $vendor->total_fleet_own > 0) {
                throw new InvalidArgumentException('Fleet ownership 100_subcontractor tidak boleh memiliki total own fleet > 0.');
            }

        });

    }

    /**
     * @return array<string, string>
     */
    public static function companyStatusOptions(): array
    {
        return static::uppercaseOptionLabels(
            static::enumOptionsFromDatabase('company_status', self::COMPANY_STATUS_OPTIONS),
        );
    }

    /**
     * @return array<string, string>
     */
    public static function incomeTaxStatusOptions(): array
    {
        return static::uppercaseOptionLabels(
            static::enumOptionsFromDatabase('income_tax_status', self::INCOME_TAX_STATUS_OPTIONS),
        );
    }

    /**
     * @return array<string, string>
     */
    public static function vendorStatusOptions(): array
    {
        return static::enumOptionsFromDatabase('vendor_status', self::VENDOR_STATUS_OPTIONS);
    }

    /**
     * @return array<string, string>
     */
    public static function bankNameOptions(): array
    {
        return static::enumOptionsFromDatabase('bank_name', []);
    }

    public static function companyStatusLabel(?string $value): string
    {
        if (blank($value)) {
            return '-';
        }

        $options = static::companyStatusOptions();

        return $options[$value] ?? Str::upper(static::humanizeStatusValue($value));
    }

    public static function incomeTaxStatusLabel(?string $value): string
    {
        if (blank($value)) {
            return '-';
        }

        $options = static::incomeTaxStatusOptions();

        return $options[$value] ?? Str::upper(static::humanizeStatusValue($value));
    }

    public static function vendorStatusLabel(?string $value): string
    {
        if (blank($value)) {
            return '-';
        }

        $options = static::vendorStatusOptions();

        return $options[$value] ?? static::humanizeStatusValue($value);
    }

    public static function bankNameLabel(?string $value): string
    {
        if (blank($value)) {
            return '-';
        }

        $options = static::bankNameOptions();

        return $options[$value] ?? $value;
    }

    public static function generateNextCode(): string
    {
        return static::composeVendorCodeFromSuffix('AUTO');
    }

    public static function nextVendorCodePrefix(): string
    {
        $sequence = static::nextVendorCodeSequence();

        return sprintf('%s - %s %02d - ', self::VENDOR_CODE_COMPANY_PREFIX, self::VENDOR_CODE_PREFIX, $sequence);
    }

    public static function composeVendorCodeFromSuffix(?string $suffix): string
    {
        $normalizedSuffix = static::normalizeVendorCodeSuffix($suffix);

        if ($normalizedSuffix === '') {
            throw new InvalidArgumentException('Suffix Vendor Code wajib diisi.');
        }

        return static::nextVendorCodePrefix().$normalizedSuffix;
    }

    public static function normalizeVendorCodeSuffix(?string $suffix): string
    {
        if (blank($suffix)) {
            return '';
        }

        return Str::of((string) $suffix)
            ->upper()
            ->replaceMatches('/[^A-Z0-9-]+/', '-')
            ->trim('-')
            ->substr(0, 24)
            ->value();
    }

    protected static function normalizeVendorCodeForStorage(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim((string) $value)) ?? '';

        if ($normalized === '') {
            return null;
        }

        return Str::upper($normalized);
    }

    protected static function normalizeDigitsOnly(mixed $value): ?string
    {
        if (! is_string($value) || blank($value)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $value) ?? '';

        return $digits !== '' ? $digits : null;
    }

    protected static function decodeJsonInput(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : $value;
    }

    protected static function normalizeStoragePathArray(mixed $value): array
    {
        $value = static::decodeJsonInput($value);

        if (! is_array($value)) {
            return [];
        }

        return collect($value)
            ->filter(fn (mixed $path): bool => is_string($path) && trim($path) !== '')
            ->map(static fn (string $path): ?string => static::normalizeStoragePath($path))
            ->filter(fn (?string $path): bool => filled($path))
            ->unique()
            ->values()
            ->all();
    }

    protected static function normalizeStringArray(mixed $value): array
    {
        $value = static::decodeJsonInput($value);

        if (! is_array($value)) {
            return [];
        }

        return collect($value)
            ->filter(fn (mixed $item): bool => is_string($item) && trim($item) !== '')
            ->map(static fn (string $item): string => trim($item))
            ->unique()
            ->values()
            ->all();
    }

    protected static function normalizeFleetDetails(mixed $value): array
    {
        $value = static::decodeJsonInput($value);

        if (! is_array($value)) {
            return [];
        }

        return collect($value)
            ->filter(fn (mixed $entry): bool => is_array($entry))
            ->map(static function (array $entry): ?array {
                $vehicleType = trim((string) ($entry['vehicle_type'] ?? ''));

                if ($vehicleType === '') {
                    return null;
                }

                $tonase = trim((string) ($entry['tonase'] ?? ''));
                $totalUnit = max(0, (int) ($entry['total_unit'] ?? 0));

                return [
                    'vehicle_type' => $vehicleType,
                    'tonase' => $tonase !== '' ? $tonase : null,
                    'total_unit' => $totalUnit,
                ];
            })
            ->filter(fn (?array $entry): bool => is_array($entry))
            ->values()
            ->all();
    }

    protected static function normalizePicDetails(mixed $value): ?array
    {
        $value = static::decodeJsonInput($value);

        if (! is_array($value) || $value === [] || array_is_list($value)) {
            return null;
        }

        $normalized = [
            'owner_executive' => static::normalizePicSourceEntries([
                $value['owner_executive'] ?? [],
                $value['owner'] ?? null,
            ]),
            'vendor_management' => static::normalizePicSourceEntries([
                $value['vendor_management'] ?? [],
                $value['sales_marketing'] ?? [],
            ]),
            'operational' => static::normalizePicSourceEntries([
                $value['operational'] ?? [],
            ]),
            'proof_of_delivery' => static::normalizePicSourceEntries([
                $value['proof_of_delivery'] ?? [],
                $value['pod_suratan_jalan'] ?? null,
            ]),
            'finance' => static::normalizePicSourceEntries([
                $value['finance'] ?? [],
            ]),
        ];

        $normalized = array_filter(
            $normalized,
            static fn (array $entries): bool => $entries !== [],
        );

        return $normalized !== [] ? $normalized : null;
    }

    /**
     * @param  list<mixed>  $sources
     * @return array<int, array{name?: string, phone?: string, email?: string}>
     */
    protected static function normalizePicSourceEntries(array $sources): array
    {
        return collect($sources)
            ->flatMap(static fn (mixed $source): array => static::normalizePicListEntries($source))
            ->values()
            ->all();
    }

    /**
     * @return array{name?: string, phone?: string, email?: string}|null
     */
    protected static function normalizeSinglePicEntry(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $name = trim((string) ($value['name'] ?? ''));
        $phone = static::normalizePicPhone(is_string($value['phone'] ?? null) ? $value['phone'] : null);
        $email = trim((string) ($value['email'] ?? ''));

        $entry = [];

        if ($name !== '') {
            $entry['name'] = static::formatPersonName($name);
        }

        if (filled($phone)) {
            $entry['phone'] = $phone;
        }

        if ($email !== '') {
            $entry['email'] = Str::lower($email);
        }

        return $entry !== [] ? $entry : null;
    }

    /**
     * @return array<int, array{name?: string, phone?: string, email?: string}>
     */
    protected static function normalizePicListEntries(mixed $value): array
    {
        $value = static::decodeJsonInput($value);

        if (! is_array($value)) {
            return [];
        }

        if (! array_is_list($value)) {
            $value = [$value];
        }

        return collect($value)
            ->filter(fn (mixed $entry): bool => is_array($entry))
            ->map(static fn (array $entry): ?array => static::normalizeSinglePicEntry($entry))
            ->filter(fn (?array $entry): bool => is_array($entry))
            ->values()
            ->all();
    }

    protected static function nextVendorCodeSequence(): int
    {
        $likePattern = self::VENDOR_CODE_COMPANY_PREFIX.' - '.self::VENDOR_CODE_PREFIX.'%';
        $regex = '/^'
            .preg_quote(self::VENDOR_CODE_COMPANY_PREFIX, '/')
            .'\\s*-\\s*'
            .preg_quote(self::VENDOR_CODE_PREFIX, '/')
            .'\\s*(\\d+)\\s*-/i';

        // lockForUpdate() serializes concurrent sequence reads inside a transaction,
        // preventing two simultaneous registrations from receiving the same sequence
        // number and colliding on the unique 'code' column constraint.
        // Must be called within a DB transaction (guaranteed by wrapInDatabaseTransaction).
        $lastCode = static::query()
            ->withTrashed()
            ->where('code', 'like', $likePattern)
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('code');

        if (is_string($lastCode) && preg_match($regex, $lastCode, $matches) === 1) {
            return max(1, ((int) $matches[1]) + 1);
        }

        return max(1, ((int) static::query()->withTrashed()->count()) + 1);
    }

    protected static function normalizeCompanyPhone(?string $value): ?string
    {
        return static::formatCompanyPhone($value);
    }

    protected static function normalizePicPhone(?string $value): ?string
    {
        return static::formatPicPhone($value);
    }

    public static function formatPersonName(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $normalized = preg_replace('/\s+/', ' ', trim((string) $value)) ?? '';

        if ($normalized === '') {
            return null;
        }

        return Str::of($normalized)
            ->lower()
            ->title()
            ->value();
    }

    public static function formatCompanyPhone(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', (string) $value) ?? '';

        if ($digits === '') {
            return null;
        }

        $mobileCandidate = $digits;

        if (str_starts_with($mobileCandidate, '62')) {
            $mobileCandidate = '0'.substr($mobileCandidate, 2);
        } elseif (str_starts_with($mobileCandidate, '8')) {
            $mobileCandidate = '0'.$mobileCandidate;
        }

        if (preg_match('/^08[1-9][0-9]{7,12}$/', $mobileCandidate) === 1) {
            $national = substr($mobileCandidate, 1);
            $part1 = substr($national, 0, 3);
            $part2 = substr($national, 3, 4);
            $part3 = substr($national, 7);

            return $part3 !== ''
                ? "+62 {$part1}-{$part2}-{$part3}"
                : "+62 {$part1}-{$part2}";
        }

        if (str_starts_with($digits, '0') && strlen($digits) >= 6) {
            $areaCode = str_starts_with($digits, '021')
                ? substr($digits, 0, 3)
                : (strlen($digits) >= 10 ? substr($digits, 0, 4) : substr($digits, 0, 3));

            $number = substr($digits, strlen($areaCode));

            if ($number === '') {
                return null;
            }

            return "({$areaCode}) {$number}";
        }

        return $digits;
    }

    public static function formatPicPhone(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', (string) $value) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0'.$digits;
        }

        if (preg_match('/^08[1-9][0-9]{7,12}$/', $digits) !== 1) {
            return null;
        }

        $national = substr($digits, 1);
        $part1 = substr($national, 0, 3);
        $part2 = substr($national, 3, 4);
        $part3 = substr($national, 7);

        return $part3 !== ''
            ? "+62 {$part1}-{$part2}-{$part3}"
            : "+62 {$part1}-{$part2}";
    }

    protected static function isValidPicPhone(?string $value): bool
    {
        if (blank($value)) {
            return true;
        }

        $digits = preg_replace('/[^0-9]/', '', (string) $value) ?? '';

        if ($digits === '') {
            return false;
        }

        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0'.$digits;
        }

        return preg_match('/^08[1-9][0-9]{6,11}$/', $digits) === 1;
    }

    protected static function normalizeStoragePath(mixed $value): ?string
    {
        if (! is_string($value) || blank($value)) {
            return null;
        }

        $path = ltrim(trim($value), '/');

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return null;
        }

        if (Str::startsWith($path, 'storage/')) {
            return Str::after($path, 'storage/');
        }

        return $path;
    }

    protected static function isPdfStoragePath(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        return Str::endsWith(Str::lower(Str::before((string) $path, '?')), '.pdf');
    }

    /**
     * @param  array<string, string>  $fallback
     * @return array<string, string>
     */
    protected static function enumOptionsFromDatabase(string $column, array $fallback): array
    {
        if (array_key_exists($column, static::$enumOptionsCache)) {
            return static::$enumOptionsCache[$column];
        }

        try {
            if (DB::getDriverName() !== 'pgsql') {
                return static::$enumOptionsCache[$column] = $fallback;
            }

            $table = (new static())->getTable();

            $rows = DB::select(
                <<<'SQL'
SELECT pg_get_constraintdef(c.oid) AS definition
FROM pg_constraint c
INNER JOIN pg_class t ON t.oid = c.conrelid
INNER JOIN pg_namespace n ON n.oid = t.relnamespace
WHERE c.contype = 'c'
  AND t.relname = ?
  AND n.nspname = ANY (current_schemas(false))
SQL,
                [$table],
            );

            foreach ($rows as $row) {
                $definition = (string) ($row->definition ?? '');

                if (! Str::contains(strtolower($definition), strtolower($column))) {
                    continue;
                }

                preg_match_all("/'([^']+)'/", $definition, $valueMatches);
                $values = array_values(array_unique($valueMatches[1] ?? []));

                if ($values === []) {
                    continue;
                }

                return static::$enumOptionsCache[$column] = collect($values)
                    ->mapWithKeys(fn (string $value): array => [
                        $value => $fallback[$value] ?? static::inferEnumLabel($value),
                    ])
                    ->all();
            }
        } catch (\Throwable) {
            return static::$enumOptionsCache[$column] = $fallback;
        }

        return static::$enumOptionsCache[$column] = $fallback;
    }

    protected static function inferEnumLabel(string $value): string
    {
        if (Str::contains($value, [' ', '-', '(', ')'])) {
            return $value;
        }

        return static::humanizeStatusValue($value);
    }

    protected static function humanizeStatusValue(string $value): string
    {
        $label = Str::of($value)
            ->replace('_', ' ')
            ->headline()
            ->value();

        return strtr($label, [
            'Pph' => 'PPh',
            'Ppn' => 'PPN',
            'Ppnbm' => 'PPNBM',
            'Skb' => 'SKB',
            'Umkm' => 'UMKM',
            'Dtp' => 'DTP',
            'Api' => 'API',
            'Ikm' => 'IKM',
            'Kek' => 'KEK',
            'Plb' => 'PLB',
            'Mita' => 'MITA',
            'Aeo' => 'AEO',
            'Bumn' => 'BUMN',
            'Bumd' => 'BUMD',
            'Pns' => 'PNS',
            'Tni' => 'TNI',
            'Polri' => 'POLRI',
            'Kks' => 'KKS',
            'Wpln' => 'WPLN',
            'But' => 'BUT',
            'P3B' => 'P3B',
            'Npwp' => 'NPWP',
            'Nib' => 'NIB',
            'Siup' => 'SIUP',
            'Pkp' => 'PKP',
            'Pstn' => 'PSTN',
        ]);
    }

    /**
     * @param  array<string, string>  $options
     * @return array<string, string>
     */
    protected static function uppercaseOptionLabels(array $options): array
    {
        return collect($options)
            ->map(fn (string $label): string => Str::upper($label))
            ->all();
    }

    // -------------------------------------------------------------------------
    // Activity Log
    // -------------------------------------------------------------------------

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('vendor')
            ->logOnly([
                'vendor_name',
                'vendor_status',
                'entity_type',
                'registration_source',
                'email',
                'phone',
                'bank_name',
                'bank_account_number',
                'bank_account_holder',
                // npwp_number and ktp_number deliberately excluded:
                // KTP (NIK) is sensitive PII protected under UU PDP No. 27/2022.
                // Logging these in plaintext violates data minimization principles.
                // Document number changes are tracked at the model level, not audit log.
                'siup_number',
                'nib_number',
                'company_status',
                'income_tax_status',
                'transporter_manager',
                'fleet_ownership',
                'total_fleet_own',
                'total_fleet_subcontractor',
            ])
            ->logOnlyDirty()
            ->dontLogIfAttributesChangedOnly(['updated_at'])
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(static fn (string $eventName): string => "vendor.{$eventName}");
    }

    public function tapActivity(Activity $activity, string $eventName): void
    {
        $request = request();
        $actor   = auth()->user();
        $device  = $request !== null
            ? AppServiceProvider::buildDeviceMetadata($request)
            : [];

        // Prefix with "vendor." to match the convention used by all manual activity()
        // calls in this system (vendor.registered, vendor.status_changed, etc.).
        // Without this, auto-logged events store as "created" / "updated" / "deleted"
        // while manual events store as "vendor.*" — breaking audit log consistency.
        $activity->event      = "vendor.{$eventName}";
        $activity->properties = $activity->properties->merge([
            'summary'    => "Vendor {$eventName}",
            'session_id' => session()->getId(),
            'subject'    => [
                'vendor_id'   => $this->getKey(),
                'vendor_code' => $this->code,
                'vendor_name' => $this->vendor_name,
                'status'      => $this->vendor_status,
                'entity_type' => $this->entity_type,
            ],
            'actor'      => [
                'actor_id'   => $actor?->getAuthIdentifier(),
                'actor_name' => $actor?->name ?? null,
            ],
            'request'    => [
                'route_name' => $request?->route()?->getName(),
                'method'     => $request?->method(),
                'url'        => $request?->fullUrl(),
            ],
            'device'     => $device,
        ]);
    }
}
