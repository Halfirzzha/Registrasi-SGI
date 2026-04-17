<?php

it('public vendor root route is accessible', function (): void {
    $this->get('/vendor-registration')->assertOk();
});

it('legacy public vendor register route redirects permanently to root', function (): void {
    $this->get('/vendor-registration/register')
        ->assertStatus(301)
        ->assertRedirect('/vendor-registration');
});

it('public vendor success route is accessible', function (): void {
    $this->get('/vendor-registration/success')->assertOk();
});

it('legacy alias routes redirect to public vendor root', function (): void {
    $this->get('/register-vendor')->assertStatus(301)->assertRedirect('/vendor-registration');
    $this->get('/vendor')->assertStatus(301)->assertRedirect('/vendor-registration');
    $this->get('/public/vendor-registration')->assertStatus(301)->assertRedirect('/vendor-registration');
});
