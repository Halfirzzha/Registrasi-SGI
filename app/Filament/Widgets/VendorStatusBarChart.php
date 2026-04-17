<?php

namespace App\Filament\Widgets;

use App\Models\MasterVendor;
use Illuminate\Support\Carbon;
use Filament\Widgets\ChartWidget;

class VendorStatusBarChart extends ChartWidget
{
    protected static ?string $heading = 'Registrasi Vendor per Sumber (6 Bulan Terakhir)';

    protected static ?int $sort = 2;

    protected static ?string $pollingInterval = '60s';

    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getData(): array
    {
        $months = collect(range(5, 0))
            ->map(fn (int $offset): Carbon => now()->startOfMonth()->subMonthsNoOverflow($offset))
            ->push(now()->startOfMonth());

        $startMonth = $months->first();
        $endMonth = $months->last()->copy()->endOfMonth();

        $rows = MasterVendor::query()
            ->select(['created_at', 'registration_source'])
            ->whereBetween('created_at', [$startMonth, $endMonth])
            ->get();

        $grouped = $rows
            ->map(static fn (MasterVendor $vendor): array => [
                'month_key' => $vendor->created_at?->copy()->startOfMonth()->format('Y-m'),
                'registration_source' => (string) $vendor->registration_source,
            ])
            ->filter(static fn (array $row): bool => filled($row['month_key']))
            ->groupBy('month_key');

        $labels = [];
        $internalAdmin = [];
        $publicForm = [];
        $total = [];

        foreach ($months as $month) {
            $monthKey = $month->format('Y-m');
            $monthRows = collect($grouped->get($monthKey, []));

            $adminCount = $monthRows->where('registration_source', 'admin')->count();
            $publicCount = $monthRows->where('registration_source', 'public_form')->count();

            $labels[] = $month->translatedFormat('M y');
            $internalAdmin[] = $adminCount;
            $publicForm[] = $publicCount;
            $total[] = $monthRows->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Internal Admin',
                    'data' => $internalAdmin,
                    'backgroundColor' => 'rgba(245, 158, 11, 0.78)',
                    'borderColor' => 'rgba(217, 119, 6, 1)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Public Form',
                    'data' => $publicForm,
                    'borderColor' => 'rgba(5, 150, 105, 1)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.78)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Total Registrasi',
                    'data' => $total,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                        'stepSize' => 1,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
