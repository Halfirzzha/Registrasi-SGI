<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Rmsramos\Activitylog\Actions\ActivityLogTimelineTableAction;
use Rmsramos\Activitylog\RelationManagers\ActivitylogRelationManager;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Identity & Access';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Profil Pengguna')
                    ->description('Informasi pribadi dan kredensial login.')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        FileUpload::make('avatar')
                            ->label('Foto Profil')
                            ->disk('public')
                            ->directory(static fn (?User $record): string => $record
                                ? 'backoffice/avatar/users/'.$record->getKey()
                                : 'backoffice/avatar/users')
                            ->visibility('public')
                            ->image()
                            ->hdOptimizedWebp(86, 1400, 1400)
                            ->avatar()
                            ->default('backoffice/avatar/avatar-putra.png')
                            ->deletable()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['1:1'])
                            ->openable()
                            ->downloadable()
                            ->maxSize(4096)
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->getUploadedFileNameForStorageUsing(static function (TemporaryUploadedFile $file): string {
                                $extension = strtolower($file->getClientOriginalExtension());

                                return (string) Str::ulid().($extension !== '' ? ".{$extension}" : '');
                            })
                            ->helperText('PNG, JPG, atau WEBP maks. 4 MB. Foto dioptimasi otomatis ke WebP (kualitas 86, maks. 1400×1400). Mengganti atau menghapus foto profil kustom akan menghapus file sebelumnya secara permanen.')
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->prefixIcon('heroicon-m-user')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->columnSpan(2),

                        TextInput::make('username')
                            ->label('Username')
                            ->prefixIcon('heroicon-m-at-symbol')
                            ->required()
                            ->maxLength(255)
                            ->minLength(3)
                            ->rule('regex:/^[a-z0-9]+(?:[._-][a-z0-9]+)*$/')
                            ->unique(ignoreRecord: true)
                            ->helperText('Huruf kecil, angka, titik, underscore, atau tanda hubung.')
                            ->columnSpan(2),

                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->prefixIcon('heroicon-m-envelope')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation): void {
                                if ($operation !== 'create' || filled($get('username'))) {
                                    return;
                                }

                                $generated = Str::of(Str::before((string) $state, '@'))
                                    ->lower()
                                    ->replaceMatches('/[^a-z0-9]+/', '.')
                                    ->trim('.')
                                    ->substr(0, 24)
                                    ->value();

                                if ($generated !== '') {
                                    $set('username', $generated);
                                }
                            })
                            ->columnSpan(2),

                        TextInput::make('phone_number')
                            ->label('Nomor Telepon')
                            ->prefixIcon('heroicon-m-phone')
                            ->tel()
                            ->maxLength(32)
                            ->rule('regex:/^\\+?[0-9]{8,15}$/')
                            ->helperText('Format lokal (081...) atau internasional (+62...) — dinormalisasi otomatis saat disimpan.')
                            ->columnSpan(3),

                        TextInput::make('password')
                            ->label('Kata Sandi')
                            ->prefixIcon('heroicon-m-lock-closed')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->minLength(8)
                            ->maxLength(255)
                            ->helperText('Kosongkan saat mengedit untuk mempertahankan kata sandi saat ini.')
                            ->columnSpan(3),
                    ])
                    ->columns(6),

                Section::make('Informasi Pekerjaan')
                    ->description('Jabatan dan departemen dalam organisasi.')
                    ->icon('heroicon-o-building-office')
                    ->schema([
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->prefixIcon('heroicon-m-briefcase')
                            ->maxLength(64),
                        TextInput::make('department')
                            ->label('Departemen')
                            ->prefixIcon('heroicon-m-building-office-2')
                            ->maxLength(64),
                    ])
                    ->columns(2),

                Section::make('Pengaturan Akun')
                    ->description('Status akun, jenis kelamin, dan verifikasi email.')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->schema([
                        Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->prefixIcon('heroicon-m-user-circle')
                            ->required()
                            ->default('male')
                            ->options([
                                'male'   => 'Laki-laki',
                                'female' => 'Perempuan',
                            ])
                            ->native(false),

                        Select::make('status')
                            ->label('Status Akun')
                            ->prefixIcon('heroicon-m-shield-check')
                            ->required()
                            ->default('active')
                            ->options([
                                'active'   => 'Aktif',
                                'inactive' => 'Tidak Aktif',
                                'blocked'  => 'Diblokir',
                            ])
                            ->native(false),

                        DateTimePicker::make('email_verified_at')
                            ->label('Email Diverifikasi Pada')
                            ->prefixIcon('heroicon-m-check-badge')
                            ->seconds(false)
                            ->native(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')
                    ->label('')
                    ->circular()
                    ->size(40)
                    ->getStateUsing(fn (User $record): string => $record->avatar_url),

                TextColumn::make('name')
                    ->label('Nama')
                    ->icon('heroicon-m-user')
                    ->weight(FontWeight::Medium)
                    ->description(fn (User $record): ?string => collect([$record->position, $record->department])
                        ->filter()
                        ->implode(' · ') ?: null)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('username')
                    ->label('Username')
                    ->icon('heroicon-m-at-symbol')
                    ->color('gray')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Username disalin!'),

                TextColumn::make('email')
                    ->label('Email')
                    ->icon('heroicon-m-envelope')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Alamat email disalin!'),

                TextColumn::make('phone_number')
                    ->label('Telepon')
                    ->icon('heroicon-m-phone')
                    ->formatStateUsing(fn (?string $state): string => self::formatPhone($state) ?? '—')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor telepon disalin!')
                    ->placeholder('—'),

                IconColumn::make('email_verified_at')
                    ->label('Terverifikasi')
                    ->boolean()
                    ->trueIcon('heroicon-o-shield-check')
                    ->falseIcon('heroicon-o-shield-exclamation')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->tooltip(fn (User $record): string => filled($record->email_verified_at)
                        ? 'Diverifikasi pada '.$record->email_verified_at->format('d M Y, H:i')
                        : 'Email belum diverifikasi')
                    ->getStateUsing(fn (User $record): bool => filled($record->email_verified_at)),

                TextColumn::make('gender')
                    ->label('Jenis Kelamin')
                    ->icon(fn (string $state): string => match ($state) {
                        'female' => 'heroicon-m-sparkles',
                        default  => 'heroicon-m-user',
                    })
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'male'   => 'Laki-laki',
                        'female' => 'Perempuan',
                        default  => Str::headline($state),
                    })
                    ->color(fn (string $state): string => $state === 'female' ? 'warning' : 'info')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->icon(fn (string $state): string => match ($state) {
                        'active'   => 'heroicon-m-check-circle',
                        'inactive' => 'heroicon-m-pause-circle',
                        'blocked'  => 'heroicon-m-no-symbol',
                        default    => 'heroicon-m-question-mark-circle',
                    })
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active'   => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        'blocked'  => 'Diblokir',
                        default    => Str::headline($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active'   => 'success',
                        'inactive' => 'gray',
                        'blocked'  => 'danger',
                        default    => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('department')
                    ->label('Departemen')
                    ->icon('heroicon-m-building-office-2')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Bergabung')
                    ->icon('heroicon-m-calendar-days')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->icon('heroicon-m-clock')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active'   => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        'blocked'  => 'Diblokir',
                    ]),
                SelectFilter::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'male'   => 'Laki-laki',
                        'female' => 'Perempuan',
                    ]),
                SelectFilter::make('department')
                    ->label('Departemen')
                    ->options(fn (): array => User::query()
                        ->whereNotNull('department')
                        ->where('department', '!=', '')
                        ->orderBy('department')
                        ->distinct()
                        ->pluck('department', 'department')
                        ->all()),
                TernaryFilter::make('email_verified_at')
                    ->label('Verifikasi Email')
                    ->nullable()
                    ->trueLabel('Sudah diverifikasi')
                    ->falseLabel('Belum diverifikasi')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('email_verified_at'),
                        false: fn (Builder $query) => $query->whereNull('email_verified_at'),
                        blank: fn (Builder $query) => $query,
                    ),
            ])
            ->actions([
                ActivityLogTimelineTableAction::make()
                    ->label('Riwayat')
                    ->icon('heroicon-o-clock')
                    ->color('gray')
                    ->limit(20)
                    ->tooltip('Riwayat aktivitas pengguna ini')
                    ->timelineIcons([
                        'created'       => 'heroicon-m-plus-circle',
                        'updated'       => 'heroicon-m-pencil-square',
                        'deleted'       => 'heroicon-m-trash',
                        'restored'      => 'heroicon-m-arrow-uturn-left',
                        'auth.login'    => 'heroicon-m-arrow-right-on-rectangle',
                        'auth.logout'   => 'heroicon-m-arrow-left-on-rectangle',
                        'auth.failed'   => 'heroicon-m-x-circle',
                        'auth.rejected' => 'heroicon-m-shield-exclamation',
                    ])
                    ->timelineIconColors([
                        'created'       => 'success',
                        'updated'       => 'warning',
                        'deleted'       => 'danger',
                        'restored'      => 'info',
                        'auth.login'    => 'success',
                        'auth.logout'   => 'gray',
                        'auth.failed'   => 'danger',
                        'auth.rejected' => 'danger',
                    ]),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Lihat'),
                    Tables\Actions\EditAction::make()
                        ->label('Edit'),

                    Tables\Actions\Action::make('blockAccount')
                        ->label('Blokir Akun')
                        ->icon('heroicon-o-no-symbol')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Blokir akun ini?')
                        ->modalDescription('Pengguna ini tidak akan dapat masuk ke sistem hingga status akun diubah kembali.')
                        ->modalSubmitActionLabel('Ya, blokir akun')
                        ->disabled(static fn (User $record): bool =>
                            Auth::id() === $record->getKey() ||
                            $record->status === 'blocked')
                        ->tooltip(static fn (User $record): ?string => match (true) {
                            Auth::id() === $record->getKey() => 'Anda tidak dapat memblokir akun sendiri.',
                            $record->status === 'blocked'    => 'Akun ini sudah diblokir.',
                            default                          => null,
                        })
                        ->action(static function (User $record): void {
                            if (Auth::id() === $record->getKey()) {
                                Notification::make()
                                    ->title('Aksi ditolak')
                                    ->body('Anda tidak dapat memblokir akun sendiri.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            if ($record->status === 'blocked') {
                                Notification::make()
                                    ->title('Tidak ada perubahan')
                                    ->body('Akun ini sudah diblokir.')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $record->forceFill(['status' => 'blocked'])->save();

                            Notification::make()
                                ->title('Akun berhasil diblokir.')
                                ->success()
                                ->send();
                        })
                        ->extraAttributes(['class' => 'fi-action-block-account']),

                    Tables\Actions\Action::make('unblockAccount')
                        ->label('Buka Blokir Akun')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Buka blokir akun ini?')
                        ->modalDescription('Pengguna ini akan dapat masuk kembali ke sistem setelah blokir dibuka.')
                        ->modalSubmitActionLabel('Ya, buka blokir')
                        ->disabled(static fn (User $record): bool =>
                            Auth::id() === $record->getKey() ||
                            $record->status !== 'blocked')
                        ->tooltip(static fn (User $record): ?string => match (true) {
                            Auth::id() === $record->getKey() => 'Anda tidak dapat mengubah status akun sendiri.',
                            $record->status !== 'blocked'    => 'Hanya akun yang diblokir yang dapat dibuka blokirnya.',
                            default                          => null,
                        })
                        ->action(static function (User $record): void {
                            if (Auth::id() === $record->getKey()) {
                                Notification::make()
                                    ->title('Aksi ditolak')
                                    ->body('Anda tidak dapat mengubah status akun sendiri.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            if ($record->status !== 'blocked') {
                                Notification::make()
                                    ->title('Tidak ada perubahan')
                                    ->body('Hanya akun yang diblokir yang dapat dibuka blokirnya.')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $record->forceFill(['status' => 'active'])->save();

                            Notification::make()
                                ->title('Blokir akun berhasil dibuka.')
                                ->success()
                                ->send();
                        })
                        ->extraAttributes(['class' => 'fi-action-unblock-account']),

                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus pengguna ini?')
                        ->modalDescription('Data pengguna akan dihapus secara permanen dan tidak dapat dikembalikan.')
                        ->modalSubmitActionLabel('Ya, hapus pengguna')
                        ->visible(fn (User $record): bool => Auth::id() !== $record->getKey()),
                ])
                    ->dropdown(true)
                    ->icon('heroicon-o-ellipsis-vertical')
                    ->tooltip('Tindakan'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus yang Dipilih')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus pengguna yang dipilih?')
                        ->modalDescription('Seluruh pengguna yang dipilih akan dihapus secara permanen dan tidak dapat dikembalikan.')
                        ->modalSubmitActionLabel('Ya, hapus semua'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->searchOnBlur()
            ->emptyStateIcon('heroicon-o-users')
            ->emptyStateHeading('Belum Ada Pengguna Terdaftar')
            ->emptyStateDescription('Tambahkan pengguna pertama untuk mulai mengelola hak akses dan anggota tim dalam sistem.')
            ->emptyStateActions([
                Tables\Actions\Action::make('create')
                    ->label('Tambah Pengguna Baru')
                    ->icon('heroicon-m-user-plus')
                    ->color('primary')
                    ->url(static fn (): string => static::getUrl('create')),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ActivitylogRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'username', 'email', 'department', 'position', 'status'];
    }

    private static function formatPhone(?string $phone): ?string
    {
        if (blank($phone)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($digits, '62') && strlen($digits) >= 11) {
            $local = substr($digits, 2);
            $p1    = substr($local, 0, 3);
            $p2    = substr($local, 3, 4);
            $p3    = substr($local, 7);

            return "+62 {$p1}-{$p2}-{$p3}";
        }

        return $phone;
    }
}
