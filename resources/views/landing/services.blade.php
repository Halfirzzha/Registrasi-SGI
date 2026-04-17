{{--
    SGI Services Section
    ─────────────────────────────────────────────────────────────
    6 service cards with hover effects and icon animations
--}}
<section id="services" class="relative py-24" aria-label="Our Services">
    <div class="sgi-container">

        {{-- ── Section Header ── --}}
        <div class="text-center mb-16">
            <div class="reveal flex justify-center mb-4">
                <span class="badge-amber">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <rect x="1" y="3" width="15" height="13" rx="2" ry="2"/>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                        <circle cx="5.5" cy="18.5" r="2.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5"/>
                    </svg>
                    <span data-id="Layanan Kami" data-en="Our Services">Our Services</span>
                </span>
            </div>
            <h2 class="reveal stagger-1 section-title mb-4">
                <span data-id="Solusi Logistik Komprehensif" data-en="Comprehensive Logistics Solutions">
                    Solusi Logistik Komprehensif
                </span>
            </h2>
            <p class="reveal stagger-2 section-subtitle">
                <span data-id="Dari transportasi darat hingga manajemen rantai pasok, kami menghadirkan solusi end-to-end yang terintegrasi."
                      data-en="From land transport to supply chain management, we deliver fully integrated end-to-end solutions.">
                    From land transport to supply chain management, we deliver fully integrated end-to-end solutions.
                </span>
            </p>
        </div>

        {{-- ── Services Grid ── --}}
        @php
        $services = [
            [
                'title_id'  => 'Transportasi Darat',
                'title_en'  => 'Land Transport',
                'desc_id'   => 'Armada kendaraan modern dengan sistem GPS real-time untuk layanan pengiriman darat ke seluruh penjuru Indonesia.',
                'desc_en'   => 'Modern fleet with real-time GPS for reliable land freight delivery across Indonesia.',
                'icon'      => '<rect x="1" y="3" width="15" height="13" rx="2"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
                'features'  => ['Fleet GPS real-time', 'Full truckload (FTL)', 'Less-than-truckload (LTL)'],
                'color'     => '#F59E0B',
                'bg'        => 'rgba(245,158,11,0.10)',
                'border'    => 'rgba(245,158,11,0.15)',
            ],
            [
                'title_id'  => 'Freight Laut',
                'title_en'  => 'Sea Freight',
                'desc_id'   => 'FCL & LCL untuk rute domestik dan internasional. Mitra dengan pelabuhan utama di Indonesia dan Asia.',
                'desc_en'   => 'FCL & LCL solutions for domestic and international sea freight. Partnered with major ports across Asia.',
                'icon'      => '<path d="M3 17l4-4h10l4 4"/><path d="M3 21h18"/><path d="M12 3v10"/><path d="M8 7l4-4 4 4"/><path d="M19 17l2 4H3l2-4"/>',
                'features'  => ['FCL & LCL', 'Customs clearance', 'Multiport routing'],
                'color'     => '#3B82F6',
                'bg'        => 'rgba(59,130,246,0.10)',
                'border'    => 'rgba(59,130,246,0.15)',
            ],
            [
                'title_id'  => 'Kargo Udara',
                'title_en'  => 'Air Cargo',
                'desc_id'   => 'Pengiriman ekspres dan deferred air freight ke 150+ destinasi global dengan jaminan tepat waktu.',
                'desc_en'   => 'Express and deferred air freight to 150+ global destinations with guaranteed on-time performance.',
                'icon'      => '<path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
                'features'  => ['Express next-day', '150+ destinations', 'Cold chain capable'],
                'color'     => '#8B5CF6',
                'bg'        => 'rgba(139,92,246,0.10)',
                'border'    => 'rgba(139,92,246,0.15)',
            ],
            [
                'title_id'  => 'Pergudangan',
                'title_en'  => 'Warehousing',
                'desc_id'   => 'Fasilitas gudang modern di lokasi strategis dengan sistem WMS terintegrasi, keamanan 24/7.',
                'desc_en'   => 'Modern warehouse facilities at strategic locations with integrated WMS and 24/7 security.',
                'icon'      => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><line x1="2" y1="11" x2="22" y2="11"/>',
                'features'  => ['WMS integrated', 'Cold & ambient', 'Bonded warehouse'],
                'color'     => '#10B981',
                'bg'        => 'rgba(16,185,129,0.10)',
                'border'    => 'rgba(16,185,129,0.15)',
            ],
            [
                'title_id'  => 'Manajemen Supply Chain',
                'title_en'  => 'Supply Chain Management',
                'desc_id'   => 'Optimasi end-to-end rantai pasok dengan visibilitas penuh, analitik AI, dan manajemen risiko proaktif.',
                'desc_en'   => 'End-to-end supply chain optimization with full visibility, AI analytics, and proactive risk management.',
                'icon'      => '<circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M13 6h3a2 2 0 0 1 2 2v7"/><line x1="6" y1="9" x2="6" y2="21"/>',
                'features'  => ['AI-driven insights', 'Risk management', 'Demand forecasting'],
                'color'     => '#F97316',
                'bg'        => 'rgba(249,115,22,0.10)',
                'border'    => 'rgba(249,115,22,0.15)',
            ],
            [
                'title_id'  => 'Manajemen Vendor',
                'title_en'  => 'Vendor Management',
                'desc_id'   => 'Platform digital terintegrasi untuk manajemen vendor, evaluasi kinerja, dan proses procurement yang efisien.',
                'desc_en'   => 'Integrated digital platform for vendor management, performance evaluation, and streamlined procurement.',
                'icon'      => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><polyline points="16 11 18 13 22 9"/>',
                'features'  => ['Vendor onboarding', 'KPI dashboard', 'Digital contracts'],
                'color'     => '#EC4899',
                'bg'        => 'rgba(236,72,153,0.10)',
                'border'    => 'rgba(236,72,153,0.15)',
            ],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" role="list">
            @foreach($services as $i => $service)
            <article class="service-card reveal stagger-{{ ($i % 3) + 1 }}"
                     role="listitem"
                     aria-label="{{ $service['title_en'] }} service">
                {{-- Icon --}}
                <div class="service-icon" style="background:{{ $service['bg'] }};border-color:{{ $service['border'] }};color:{{ $service['color'] }}" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        {!! $service['icon'] !!}
                    </svg>
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold mb-3"
                    style="color:#F1F5F9;letter-spacing:-0.02em"
                    data-id="{{ $service['title_id'] }}"
                    data-en="{{ $service['title_en'] }}">
                    {{ $service['title_en'] }}
                </h3>

                {{-- Description --}}
                <p class="text-sm mb-5"
                   style="color:#64748B;line-height:1.65"
                   data-id="{{ $service['desc_id'] }}"
                   data-en="{{ $service['desc_en'] }}">
                    {{ $service['desc_en'] }}
                </p>

                {{-- Features list --}}
                <ul class="space-y-2 list-none p-0 m-0" role="list">
                    @foreach($service['features'] as $feature)
                    <li class="flex items-center gap-2 text-sm" style="color:#94A3B8">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="{{ $service['color'] }}" opacity="0.15"/>
                            <path d="M9 12l2 2 4-4" stroke="{{ $service['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>

                {{-- Learn more link --}}
                <div class="mt-6 pt-5" style="border-top:1px solid rgba(51,65,85,0.3)">
                    <a href="#contact"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold transition-all duration-200"
                       style="color:{{ $service['color'] }};text-decoration:none"
                       onmouseover="this.style.gap='0.625rem'"
                       onmouseout="this.style.gap='0.375rem'"
                       aria-label="Learn more about {{ $service['title_en'] }}">
                        <span data-id="Pelajari lebih lanjut" data-en="Learn more">Learn more</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Bottom CTA --}}
        <div class="text-center mt-14 reveal">
            <p class="text-sm mb-5" style="color:#64748B"
               data-id="Butuh solusi khusus untuk industri Anda?"
               data-en="Need a custom solution for your industry?">
                Need a custom solution for your industry?
            </p>
            <a href="#contact" class="btn-secondary inline-flex">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span data-id="Hubungi Tim Kami" data-en="Talk to Our Team">Talk to Our Team</span>
            </a>
        </div>
    </div>
</section>
