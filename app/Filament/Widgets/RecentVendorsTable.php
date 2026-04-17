<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\MasterVendorResource;
use App\Models\MasterVendor;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentVendorsTable extends BaseWidget
{
    protected static ?string $heading = 'Daftar Vendor Terbaru';

    protected static ?int $sort = 3;

    protected static ?string $pollingInterval = '30s';

    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                MasterVendor::query()
                    ->orderByRaw("CASE vendor_status WHEN 'pending' THEN 0 WHEN 'hold' THEN 1 ELSE 2 END")
                    ->latest('created_at')
            )
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('vendor_name')
                    ->label('Nama Vendor')
                    ->searchable()
                    ->limit(30)
                    ->weight(FontWeight::SemiBold),

                Tables\Columns\TextColumn::make('vendor_status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn (?string $state): string => MasterVendor::vendorStatusLabel($state))
                    ->color(static fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'pending' => 'warning',
                        'inactive' => 'gray',
                        'hold' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('registration_source')
                    ->label('Sumber')
                    ->formatStateUsing(static fn (?string $state): string => match ($state) {
                        'admin' => 'Internal Admin',
                        'public_form' => 'Public Form',
                        default => ucfirst((string) $state),
                    })
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('transporter_manager')
                    ->label('PIC')
                    ->placeholder('-')
                    ->limit(24),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y H:i')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('vendor_status')
                    ->label('Status')
                    ->options(MasterVendor::vendorStatusOptions()),
                SelectFilter::make('registration_source')
                    ->label('Sumber Registrasi')
                    ->options([
                        'admin' => 'Internal Admin',
                        'public_form' => 'Public Form',
                    ]),
                Filter::make('bulan_ini')
                    ->label('Bulan Ini')
                    ->query(static fn ($query) => $query
                        ->whereYear('created_at', now()->year)
                        ->whereMonth('created_at', now()->month)),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->label('Detail')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(static fn (MasterVendor $record): string => MasterVendorResource::getUrl('edit', ['record' => $record]))
                    ->openUrlInNewTab(),
            ])
            ->emptyStateHeading('Belum ada data vendor')
            ->emptyStateDescription('Data vendor yang baru terdaftar akan muncul di sini.')
            ->striped()
            ->persistFiltersInSession()
            ->paginated([5, 10, 25]);
    }
}
