<?php

it('public vendor form includes mandatory consent field', function (): void {
    $response = $this->get('/vendor-registration');

    $response
        ->assertOk()
        ->assertSee('public_consent', false)
        ->assertSee('Saya menyetujui syarat penggunaan dan kebijakan privasi PT Strategis Global Industri.', false);
});

it('turnstile widget is not rendered when disabled', function (): void {
    config()->set('services.turnstile.enabled', false);

    $response = $this->get('/vendor-registration');

    $response
        ->assertOk()
        ->assertDontSee('cf-turnstile', false);
});

    it('turnstile widget is rendered when enabled and key is configured', function (): void {
        config()->set('services.turnstile.enabled', true);
        config()->set('services.turnstile.site_key', 'test-site-key');

        $response = $this->get('/vendor-registration');

        $response
        ->assertOk()
        ->assertSee('cf-turnstile', false)
        ->assertSee('test-site-key', false);
    });
