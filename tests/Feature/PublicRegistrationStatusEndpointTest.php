<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

use function Pest\Laravel\getJson;

beforeEach(function (): void {
    expect(Schema::hasColumns('master_vendors', [
        'code',
        'vendor_name',
        'vendor_status',
        'registration_source',
        'npwp_file_path',
        'deleted_at',
    ]))->toBeTrue();
});

it('returns validation error when registration code is missing', function (): void {
    getJson('/registration-status')
        ->assertStatus(422)
        ->assertJsonPath('errors.code.0', 'Kode registrasi wajib diisi.');
});

it('returns validation error for invalid code format', function (): void {
    getJson('/registration-status?code=invalid-format')
        ->assertStatus(422)
        ->assertJsonPath('errors.code.0', 'Format kode tidak valid. Gunakan format: SGI - VND 01 - ABC');
});

it('returns not found when registration code does not exist', function (): void {
    $code = urlencode('SGI - VND 01 - AAA');

    getJson("/registration-status?code={$code}")
        ->assertNotFound()
        ->assertJsonPath('message', 'Kode registrasi tidak ditemukan. Pastikan kode sesuai bukti registrasi Anda.');
});

it('returns registration status payload for public vendor code', function (): void {
    $uniqueSuffix = Str::upper(Str::random(6));
    $insertedCode = "SGI - VND 01 - {$uniqueSuffix}";

    DB::table('master_vendors')->where('code', $insertedCode)->delete();

    DB::table('master_vendors')->insert([
        'code' => $insertedCode,
        'vendor_name' => 'PT Vendor Uji',
        'vendor_status' => 'pending',
        'registration_source' => 'public_form',
        'npwp_file_path' => 'documents/npwp/test.pdf',
        'created_at' => now()->subDay(),
        'updated_at' => now(),
    ]);

    try {
        // Input can be compact; endpoint normalizes to canonical SGI vendor code format.
        $response = getJson('/registration-status?code='.strtolower(str_replace([' ', ' - '], ['', '-'], $insertedCode)))
            ->assertOk()
            ->assertJsonPath('message', 'Status registrasi berhasil dimuat.')
            ->assertJsonPath('data.code', $insertedCode)
            ->assertJsonPath('data.vendor_name', 'PT Vendor Uji')
            ->assertJsonPath('data.status_key', 'pending')
            ->assertJsonPath('data.badge_tone', 'pending')
            ->assertJsonPath('data.progress', 45);

        expect($response->json('data.timeline'))->toBeArray();
        expect($response->json('data.timeline.0.title'))->toBe('Registrasi Diterima');
    } finally {
        DB::table('master_vendors')->where('code', $insertedCode)->delete();
    }
});
