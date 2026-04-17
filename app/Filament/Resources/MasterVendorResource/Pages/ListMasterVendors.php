<?php

namespace App\Filament\Resources\MasterVendorResource\Pages;

use App\Filament\Resources\MasterVendorResource;
use App\Models\MasterVendor;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMasterVendors extends ListRecords
{
    protected static string $resource = MasterVendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportVendors')
                ->label('Ekspor')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(static function (Actions\Action $action) {
                    if (! MasterVendor::query()->exists()) {
                        Notification::make()
                            ->title('Tidak Ada Data untuk Diekspor')
                            ->body('Belum ada vendor yang terdaftar. Tambahkan data vendor terlebih dahulu.')
                            ->warning()
                            ->duration(6000)
                            ->send();

                        return;
                    }

                    $livewire = $action->getLivewire();

                    if (! method_exists($livewire, 'getTable') || ! $livewire->getTable()->hasAction('exportAll')) {
                        Notification::make()
                            ->title('Aksi Ekspor Tidak Ditemukan')
                            ->body('Konfigurasi tombol ekspor tabel tidak terdeteksi. Silakan refresh halaman atau hubungi administrator.')
                            ->danger()
                            ->duration(7000)
                            ->send();

                        return;
                    }

                    return $livewire->mountTableAction('exportAll');
                }),

            Actions\CreateAction::make()
                ->label('Tambah Vendor')
                ->icon('heroicon-m-plus-circle'),
        ];
    }
}
