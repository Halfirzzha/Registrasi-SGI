<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\MasterVendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicRegistrationStatusController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'max:80'],
            ],
            [
                'code.required' => 'Kode registrasi wajib diisi.',
                'code.max' => 'Kode registrasi terlalu panjang.',
            ],
        );

        if (! Schema::hasTable('master_vendors')) {
            return response()->json([
                'message' => 'Layanan cek status belum siap. Silakan coba lagi beberapa saat.',
            ], 503);
        }

        $normalizedCode = $this->normalizeRegistrationCode((string) $validated['code']);

        if ($normalizedCode === null) {
            throw ValidationException::withMessages([
                'code' => 'Format kode tidak valid. Gunakan format: SGI - VND 01 - ABC',
            ]);
        }

        $vendor = $this->resolveVendorSnapshot($normalizedCode);

        if ($vendor === null) {
            return response()->json([
                'message' => 'Kode registrasi tidak ditemukan. Pastikan kode sesuai bukti registrasi Anda.',
            ], 404);
        }

        $statusPayload = $this->buildStatusPayload(
            $vendor['vendor_status'],
            $vendor['created_at'],
            $vendor['updated_at'],
        );

        return response()->json([
            'message' => 'Status registrasi berhasil dimuat.',
            'data' => [
                'code' => $vendor['code'],
                'vendor_name' => $vendor['vendor_name'],
                'status_key' => $vendor['vendor_status'],
                'status_label' => MasterVendor::vendorStatusLabel($vendor['vendor_status']),
                'badge_tone' => $statusPayload['badge_tone'],
                'stage' => $statusPayload['stage'],
                'stage_description' => $statusPayload['stage_description'],
                'progress' => $statusPayload['progress'],
                'submitted_at' => $vendor['created_at'],
                'updated_at' => $vendor['updated_at'],
                'timeline' => $statusPayload['timeline'],
            ],
        ]);
    }

    /**
     * @return array{code: string, vendor_name: string, vendor_status: string, created_at: string|null, updated_at: string|null}|null
     */
    private function resolveVendorSnapshot(string $normalizedCode): ?array
    {
        $cacheSeconds = max(0, (int) config('services.sgi.public_registration_status_cache_seconds', 20));

        if ($cacheSeconds < 1) {
            return $this->queryVendorSnapshot($normalizedCode);
        }

        $cacheKey = 'public_registration_status:'.str_replace(' ', '_', $normalizedCode);

        try {
            /** @var array{found: bool, vendor?: array{code: string, vendor_name: string, vendor_status: string, created_at: string|null, updated_at: string|null}} $cached */
            $cached = Cache::remember($cacheKey, now()->addSeconds($cacheSeconds), function () use ($normalizedCode): array {
                $snapshot = $this->queryVendorSnapshot($normalizedCode);

                if ($snapshot === null) {
                    return ['found' => false];
                }

                return [
                    'found' => true,
                    'vendor' => $snapshot,
                ];
            });
        } catch (\Throwable) {
            return $this->queryVendorSnapshot($normalizedCode);
        }

        if (($cached['found'] ?? false) !== true) {
            return null;
        }

        return $cached['vendor'] ?? null;
    }

    /**
     * @return array{code: string, vendor_name: string, vendor_status: string, created_at: string|null, updated_at: string|null}|null
     */
    private function queryVendorSnapshot(string $normalizedCode): ?array
    {
        $vendor = MasterVendor::query()
            ->select([
                'code',
                'vendor_name',
                'vendor_status',
                'registration_source',
                'created_at',
                'updated_at',
            ])
            ->where('code', $normalizedCode)
            ->where('registration_source', 'public_form')
            ->first();

        if ($vendor === null) {
            return null;
        }

        return [
            'code' => (string) $vendor->code,
            'vendor_name' => (string) $vendor->vendor_name,
            'vendor_status' => (string) $vendor->vendor_status,
            'created_at' => $vendor->created_at?->toIso8601String(),
            'updated_at' => $vendor->updated_at?->toIso8601String(),
        ];
    }

    private function normalizeRegistrationCode(string $rawCode): ?string
    {
        $normalized = Str::of($rawCode)
            ->upper()
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->value();

        if ($normalized === '') {
            return null;
        }

        $matches = [];
        $matched = preg_match('/^SGI\s*-\s*VND\s*(\d+)\s*-\s*([A-Z0-9-]{1,24})$/', $normalized, $matches) === 1;

        if (! $matched) {
            return null;
        }

        $sequence = (int) ($matches[1] ?? 0);
        $suffix = MasterVendor::normalizeVendorCodeSuffix($matches[2] ?? null);

        if ($sequence < 1 || $suffix === '') {
            return null;
        }

        return sprintf('SGI - VND %02d - %s', $sequence, $suffix);
    }

    /**
     * @return array{
     *     badge_tone: string,
     *     stage: string,
     *     stage_description: string,
     *     progress: int,
     *     timeline: array<int, array{title: string, description: string, state: string, at: string|null}>
     * }
     */
    private function buildStatusPayload(string $status, ?string $submittedAt, ?string $updatedAt): array
    {
        $baseTimeline = [
            [
                'title' => 'Registrasi Diterima',
                'description' => 'Pengajuan vendor Anda sudah tercatat di sistem SGI.',
                'state' => 'complete',
                'at' => $submittedAt,
            ],
            [
                'title' => 'Verifikasi Dokumen',
                'description' => 'Tim memeriksa kelengkapan dan validitas dokumen registrasi.',
                'state' => 'pending',
                'at' => null,
            ],
            [
                'title' => 'Review Internal',
                'description' => 'Hasil verifikasi dibahas untuk menentukan keputusan akhir.',
                'state' => 'pending',
                'at' => null,
            ],
            [
                'title' => 'Keputusan Final',
                'description' => 'Status akhir registrasi akan diinformasikan kepada PIC terdaftar.',
                'state' => 'pending',
                'at' => null,
            ],
        ];

        return match ($status) {
            'active' => [
                'badge_tone' => 'approved',
                'stage' => 'Registrasi Disetujui',
                'stage_description' => 'Vendor sudah aktif dan siap diproses pada tahap operasional berikutnya.',
                'progress' => 100,
                'timeline' => [
                    $baseTimeline[0],
                    [...$baseTimeline[1], 'state' => 'complete', 'at' => $updatedAt],
                    [...$baseTimeline[2], 'state' => 'complete', 'at' => $updatedAt],
                    [...$baseTimeline[3], 'state' => 'complete', 'title' => 'Registrasi Disetujui', 'description' => 'Registrasi vendor dinyatakan lolos verifikasi.', 'at' => $updatedAt],
                ],
            ],
            'hold' => [
                'badge_tone' => 'hold',
                'stage' => 'On Hold - Perlu Klarifikasi',
                'stage_description' => 'Saat ini tim membutuhkan klarifikasi atau kelengkapan tambahan dari pihak vendor.',
                'progress' => 70,
                'timeline' => [
                    $baseTimeline[0],
                    [...$baseTimeline[1], 'state' => 'complete', 'at' => $updatedAt],
                    [...$baseTimeline[2], 'state' => 'active', 'title' => 'Klarifikasi Data', 'description' => 'Tim SGI menunggu klarifikasi data/dokumen tambahan.', 'at' => $updatedAt],
                    $baseTimeline[3],
                ],
            ],
            'inactive' => [
                'badge_tone' => 'rejected',
                'stage' => 'Registrasi Belum Disetujui',
                'stage_description' => 'Registrasi saat ini berstatus tidak aktif. Silakan hubungi tim SGI untuk tindak lanjut.',
                'progress' => 100,
                'timeline' => [
                    $baseTimeline[0],
                    [...$baseTimeline[1], 'state' => 'complete', 'at' => $updatedAt],
                    [...$baseTimeline[2], 'state' => 'complete', 'at' => $updatedAt],
                    [...$baseTimeline[3], 'state' => 'complete', 'title' => 'Status Tidak Aktif', 'description' => 'Registrasi belum dapat dilanjutkan pada tahap ini.', 'at' => $updatedAt],
                ],
            ],
            default => [
                'badge_tone' => 'pending',
                'stage' => 'Sedang Verifikasi Dokumen',
                'stage_description' => 'Tim SGI sedang melakukan verifikasi awal terhadap data registrasi Anda.',
                'progress' => 45,
                'timeline' => [
                    $baseTimeline[0],
                    [...$baseTimeline[1], 'state' => 'active', 'at' => $updatedAt],
                    $baseTimeline[2],
                    $baseTimeline[3],
                ],
            ],
        };
    }
}
