<?php

use function Pest\Laravel\getJson;

it('health endpoint returns monitoring payload', function (): void {
    getJson('/health')
        ->assertOk()
        ->assertJsonStructure([
            'name',
            'environment',
            'status',
            'services' => ['database', 'redis'],
            'timestamp',
        ]);
});

it('health endpoint hides internal details in production when disabled', function (): void {
    $originalEnv = app()->environment();

    app()->instance('env', 'production');
    config()->set('services.sgi.health_expose_details', false);

    try {
        getJson('/health')
            ->assertOk()
            ->assertJsonStructure([
                'status',
                'timestamp',
            ])
            ->assertJsonMissingPath('name')
            ->assertJsonMissingPath('environment')
            ->assertJsonMissingPath('services');
    } finally {
        app()->instance('env', $originalEnv);
    }
});
