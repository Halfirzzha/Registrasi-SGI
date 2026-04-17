<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected ?string $avatarBeforeSave = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Pengguna')
                ->modalDescription('Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')
                ->modalSubmitActionLabel('Ya, Hapus')
                ->visible(fn (User $record): bool => Filament::auth()->id() !== $record->getKey()),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->avatarBeforeSave = (string) ($this->record->avatar ?? '');

        return $data;
    }

    protected function afterSave(): void
    {
        $avatarAfterSave = (string) ($this->record->fresh()?->avatar ?? '');

        if ($this->avatarBeforeSave === $avatarAfterSave) {
            return;
        }

        if ($this->isBuiltInAvatarPath($avatarAfterSave)) {
            Notification::make()
                ->success()
                ->title('Avatar berhasil dihapus')
                ->body('Avatar kustom telah dihapus dan avatar default kini aktif.')
                ->send();

            return;
        }

        Notification::make()
            ->success()
            ->title('Avatar berhasil diperbarui')
            ->body('Foto profil baru telah diterapkan.')
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Pengguna berhasil diperbarui';
    }

    protected function isBuiltInAvatarPath(string $path): bool
    {
        return in_array($path, [
            'backoffice/avatar/avatar-putra.png',
            'backoffice/avatar/avatar-putri.png',
        ], true);
    }
}
