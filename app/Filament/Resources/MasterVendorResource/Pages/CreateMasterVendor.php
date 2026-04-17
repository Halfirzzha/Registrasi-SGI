<?php

namespace App\Filament\Resources\MasterVendorResource\Pages;

use App\Filament\Resources\MasterVendorResource;
use App\Models\MasterVendor;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMasterVendor extends CreateRecord
{
    protected static string $resource = MasterVendorResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $suffix = MasterVendor::normalizeVendorCodeSuffix((string) ($data['code'] ?? ''));

        $data['code'] = MasterVendor::composeVendorCodeFromSuffix($suffix);
        $data['registration_source'] = $data['registration_source'] ?? 'admin';
        $data['entity_type'] = $data['entity_type'] ?? 'badan_hukum';
        $data['vendor_status'] = $data['vendor_status'] ?? 'pending';

        if (($data['registration_source'] ?? 'admin') === 'admin' && blank($data['transporter_manager'] ?? null)) {
            $data['transporter_manager'] = Auth::user()?->name;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Vendor berhasil ditambahkan';
    }
}
