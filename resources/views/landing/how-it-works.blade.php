{{--
    SGI How It Works Section
    ─────────────────────────────────────────────────────────────
    4-step clean process with connecting timeline
--}}
<section id="about"
         class="relative py-24"
         style="background:#0F172A"
         aria-label="How SGI works">

    <div class="sgi-container">

        {{-- ── Section Header ── --}}
        <div class="text-center mb-20">
            <div class="reveal flex justify-center mb-4">
                <span class="badge-amber">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span data-id="Cara Kerja Kami" data-en="How It Works">How It Works</span>
                </span>
            </div>
            <h2 class="reveal stagger-1 section-title mb-4">
                <span data-id="Dari Booking Hingga Pengiriman" data-en="From Booking to Delivery">
                    From Booking to Delivery
                </span>
            </h2>
            <p class="reveal stagger-2 section-subtitle">
                <span data-id="Proses kami yang terstruktur memastikan setiap pengiriman ditangani dengan presisi dan transparansi penuh."
                      data-en="Our structured process ensures every shipment is handled with full precision and transparency.">
                    Our structured process ensures every shipment is handled with full precision and transparency.
                </span>
            </p>
        </div>

        {{-- ── Steps Grid ── --}}
        @php
        $steps = [
            [
                'number'    => '01',
                'title_id'  => 'Daftar & Konsultasi',
                'title_en'  => 'Register & Consult',
                'desc_id'   => 'Daftarkan perusahaan Anda sebagai vendor SGI. Tim kami akan menghubungi Anda dalam 24 jam untuk memahami kebutuhan logistik Anda.',
                'desc_en'   => 'Register your company as an SGI vendor. Our team will contact you within 24 hours to understand your logistics requirements.',
                'icon'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>',
                'color'     => '#F59E0B',
            ],
            [
                'number'    => '02',
                'title_id'  => 'Proposal & Solusi',
                'title_en'  => 'Proposal & Solution',
                'desc_id'   => 'Dapatkan proposal yang disesuaikan dengan kebutuhan spesifik industri Anda, lengkap dengan estimasi biaya dan timeline.',
                'desc_en'   => 'Receive a tailored proposal matching your industry\'s specific needs, complete with cost estimates and timelines.',
                'icon'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>',
                'color'     => '#3B82F6',
            ],
            [
                'number'    => '03',
                'title_id'  => 'Onboarding & Integrasi',
                'title_en'  => 'Onboarding & Integration',
                'desc_id'   => 'Tim teknis kami membantu integrasi sistem Anda dengan platform SGI — API, EDI, atau portal web sesuai kebutuhan.',
                'desc_en'   => 'Our technical team helps integrate your systems with the SGI platform — API, EDI, or web portal as needed.',
                'icon'      => '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
                'color'     => '#10B981',
            ],
            [
                'number'    => '04',
                'title_id'  => 'Operasi & Monitoring',
                'title_en'  => 'Operations & Monitoring',
                'desc_id'   => 'Mulai beroperasi dengan dukungan penuh. Monitor semua pengiriman real-time dan nikmati laporan kinerja bulanan otomatis.',
                'desc_en'   => 'Go live with full support. Monitor all shipments in real-time and enjoy automated monthly performance reports.',
                'icon'      => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
                'color'     => '#8B5CF6',
            ],
        ];
        @endphp

        {{-- Desktop: horizontal flow with connecting lines --}}
        <div class="hidden lg:grid lg:grid-cols-4 gap-0 relative mb-8">
            {{-- Connecting timeline line --}}
            <div class="absolute top-7 left-[12.5%] right-[12.5%] h-px pointer-events-none" aria-hidden="true"
                 style="background:linear-gradient(90deg,rgba(245,158,11,0.4),rgba(139,92,246,0.3))"></div>

            @foreach($steps as $i => $step)
            <div class="reveal stagger-{{ $i + 1 }} flex flex-col items-center text-center px-6">
                {{-- Step number circle --}}
                <div class="step-number relative z-10 mb-6"
                     style="background:linear-gradient(135deg,{{ $step['color'] }},{{ $step['color'] }}CC);box-shadow:0 0 0 8px rgba({{ match($step['color']) { '#F59E0B' => '245,158,11', '#3B82F6' => '59,130,246', '#10B981' => '16,185,129', default => '139,92,246' } }},0.12)"
                     aria-label="Step {{ $step['number'] }}">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $step['icon'] !!}
                    </svg>
                </div>

                {{-- Step label --}}
                <p class="text-xs font-bold mb-2 uppercase tracking-widest" style="color:{{ $step['color'] }}">
                    Step {{ $step['number'] }}
                </p>

                <h3 class="font-bold text-base mb-3"
                    style="color:#F1F5F9;letter-spacing:-0.02em"
                    data-id="{{ $step['title_id'] }}"
                    data-en="{{ $step['title_en'] }}">
                    {{ $step['title_en'] }}
                </h3>

                <p class="text-sm leading-relaxed"
                   style="color:#64748B"
                   data-id="{{ $step['desc_id'] }}"
                   data-en="{{ $step['desc_en'] }}">
                    {{ $step['desc_en'] }}
                </p>
            </div>
            @endforeach
        </div>

        {{-- Mobile: Vertical timeline --}}
        <div class="lg:hidden space-y-0">
            @foreach($steps as $i => $step)
            <div class="reveal flex gap-5 {{ !$loop->last ? 'pb-8' : '' }}">
                {{-- Timeline column --}}
                <div class="flex flex-col items-center flex-shrink-0">
                    {{-- Step circle --}}
                    <div class="flex items-center justify-center w-12 h-12 rounded-full flex-shrink-0"
                         style="background:linear-gradient(135deg,{{ $step['color'] }},{{ $step['color'] }}CC);box-shadow:0 0 0 6px rgba({{ match($step['color']) { '#F59E0B' => '245,158,11', '#3B82F6' => '59,130,246', '#10B981' => '16,185,129', default => '139,92,246' } }},0.12)"
                         aria-label="Step {{ $step['number'] }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            {!! $step['icon'] !!}
                        </svg>
                    </div>
                    {{-- Connecting line --}}
                    @if(!$loop->last)
                    <div class="w-px flex-1 mt-2"
                         style="background:linear-gradient(180deg,{{ $step['color'] }}66,transparent)"
                         aria-hidden="true"></div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="pb-2 pt-2">
                    <p class="text-xs font-bold mb-1 uppercase tracking-widest" style="color:{{ $step['color'] }}">
                        Step {{ $step['number'] }}
                    </p>
                    <h3 class="font-bold text-base mb-2"
                        style="color:#F1F5F9;letter-spacing:-0.02em"
                        data-id="{{ $step['title_id'] }}"
                        data-en="{{ $step['title_en'] }}">
                        {{ $step['title_en'] }}
                    </h3>
                    <p class="text-sm leading-relaxed"
                       style="color:#64748B"
                       data-id="{{ $step['desc_id'] }}"
                       data-en="{{ $step['desc_en'] }}">
                        {{ $step['desc_en'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Call to Action --}}
        <div class="reveal text-center mt-16">
            <div class="inline-flex flex-col sm:flex-row items-center gap-4 p-6 rounded-2xl"
                 style="background:rgba(30,41,59,0.50);border:1px solid rgba(51,65,85,0.50)">
                <div class="text-center sm:text-left">
                    <p class="font-bold" style="color:#F1F5F9"
                       data-id="Siap memulai?" data-en="Ready to get started?">
                        Ready to get started?
                    </p>
                    <p class="text-sm" style="color:#64748B"
                       data-id="Daftar hari ini dan mulai beroperasi dalam 48 jam."
                       data-en="Register today and go live within 48 hours.">
                        Register today and go live within 48 hours.
                    </p>
                </div>
                <a href="/vendor-registration" class="btn-primary flex-shrink-0">
                    <span data-id="Mulai Sekarang" data-en="Get Started">Get Started</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
