<?php

namespace App\Http\Requests;

use App\Models\MasterVendor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Centralized request validation and sanitization for public vendor registration.
 */
class VendorRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entity_type' => ['required', 'in:badan_hukum,perorangan'],
            'vendor_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^(?:\+62\s8\d{2}(?:-\d{3,4}){1,3}|\(0\d{2,4}\)\s\d{5,12})$/'],
            'email' => ['required', 'email', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_account_number' => ['nullable', 'string', 'max:64', 'regex:/^[0-9]{6,64}$/'],
            'bank_account_holder' => ['nullable', 'string', 'max:160'],
            'garage_address' => ['nullable', 'string', 'max:5000'],
            'address' => ['nullable', 'string', 'max:5000'],
            'vendor_note' => ['nullable', 'string', 'max:5000'],
            'npwp_number' => ['required', 'string', 'regex:/^[0-9]{15,16}$/'],
            'npwp_file_path' => ['required', 'string', 'max:255'],
            'ktp_number' => ['nullable', 'required_if:entity_type,perorangan', 'string', 'regex:/^[0-9]{16}$/'],
            'ktp_file_path' => ['nullable', 'required_if:entity_type,perorangan', 'string', 'max:255'],
            'siup_number' => ['nullable', 'string', 'max:64'],
            'siup_file_path' => ['nullable', 'string', 'max:255'],
            'nib_number' => ['nullable', 'string', 'max:64'],
            'nib_file_path' => ['nullable', 'string', 'max:255'],
            'akta_perusahaan_file_path' => ['nullable', 'string', 'max:255'],
            'skt_djp_file_path' => ['nullable', 'string', 'max:255'],
            'surat_pernyataan_non_pkp_file_path' => ['nullable', 'string', 'max:255'],
            'surat_pernyataan_domisili_file_path' => ['nullable', 'string', 'max:255'],
            'surat_pernyataan_bank_account_file_path' => ['nullable', 'string', 'max:255'],
            'legal_document_files' => ['nullable', 'array'],
            'legal_document_files.*' => ['string', 'max:255'],
            'additional_documents' => ['nullable', 'array'],
            'additional_documents.*' => ['string', 'max:255'],
            'company_status' => ['required', \Illuminate\Validation\Rule::in(array_keys(MasterVendor::companyStatusOptions()))],
            'company_status_other' => ['nullable', 'required_if:company_status,lainnya', 'string', 'max:160'],
            'income_tax_status' => ['required', \Illuminate\Validation\Rule::in(array_keys(MasterVendor::incomeTaxStatusOptions()))],
            'income_tax_status_other' => ['nullable', 'required_if:income_tax_status,lainnya', 'string', 'max:160'],
            'skb_file_path' => ['nullable', 'required_if:income_tax_status,skb_23_2_jasa', 'string', 'max:255'],
            'skb_expired_at' => ['nullable', 'required_if:income_tax_status,skb_23_2_jasa', 'date'],
            'service_types' => ['required', 'array', 'min:1'],
            'service_types.*' => ['string', 'max:120'],
            'support_customers' => ['nullable', 'array'],
            'support_customers.*' => ['string', 'max:120'],
            'fleet_ownership' => ['required', 'in:campuran,100_sendiri,100_subcontractor'],
            'total_fleet_own' => ['required', 'integer', 'min:0'],
            'total_fleet_subcontractor' => ['required', 'integer', 'min:0'],
            'fleet_details' => ['required', 'array', 'min:1'],
            'fleet_details.*.vehicle_type' => ['nullable', 'required_with:fleet_details.*.total_unit', 'string', 'max:120'],
            'fleet_details.*.tonase' => ['nullable', 'string', 'max:64'],
            'fleet_details.*.total_unit' => ['nullable', 'required_with:fleet_details.*.vehicle_type', 'integer', 'min:0'],
            'work_areas' => ['nullable', 'array'],
            'work_areas.*' => ['string', 'max:120'],
            'monitoring_methods' => ['nullable', 'array'],
            'monitoring_methods.*' => ['string', 'max:120'],
            'pic_details' => ['required', 'array'],
            'pic_details.owner_executive' => ['required', 'array', 'min:1'],
            'pic_details.vendor_management' => ['required', 'array', 'min:1'],
            'pic_details.operational' => ['required', 'array', 'min:1'],
            'pic_details.proof_of_delivery' => ['required', 'array', 'min:1'],
            'pic_details.finance' => ['required', 'array', 'min:1'],
            'pic_details.*.*.name' => ['required', 'string', 'max:160'],
            'pic_details.*.*.role' => ['nullable', 'string', 'max:160'],
            'pic_details.*.*.phone' => ['required', 'string', 'max:32', 'regex:/^\+62\s8\d{2}(?:-\d{3,4}){1,3}$/'],
            'pic_details.*.*.email' => ['required', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Company Phone harus berformat profesional: (021) 8842344 atau +62 812-1235-0164.',
            'pic_details.required' => 'Data PIC wajib diisi untuk setiap divisi.',
            'pic_details.owner_executive.required' => 'PIC Pemilik/Atasan wajib diisi minimal 1 kontak.',
            'pic_details.vendor_management.required' => 'PIC Vendor Management wajib diisi minimal 1 kontak.',
            'pic_details.operational.required' => 'PIC Operational wajib diisi minimal 1 kontak.',
            'pic_details.proof_of_delivery.required' => 'PIC POD wajib diisi minimal 1 kontak.',
            'pic_details.finance.required' => 'PIC Finance wajib diisi minimal 1 kontak.',
            'pic_details.*.*.name.required' => 'Nama PIC wajib diisi.',
            'pic_details.*.*.phone.required' => 'Nomor HP PIC wajib diisi.',
            'pic_details.*.*.phone.regex' => 'Nomor HP PIC wajib berformat +62 812-1235-0164.',
            'pic_details.*.*.email.required' => 'Email PIC wajib diisi.',
            'npwp_number.regex' => 'NPWP harus terdiri dari 15 atau 16 digit angka.',
            'ktp_number.regex' => 'KTP harus terdiri dari 16 digit angka.',
            'bank_account_number.regex' => 'Nomor rekening harus berupa angka dan antara 6 sampai 64 karakter.',
            'company_status_other.required' => 'Kolom ini wajib diisi ketika status perusahaan = Lainnya.',
            'income_tax_status_other.required' => 'Kolom ini wajib diisi ketika status pajak = Lainnya.',
            'skb_file_path.required' => 'File SKB wajib diisi untuk status pajak SKB.',
            'skb_expired_at.required' => 'Tanggal kadaluarsa SKB wajib diisi untuk status pajak SKB.',
        ];
    }

    public static function sanitize(array $data): array
    {
        return [
            'entity_type' => self::sanitizeText($data['entity_type'] ?? 'badan_hukum'),
            'vendor_name' => self::sanitizeText($data['vendor_name'] ?? ''),
            'phone' => MasterVendor::formatCompanyPhone($data['phone'] ?? ''),
            'email' => self::sanitizeText($data['email'] ?? ''),
            'bank_name' => self::sanitizeText($data['bank_name'] ?? null),
            'bank_account_number' => self::sanitizeDigits($data['bank_account_number'] ?? null),
            'bank_account_holder' => MasterVendor::formatPersonName($data['bank_account_holder'] ?? null),
            'garage_address' => self::sanitizeText($data['garage_address'] ?? null),
            'address' => self::sanitizeText($data['address'] ?? null),
            'vendor_note' => self::sanitizeText($data['vendor_note'] ?? null),
            'npwp_number' => self::sanitizeDigits($data['npwp_number'] ?? ''),
            'npwp_file_path' => self::sanitizeText($data['npwp_file_path'] ?? ''),
            'ktp_number' => self::sanitizeDigits($data['ktp_number'] ?? null),
            'ktp_file_path' => self::sanitizeText($data['ktp_file_path'] ?? null),
            'siup_number' => self::sanitizeText($data['siup_number'] ?? null),
            'siup_file_path' => self::sanitizeText($data['siup_file_path'] ?? null),
            'nib_number' => self::sanitizeText($data['nib_number'] ?? null),
            'nib_file_path' => self::sanitizeText($data['nib_file_path'] ?? null),
            'akta_perusahaan_file_path' => self::sanitizeText($data['akta_perusahaan_file_path'] ?? null),
            'skt_djp_file_path' => self::sanitizeText($data['skt_djp_file_path'] ?? null),
            'surat_pernyataan_non_pkp_file_path' => self::sanitizeText($data['surat_pernyataan_non_pkp_file_path'] ?? null),
            'surat_pernyataan_domisili_file_path' => self::sanitizeText($data['surat_pernyataan_domisili_file_path'] ?? null),
            'surat_pernyataan_bank_account_file_path' => self::sanitizeText($data['surat_pernyataan_bank_account_file_path'] ?? null),
            'legal_document_files' => self::normalizeStringArray($data['legal_document_files'] ?? []),
            'additional_documents' => self::normalizeStringArray($data['additional_documents'] ?? []),
            'company_status' => self::sanitizeText($data['company_status'] ?? 'non_pkp'),
            'company_status_other' => self::sanitizeText($data['company_status_other'] ?? null),
            'income_tax_status' => self::sanitizeText($data['income_tax_status'] ?? 'pph_23_2_jasa'),
            'income_tax_status_other' => self::sanitizeText($data['income_tax_status_other'] ?? null),
            'skb_file_path' => self::sanitizeText($data['skb_file_path'] ?? null),
            'skb_expired_at' => self::sanitizeDate($data['skb_expired_at'] ?? null),
            'service_types' => self::normalizeStringArray($data['service_types'] ?? []),
            'support_customers' => self::normalizeStringArray($data['support_customers'] ?? []),
            'fleet_ownership' => self::sanitizeText($data['fleet_ownership'] ?? 'campuran'),
            'total_fleet_own' => isset($data['total_fleet_own']) ? (int) $data['total_fleet_own'] : 0,
            'total_fleet_subcontractor' => isset($data['total_fleet_subcontractor']) ? (int) $data['total_fleet_subcontractor'] : 0,
            'fleet_details' => self::sanitizeFleetDetails($data['fleet_details'] ?? []),
            'work_areas' => self::normalizeStringArray($data['work_areas'] ?? []),
            'monitoring_methods' => self::normalizeStringArray($data['monitoring_methods'] ?? []),
            'pic_details' => self::sanitizePicDetails($data['pic_details'] ?? []),
        ];
    }

    private static function sanitizeText(?string $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }

    private static function sanitizeHtml(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return trim(strip_tags((string) $value, '<p><br><strong><em><u><ol><ul><li><blockquote>'));
    }

    private static function normalizePhone(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return trim(preg_replace('/[^0-9+()\-\s]/', '', (string) $value));
    }

    private static function sanitizeDigits(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', (string) $value);

        return $digits === '' ? null : $digits;
    }

    private static function normalizeStringArray(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(function ($item) {
            if (! is_string($item)) {
                return null;
            }

            $clean = trim($item);

            return $clean === '' ? null : $clean;
        }, $value)));
    }

    private static function sanitizeFleetDetails(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(static function ($entry) {
            if (! is_array($entry)) {
                return null;
            }

            $vehicleType = self::sanitizeText($entry['vehicle_type'] ?? null);
            $tonase = self::sanitizeText($entry['tonase'] ?? null);
            $totalUnit = isset($entry['total_unit']) ? (int) $entry['total_unit'] : null;

            if (blank($vehicleType) && blank($tonase) && blank($totalUnit)) {
                return null;
            }

            return [
                'vehicle_type' => $vehicleType,
                'tonase' => $tonase,
                'total_unit' => $totalUnit,
            ];
        }, $value)));
    }

    private static function sanitizePicDetails(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_filter(array_map(static function ($group) {
            if (! is_array($group)) {
                return null;
            }

            return array_values(array_filter(array_map(static function ($entry) {
                if (! is_array($entry)) {
                    return null;
                }

                $name = MasterVendor::formatPersonName($entry['name'] ?? null);
                $role = self::sanitizeText($entry['role'] ?? null);
                $phone = MasterVendor::formatPicPhone($entry['phone'] ?? null);
                $email = self::sanitizeText($entry['email'] ?? null);

                if (blank($name) && blank($role) && blank($phone) && blank($email)) {
                    return null;
                }

                return [
                    'name' => $name,
                    'role' => $role,
                    'phone' => $phone,
                    'email' => $email,
                ];
            }, $group)));
        }, $value));
    }

    private static function sanitizeDate(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Str::of((string) $value)->trim()->value();
    }
}
