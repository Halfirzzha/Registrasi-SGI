{{--
    SGI Why SGI / Differentiators Section
    ─────────────────────────────────────────────────────────────
    Key differentiators with icons + AI intelligence badge
--}}
<section id="solutions"
         class="relative py-24 bg-amber-glow"
         style="background:linear-gradient(180deg,#0F172A 0%,#060D1A 60%,#0F172A 100%)"
         aria-label="Why choose SGI">

    <div class="sgi-container">
        <div class="flex flex-col lg:flex-row gap-16 lg:gap-20 items-center">

            {{-- ─── Left Column: Heading + AI Card ─── --}}
            <div class="lg:w-5/12 flex-shrink-0 text-center lg:text-left">

                <div class="reveal flex justify-center lg:justify-start mb-4">
                    <span class="badge-amber">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M12 2a10 10 0 1 0 10 10"/>
                            <path d="M12 8v4l3 3"/>
                            <path d="M16 2l2 2-2 2M18 2l-2 2 2 2"/>
                        </svg>
                        <span data-id="Keunggulan Kami" data-en="Why SGI">Why SGI</span>
                    </span>
                </div>

                <h2 class="reveal stagger-1 section-title mb-6 lg:text-left text-center"
                    style="text-align:inherit">
                    <span data-id="Logistik Tradisional?" data-en="Traditional Logistics?">Traditional Logistics?</span>
                    <br>
                    <span style="color:#F59E0B"
                          data-id="Kami Melampaui Itu" data-en="We Go Beyond That.">
                        We Go Beyond That.
                    </span>
                </h2>

                <p class="reveal stagger-2 mb-8"
                   style="color:#64748B;line-height:1.75;font-size:1rem;text-align:inherit">
                    <span data-id="SGI menggabungkan pengalaman lapangan yang dalam dengan kecerdasan buatan untuk menciptakan jaringan logistik yang responsive, efisien, dan adaptif."
                          data-en="SGI combines deep field experience with artificial intelligence to create a logistics network that is responsive, efficient, and adaptive.">
                        SGI combines deep field experience with artificial intelligence to create a logistics network that is responsive, efficient, and adaptive.
                    </span>
                </p>

                {{-- AI Intelligence Badge Card --}}
                <div class="reveal stagger-3 sgi-card-amber p-6 rounded-2xl inline-block w-full max-w-sm mx-auto lg:mx-0"
                     role="region" aria-label="AI-powered logistics">
                    <div class="flex items-start gap-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl flex-shrink-0"
                             style="background:linear-gradient(135deg,#F59E0B,#D97706)">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2" aria-hidden="true">
                                <path d="M12 2a2 2 0 0 1 2 2c0 .74-.4 1.39-1 1.73V7h1a7 7 0 0 1 7 7h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1H2a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h1a7 7 0 0 1 7-7h1V5.73c-.6-.34-1-.99-1-1.73a2 2 0 0 1 2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-base mb-1" style="color:#F59E0B">AI-Powered Intelligence</p>
                            <p class="text-sm" style="color:#64748B;line-height:1.6"
                               data-id="Sistem kami memproses 2M+ data poin harian untuk optimasi rute otomatis dan prediksi keterlambatan."
                               data-en="Our system processes 2M+ daily data points for automatic route optimization and delay prediction.">
                                Our system processes 2M+ daily data points for automatic route optimization and delay prediction.
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        @foreach([
                            ['Route Optimization', '40% faster'],
                            ['Cost Reduction', 'Up to 28%'],
                        ] as [$label, $value])
                        <div class="text-center p-3 rounded-xl" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.12)">
                            <p class="text-lg font-black" style="color:#F59E0B;letter-spacing:-0.03em">{{ $value }}</p>
                            <p class="text-xs mt-0.5" style="color:#475569">{{ $label }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ─── Right Column: Differentiator Cards ─── --}}
            <div class="lg:w-7/12">
                @php
                $differentiators = [
                    [
                        'title_id'  => 'Visibilitas Real-Time',
                        'title_en'  => 'Real-Time Visibility',
                        'desc_id'   => 'Pantau setiap pengiriman dengan dashboard live 24/7, notifikasi instan, dan laporan otomatis.',
                        'desc_en'   => 'Monitor every shipment with a 24/7 live dashboard, instant notifications, and automated reports.',
                        'icon'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
                        'color'     => '#F59E0B',
                    ],
                    [
                        'title_id'  => 'Optimasi Rute AI',
                        'title_en'  => 'AI Route Optimization',
                        'desc_id'   => 'Algoritma machine learning kami menghitung rute paling efisien berdasarkan lalu lintas, cuaca, dan kapasitas.',
                        'desc_en'   => 'Our machine learning algorithms calculate the most efficient routes based on traffic, weather, and capacity.',
                        'icon'      => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
                        'color'     => '#3B82F6',
                    ],
                    [
                        'title_id'  => 'Kepatuhan & Keamanan',
                        'title_en'  => 'Compliance & Security',
                        'desc_id'   => 'Sertifikasi internasional, prosedur keamanan ketat, dan kepatuhan penuh terhadap regulasi bea cukai.',
                        'desc_en'   => 'International certifications, strict security procedures, and full compliance with customs regulations.',
                        'icon'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                        'color'     => '#10B981',
                    ],
                    [
                        'title_id'  => 'Satu Platform Terintegrasi',
                        'title_en'  => 'Single Integrated Platform',
                        'desc_id'   => 'Semua operasi dalam satu platform — dari booking hingga delivery, tak perlu berpindah sistem.',
                        'desc_en'   => 'All operations in one platform — from booking to delivery, no system-hopping required.',
                        'icon'      => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
                        'color'     => '#8B5CF6',
                    ],
                    [
                        'title_id'  => 'Tim Ahli Berpengalaman',
                        'title_en'  => 'Expert Experienced Team',
                        'desc_id'   => 'Tim logistik bersertifikat dengan pengalaman rata-rata 12 tahun di industri freight dan supply chain.',
                        'desc_en'   => 'Certified logistics team with an average of 12 years of experience in freight and supply chain.',
                        'icon'      => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                        'color'     => '#F97316',
                    ],
                    [
                        'title_id'  => 'Dukungan 24/7 Tiada Henti',
                        'title_en'  => '24/7 Dedicated Support',
                        'desc_id'   => 'Account manager dedicated dan pusat bantuan 24/7 memastikan operasi Anda tidak pernah terhenti.',
                        'desc_en'   => 'Dedicated account manager and 24/7 help center ensure your operations never stop.',
                        'icon'      => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 15 19.79 19.79 0 0 1 1.61 6.34 2 2 0 0 1 3.56 4h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 11.91a16 16 0 0 0 6.17 6.17l.78-.9a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
                        'color'     => '#EC4899',
                    ],
                ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($differentiators as $i => $diff)
                    <div class="reveal stagger-{{ ($i % 2) + 1 }} flex items-start gap-4 p-5 rounded-2xl transition-all duration-300"
                         style="background:rgba(30,41,59,0.40);border:1px solid rgba(51,65,85,0.40)"
                         onmouseover="this.style.borderColor='rgba({{ implode(',', array_map('hexdec', str_split(ltrim($diff['color'],'#'),2))) }},0.30)';this.style.background='rgba(30,41,59,0.65)'"
                         onmouseout="this.style.borderColor='rgba(51,65,85,0.40)';this.style.background='rgba(30,41,59,0.40)'">

                        <div class="flex items-center justify-center w-10 h-10 rounded-xl flex-shrink-0"
                             style="background:rgba({{ implode(',', array_map('hexdec', str_split(ltrim($diff['color'],'#'),2))) }},0.12);border:1px solid rgba({{ implode(',', array_map('hexdec', str_split(ltrim($diff['color'],'#'),2))) }},0.20)"
                             aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                 stroke="{{ $diff['color'] }}"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                {!! $diff['icon'] !!}
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-sm mb-1"
                                style="color:#F1F5F9"
                                data-id="{{ $diff['title_id'] }}"
                                data-en="{{ $diff['title_en'] }}">
                                {{ $diff['title_en'] }}
                            </h3>
                            <p class="text-xs leading-relaxed"
                               style="color:#475569"
                               data-id="{{ $diff['desc_id'] }}"
                               data-en="{{ $diff['desc_en'] }}">
                                {{ $diff['desc_en'] }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
