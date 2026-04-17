<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->ensureSafeTestingDatabase();
    }

    private function ensureSafeTestingDatabase(): void
    {
        if (! app()->runningUnitTests()) {
            return;
        }

        $allowUnsafeDatabase = filter_var(env('ALLOW_UNSAFE_TEST_DATABASE', false), FILTER_VALIDATE_BOOL);

        if ($allowUnsafeDatabase) {
            return;
        }

        $appEnvironment = (string) config('app.env');
        $defaultConnection = (string) config('database.default');
        $sqliteDatabase = (string) config('database.connections.sqlite.database');

        if ($appEnvironment !== 'testing') {
            throw new RuntimeException(sprintf(
                'Unsafe test environment detected. Expected app.env=testing, got "%s". Set APP_ENV=testing or explicitly allow unsafe DB by setting ALLOW_UNSAFE_TEST_DATABASE=true.',
                $appEnvironment,
            ));
        }

        if ($defaultConnection !== 'sqlite' || $sqliteDatabase !== ':memory:') {
            throw new RuntimeException(sprintf(
                'Unsafe test database detected. Expected sqlite :memory:, got connection="%s" database="%s". Refusing to run tests to protect runtime data. Set ALLOW_UNSAFE_TEST_DATABASE=true only if you intentionally run tests against a dedicated isolated DB.',
                $defaultConnection,
                $sqliteDatabase,
            ));
        }
    }
}
