<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\MasterVendor;
use App\Models\User;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ProcessVendorRegisteredSideEffects implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [15, 60, 180];

    public function __construct(public int $vendorId)
    {
    }

    public function handle(): void
    {
        if (! (bool) config('services.sgi.vendor_side_effects_enabled', true)) {
            return;
        }

        $vendor = MasterVendor::query()->find($this->vendorId);

        if (! $vendor instanceof MasterVendor) {
            return;
        }

        $this->writeAuditLog($vendor);
        $this->sendBackofficeDatabaseNotification($vendor);
        $this->sendAdminEmail($vendor);
    }

    private function writeAuditLog(MasterVendor $vendor): void
    {
        try {
            Log::channel('audit')->info('[VendorRegistered] Vendor baru mendaftar via public portal.', [
                'vendor_code' => $vendor->code,
                'vendor_name' => $vendor->vendor_name,
                'entity_type' => $vendor->entity_type,
                'email' => $vendor->email,
                'registered_at' => now()->toIso8601String(),
            ]);
        } catch (\Throwable $exception) {
            Log::channel('security')->error('[VendorRegistered] Audit log failed: '.$exception->getMessage(), [
                'vendor_code' => $vendor->code,
            ]);
        }
    }

    private function sendBackofficeDatabaseNotification(MasterVendor $vendor): void
    {
        try {
            if (! (bool) config('services.sgi.vendor_database_notification_enabled', true)) {
                return;
            }

            $chunkSize = max(50, (int) config('services.sgi.vendor_side_effects_chunk_size', 500));
            $activeOnly = (bool) config('services.sgi.vendor_database_notification_active_only', true);
            $reviewUrl = route('filament.backoffice.resources.master-vendors.edit', $vendor);

            $usersQuery = User::query()
                ->select('id')
                ->orderBy('id');

            if ($activeOnly) {
                $usersQuery->where('status', 'active');
            }

            $usersQuery
                ->chunkById($chunkSize, function ($admins) use ($vendor, $reviewUrl): void {
                    if ($admins->isEmpty()) {
                        return;
                    }

                    $vendorNameUpper = Str::upper($vendor->vendor_name);
                    $codeSuffix = Str::afterLast((string) $vendor->code, ' - ');

                    FilamentNotification::make()
                        ->title('Vendor Baru Mendaftar')
                        ->body("{$vendorNameUpper} ( {$codeSuffix} ) baru saja mendaftar via portal publik.")
                        ->icon('heroicon-o-building-office')
                        ->iconColor('warning')
                        ->actions([
                            \Filament\Notifications\Actions\Action::make('review')
                                ->label('Lihat Detail')
                                ->url($reviewUrl)
                                ->markAsRead(),
                        ])
                        ->sendToDatabase($admins);
                });
        } catch (\Throwable $exception) {
            Log::channel('security')->error('[VendorRegistered] Database notification failed: '.$exception->getMessage(), [
                'vendor_code' => $vendor->code,
            ]);
        }
    }

    private function sendAdminEmail(MasterVendor $vendor): void
    {
        try {
            $notifyEmail = (string) config('services.sgi.vendor_notification_email', '');

            if (blank($notifyEmail) || blank(config('mail.default'))) {
                return;
            }

            Mail::raw(
                "Vendor baru mendaftar:\n\n"
                ."Kode: {$vendor->code}\n"
                ."Nama: {$vendor->vendor_name}\n"
                ."Entitas: {$vendor->entity_type}\n"
                ."Email: {$vendor->email}\n"
                ."Waktu: ".now()->timezone('Asia/Jakarta')->isoFormat('dddd, D MMMM YYYY — HH:mm WIB')."\n\n"
                .'Silakan verifikasi di backoffice SGI.',
                static function (\Illuminate\Mail\Message $message) use ($notifyEmail, $vendor): void {
                    $message->to($notifyEmail)
                        ->subject("[SGI] Vendor Baru: {$vendor->vendor_name} ({$vendor->code})");
                },
            );
        } catch (\Throwable $exception) {
            Log::channel('security')->error('[VendorRegistered] Email notification failed: '.$exception->getMessage(), [
                'vendor_code' => $vendor->code,
            ]);
        }
    }
}