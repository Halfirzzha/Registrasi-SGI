<?php

namespace App\Filament\Pages\Auth\PasswordReset;

use App\Models\User;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Auth\ResetPassword as ResetPasswordNotification;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    private const REQUEST_RATE_LIMIT = 2;

    public function request(): void
    {
        try {
            $this->rateLimit(self::REQUEST_RATE_LIMIT);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return;
        }

        $data = $this->form->getState();
        $identifier = trim((string) ($data['identifier'] ?? ''));

        $resolution = $this->resolveUserFromIdentifier($identifier);
        $user = $resolution['user'];
        $identifierType = $resolution['type'];
        $ambiguous = (bool) $resolution['ambiguous'];

        if ($user instanceof User) {
            $this->sendResetLinkToUser($user, $identifierType);
        }

        if ($ambiguous) {
            Log::warning('Forgot password identifier requires disambiguation.', [
                'identifier' => mb_strtolower($identifier),
                'identifier_type' => $identifierType,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'panel' => Filament::getCurrentPanel()?->getId(),
            ]);
        }

        $this->buildSentNotification($identifierType, $ambiguous, $user instanceof User ? $user : null)?->send();
        $this->form->fill();
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('identifier')
            ->label('Username / Email / Nomor HP')
            ->placeholder('Masukkan username, email, atau nomor HP terdaftar')
            ->prefixIcon('heroicon-m-user')
            ->suffixIcon(fn (): string => $this->resolveIdentifierIcon(data_get($this->data, 'identifier')))
            ->required()
            ->autocomplete('username')
            ->autofocus()
            ->helperText('Reset dikirim via email. Jika akun Anda terdaftar dan project mendukung, opsi SMS/OTP dapat ditawarkan untuk nomor HP terverifikasi.');
    }

    protected function resolveIdentifierIcon(mixed $identifier): string
    {
        return match ($this->detectIdentifierType((string) $identifier)) {
            'email' => 'heroicon-m-envelope',
            'phone' => 'heroicon-m-device-phone-mobile',
            default => 'heroicon-m-user',
        };
    }

    /**
     * @return array{user: ?User, type: 'email'|'username'|'phone', ambiguous: bool}
     */
    protected function resolveUserFromIdentifier(string $identifier): array
    {
        $identifierType = $this->detectIdentifierType($identifier);

        if ($identifierType === 'email') {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [Str::lower($identifier)])
                ->first();

            return [
                'user' => $user,
                'type' => 'email',
                'ambiguous' => false,
            ];
        }

        if ($identifierType === 'username') {
            $user = User::query()
                ->whereRaw('LOWER(username) = ?', [Str::lower($identifier)])
                ->first();

            return [
                'user' => $user,
                'type' => 'username',
                'ambiguous' => false,
            ];
        }

        $normalizedPhone = $this->normalizePhoneIdentifier($identifier);
        $phoneCandidates = $this->buildPhoneCandidates($identifier, $normalizedPhone);

        $matches = User::query()
            ->whereNotNull('phone_number')
            ->whereIn('phone_number', $phoneCandidates)
            ->get();

        if ($matches->isEmpty()) {
            return [
                'user' => null,
                'type' => 'phone',
                'ambiguous' => false,
            ];
        }

        if ($matches->count() === 1) {
            return [
                'user' => $matches->first(),
                'type' => 'phone',
                'ambiguous' => false,
            ];
        }

        [$bestMatch, $ambiguous] = $this->selectBestPhoneMatch($matches, $normalizedPhone);

        return [
            'user' => $bestMatch,
            'type' => 'phone',
            'ambiguous' => $ambiguous,
        ];
    }

    /**
     * @return 'email'|'username'|'phone'
     */
    protected function detectIdentifierType(string $identifier): string
    {
        $value = trim($identifier);

        if ($value === '') {
            return 'username';
        }

        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return 'email';
        }

        if (preg_match('/^\+?[0-9][0-9\s\-]{7,20}$/', $value) === 1) {
            return 'phone';
        }

        return 'username';
    }

    protected function normalizePhoneIdentifier(string $identifier): string
    {
        $digits = preg_replace('/[^0-9]/', '', $identifier) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '+62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '62')) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '8')) {
            return '+62'.$digits;
        }

        return '+'.$digits;
    }

    /**
     * @return list<string>
     */
    protected function buildPhoneCandidates(string $rawPhone, string $normalizedPhone): array
    {
        $digits = preg_replace('/[^0-9]/', '', $rawPhone) ?? '';

        $candidates = [
            trim($rawPhone),
            $normalizedPhone,
            ($digits !== '' ? '+'.$digits : ''),
        ];

        if (str_starts_with($digits, '62')) {
            $candidates[] = '0'.substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $candidates[] = '+62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            $candidates[] = '+62'.$digits;
            $candidates[] = '0'.$digits;
        }

        return array_values(array_unique(array_filter($candidates, static fn (string $value): bool => $value !== '')));
    }

    /**
     * @param  Collection<int, User>  $matches
     * @return array{0: ?User, 1: bool}
     */
    protected function selectBestPhoneMatch(Collection $matches, string $normalizedPhone): array
    {
        $ranked = $matches
            ->map(function (User $user) use ($normalizedPhone): array {
                return [
                    'user' => $user,
                    'score' => $this->calculatePhoneMatchScore($user, $normalizedPhone),
                ];
            })
            ->sortByDesc('score')
            ->values();

        $top = $ranked->first();

        if (! is_array($top)) {
            return [null, false];
        }

        $topScore = (int) ($top['score'] ?? 0);
        $topCount = $ranked->where('score', $topScore)->count();

        if ($topCount > 1) {
            return [null, true];
        }

        $user = $top['user'] ?? null;

        return [$user instanceof User ? $user : null, false];
    }

    protected function calculatePhoneMatchScore(User $user, string $normalizedPhone): int
    {
        $score = 0;

        if ((string) $user->phone_number === $normalizedPhone) {
            $score += 100;
        }

        if (filled($user->email_verified_at)) {
            $score += 20;
        }

        if ((string) $user->status === 'active') {
            $score += 10;
        }

        return $score;
    }

    protected function sendResetLinkToUser(User $user, string $identifierType): void
    {
        $status = Password::broker(Filament::getAuthPasswordBroker())->sendResetLink(
            ['email' => $user->getEmailForPasswordReset()],
            function (CanResetPassword $targetUser, string $token): void {
                if (
                    ($targetUser instanceof FilamentUser) &&
                    (! $targetUser->canAccessPanel(Filament::getCurrentPanel()))
                ) {
                    return;
                }

                $notification = app(ResetPasswordNotification::class, ['token' => $token]);
                $notification->url = Filament::getResetPasswordUrl($token, $targetUser);

                if (method_exists($targetUser, 'notify')) {
                    call_user_func([$targetUser, 'notify'], $notification);
                }

                if (class_exists(PasswordResetLinkSent::class)) {
                    event(new PasswordResetLinkSent($targetUser));
                }
            },
        );

        if ($status !== Password::RESET_LINK_SENT) {
            Log::notice('Forgot password reset link was not sent successfully.', [
                'user_id' => $user->getKey(),
                'identifier_type' => $identifierType,
                'status' => $status,
                'ip' => request()->ip(),
            ]);
        }
    }

    protected function buildSentNotification(string $identifierType, bool $ambiguous, ?User $matchedUser): ?Notification
    {
        $body = 'Jika akun Anda terdaftar, kami telah mengirimkan instruksi reset password ke email akun Anda.';

        if ($identifierType === 'phone' && ! $this->isSmsOtpSupported()) {
            $body .= ' Reset via SMS/OTP belum aktif di sistem ini.';
        }

        if ($identifierType === 'phone' && $matchedUser instanceof User && $this->canOfferSmsOtp($matchedUser)) {
            $body .= ' Akun Anda juga mendukung opsi reset via SMS/OTP.';
        } elseif ($identifierType === 'phone' && $matchedUser instanceof User && $this->isSmsOtpSupported()) {
            $body .= ' Nomor HP akun belum terverifikasi untuk reset via SMS/OTP, sehingga instruksi dikirim via email.';
        }

        if ($ambiguous) {
            $body .= ' Untuk akurasi yang lebih tinggi, gunakan username atau email terdaftar.';
        }

        return Notification::make()
            ->title('Permintaan diproses')
            ->body($body)
            ->success();
    }

    protected function isSmsOtpSupported(): bool
    {
        return (bool) config('services.sms_reset.enabled', false);
    }

    protected function canOfferSmsOtp(User $user): bool
    {
        return $this->isSmsOtpSupported() && $this->isPhoneVerified($user);
    }

    protected function isPhoneVerified(User $user): bool
    {
        $verifiedAt = data_get($user, 'phone_verified_at');
        $verifiedFlag = (bool) data_get($user, 'phone_verified', false);

        return filled($verifiedAt) || $verifiedFlag;
    }
}
