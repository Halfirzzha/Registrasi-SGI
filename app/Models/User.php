<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Providers\AppServiceProvider;
use Rmsramos\Activitylog\Traits\HasCustomActivityResource;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Throwable;

class User extends Authenticatable implements HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasCustomActivityResource;
    use HasFactory;
    use LogsActivity;
    use Notifiable;

    protected ?string $avatarPathPendingDelete = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'avatar',
        'phone_number',
        'position',
        'department',
        'gender',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    protected function password(): Attribute
    {
        return Attribute::make(
            set: static fn (?string $value): ?string => filled($value)
                ? (Hash::needsRehash($value) ? Hash::make($value) : $value)
                : $value,
        );
    }

    protected function avatar(): Attribute
    {
        return Attribute::make(
            set: static function (mixed $value): ?string {
                if (is_array($value)) {
                    $value = reset($value) ?: null;
                }

                if (! is_string($value) || blank($value)) {
                    return null;
                }

                $normalizedPath = static::normalizePathPrefix($value);

                if ($normalizedPath === '' || ! Str::startsWith($normalizedPath, 'backoffice/avatar/')) {
                    return null;
                }

                return $normalizedPath;
            },
        );
    }

    protected function phoneNumber(): Attribute
    {
        return Attribute::make(
            set: static function (?string $value): ?string {
                if (blank($value)) {
                    return null;
                }

                $digits = preg_replace('/[^0-9]/', '', $value);

                if (str_starts_with($digits, '0')) {
                    return '+62'.substr($digits, 1);
                }

                if (str_starts_with($digits, '62')) {
                    return '+'.$digits;
                }

                return '+'.$digits;
            },
        );
    }

    protected static function booted(): void
    {
        static::saving(function (self $user): void {
            if (blank($user->avatar)) {
                $user->avatar = $user->defaultAvatarPath();
            }

            if ($user->isDirty('gender') && static::isBuiltInAvatarPath((string) $user->avatar)) {
                $user->avatar = $user->defaultAvatarPath();
            }

            if (! $user->exists || ! $user->isDirty('avatar')) {
                $user->avatarPathPendingDelete = null;

                return;
            }

            $originalAvatar = (string) $user->getOriginal('avatar');
            $normalizedOriginalAvatar = static::normalizeAvatarStoragePath($originalAvatar);

            if ($normalizedOriginalAvatar === null) {
                $user->avatarPathPendingDelete = null;

                return;
            }

            $nextAvatar = static::normalizeAvatarStoragePath((string) $user->avatar);

            if ($normalizedOriginalAvatar === $nextAvatar) {
                $user->avatarPathPendingDelete = null;

                return;
            }

            $user->avatarPathPendingDelete = $normalizedOriginalAvatar;
        });

        static::saved(function (self $user): void {
            if (blank($user->avatarPathPendingDelete)) {
                return;
            }

            static::deleteAvatarFileSilently($user->avatarPathPendingDelete);

            $user->avatarPathPendingDelete = null;
        });

        static::deleting(function (self $user): void {
            $avatarPath = static::normalizeAvatarStoragePath((string) $user->avatar);

            if ($avatarPath === null) {
                return;
            }

            static::deleteAvatarFileSilently($avatarPath);
        });

        static::creating(function (self $user): void {
            if (blank($user->username)) {
                $emailPrefix = Str::before((string) $user->email, '@');
                $usernameSource = $emailPrefix !== '' ? $emailPrefix : (string) $user->name;
                $user->username = static::generateUniqueUsername($usernameSource);
            }

            if (blank($user->gender)) {
                $user->gender = 'male';
            }

            if (blank($user->status)) {
                $user->status = 'active';
            }
        });
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->resolveAvatarUrl();
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->resolveAvatarUrl();
    }

    protected function resolveAvatarUrl(): string
    {
        if (! blank($this->avatar)) {
            return $this->publicStorageUrl((string) $this->avatar);
        }

        return $this->publicStorageUrl($this->defaultAvatarPath());
    }

    protected function defaultAvatarPath(): string
    {
        return match ((string) $this->gender) {
            'female' => 'backoffice/avatar/avatar-putri.png',
            default => 'backoffice/avatar/avatar-putra.png',
        };
    }

    protected static function isBuiltInAvatarPath(string $path): bool
    {
        return in_array(static::normalizePathPrefix($path), [
            'backoffice/avatar/avatar-putra.png',
            'backoffice/avatar/avatar-putri.png',
        ], true);
    }

    protected static function normalizeAvatarStoragePath(string $path): ?string
    {
        $normalizedPath = static::normalizePathPrefix($path);

        if ($normalizedPath === '' || static::isBuiltInAvatarPath($normalizedPath)) {
            return null;
        }

        if (! Str::startsWith($normalizedPath, 'backoffice/avatar/users/')) {
            return null;
        }

        return $normalizedPath;
    }

    protected static function normalizePathPrefix(string $path): string
    {
        $normalizedPath = ltrim($path, '/');

        if (Str::startsWith($normalizedPath, ['http://', 'https://'])) {
            return '';
        }

        if (Str::startsWith($normalizedPath, 'storage/')) {
            return Str::after($normalizedPath, 'storage/');
        }

        return $normalizedPath;
    }

    protected static function deleteAvatarFileSilently(string $path): void
    {
        try {
            Storage::disk('public')->delete($path);
        } catch (Throwable) {
            // Ignore storage errors to avoid interrupting primary user updates.
        }
    }

    protected function publicStorageUrl(string $path): string
    {
        $normalizedPath = ltrim($path, '/');

        if (Str::startsWith($normalizedPath, ['http://', 'https://'])) {
            return $normalizedPath;
        }

        if (Str::startsWith($normalizedPath, 'storage/')) {
            return url($normalizedPath);
        }

        return url('storage/'.$normalizedPath);
    }

    protected static function generateUniqueUsername(string $source): string
    {
        $base = Str::of($source)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '.')
            ->trim('.')
            ->substr(0, 24)
            ->value();

        if ($base === '') {
            $base = 'user';
        }

        $candidate = $base;
        $counter = 1;

        while (static::query()->where('username', $candidate)->exists()) {
            $candidate = "{$base}.{$counter}";
            $counter++;
        }

        return $candidate;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user')
            ->logOnly([
                'name',
                'username',
                'email',
                'phone_number',
                'position',
                'department',
                'gender',
                'status',
                'avatar',
            ])
            ->logOnlyDirty()
            ->dontLogIfAttributesChangedOnly(['updated_at'])
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(static fn (string $eventName): string => "user.{$eventName}");
    }

    public function tapActivity(Activity $activity, string $eventName): void
    {
        $request = request();
        $actor   = auth()->user();
        $device  = $request !== null
            ? AppServiceProvider::buildDeviceMetadata($request)
            : [];

        $activity->event      = $eventName;
        $activity->properties = $activity->properties->merge([
            'summary'    => "User {$eventName}",
            'session_id' => session()->getId(),
            'subject'    => [
                'user_id'  => $this->getKey(),
                'username' => $this->username,
                'email'    => $this->email,
                'status'   => $this->status,
            ],
            'actor'      => [
                'actor_id'   => $actor?->getAuthIdentifier(),
                'actor_name' => $actor?->name ?? null,
            ],
            'request'    => [
                'route_name' => $request?->route()?->getName(),
                'method'     => $request?->method(),
                'url'        => $request?->fullUrl(),
            ],
            'device'     => $device,
        ]);
    }
}
