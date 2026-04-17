<?php

namespace App\Filament\Resources\MasterVendorResource\Pages;

use App\Filament\Resources\MasterVendorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterVendor extends EditRecord
{
    protected static string $resource = MasterVendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Vendor')
                ->modalDescription('Apakah Anda yakin ingin menghapus vendor ini? Data akan dipindahkan ke tempat sampah dan masih dapat dipulihkan.')
                ->modalSubmitActionLabel('Ya, Hapus'),
            Actions\ForceDeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Permanen Vendor')
                ->modalDescription('Apakah Anda yakin ingin menghapus vendor ini secara permanen? Tindakan ini tidak dapat dibatalkan.')
                ->modalSubmitActionLabel('Ya, Hapus Permanen'),
            Actions\RestoreAction::make()
                ->label('Pulihkan'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Vendor berhasil diperbarui';
    }
}
