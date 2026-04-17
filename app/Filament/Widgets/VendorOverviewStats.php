<?php

namespace App\Filament\Widgets;

use App\Models\MasterVendor;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VendorOverviewStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Ringkasan Vendor';

    protected ?string $description = 'Snapshot cepat untuk monitoring vendor.';

    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $statusCounts = MasterVendor::query()
            ->selectRaw('vendor_status, COUNT(*) as aggregate')
            ->groupBy('vendor_status')
            ->pluck('aggregate', 'vendor_status');

        $total = (int) $statusCounts->sum();
        $active = (int) ($statusCounts['active'] ?? 0);
        $pending = (int) ($statusCounts['pending'] ?? 0);

        $previousMonth = now()->subMonthNoOverflow();

        $newThisMonth = MasterVendor::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $newLastMonth = MasterVendor::query()
            ->whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->count();

        $monthlyTrendText = match (true) {
            $newLastMonth === 0 && $newThisMonth === 0 => 'Tidak ada registrasi baru',
            $newLastMonth === 0 && $newThisMonth > 0 => "Naik +{$newThisMonth} dari bulan lalu",
            default => sprintf(
                '%s %.1f%% vs %s',
                $newThisMonth >= $newLastMonth ? 'Naik' : 'Turun',
                abs((($newThisMonth - $newLastMonth) / max($newLastMonth, 1)) * 100),
                $previousMonth->translatedFormat('F Y')
            ),
        };

        return [
            Stat::make('Total Vendor', number_format($total))
                ->description('Seluruh data vendor terdaftar')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('gray'),

            Stat::make('Vendor Aktif', number_format($active))
                ->description($total > 0
                    ? sprintf('%.1f%% dari total vendor', ($active / $total) * 100)
                    : 'Belum ada vendor')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Perlu Review', number_format($pending))
                ->description('Status pending menunggu verifikasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Baru Bulan Ini', number_format($newThisMonth))
                ->description($monthlyTrendText)
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),
        ];
    }
}
