<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\Horizon;
use Laravel\Horizon\HorizonApplicationServiceProvider;

class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        // Horizon::routeSmsNotificationsTo('15556667777');
        // Horizon::routeMailNotificationsTo('example@example.com');
        // Horizon::routeSlackNotificationsTo('slack-webhook-url', '#channel');
    }

    /**
     * Register the Horizon gate.
     *
     * This gate determines who can access Horizon in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewHorizon', function ($user = null) {
            if (app()->environment('local')) {
                return true;
            }

            if (! $user) {
                return false;
            }

            $allowedEmails = config('horizon.allowed_emails', []);

            if (! is_array($allowedEmails) || $allowedEmails === []) {
                return false;
            }

            return in_array(
                strtolower((string) optional($user)->email),
                array_map(static fn (string $email): string => strtolower(trim($email)), $allowedEmails),
                true,
            );
        });
    }
}
