{{--
    SGI Stats / Trusted By Section
    ─────────────────────────────────────────────────────────────
    Animated counters + partner logo strip
--}}
<section id="stats"
         class="relative py-20"
         style="background:linear-gradient(180deg,#0F172A 0%,#060D1A 50%,#0F172A 100%)"
         aria-label="Company statistics">

    {{-- Top divider --}}
    <div class="sgi-divider mb-16" aria-hidden="true"></div>

    <div class="sgi-container">

        {{-- ── Section Label ── --}}
        <div class="text-center mb-14">
            <div class="reveal flex justify-center mb-4">
                <span class="badge-emerald">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                        <polyline points="16 7 22 7 22 13"/>
                    </svg>
                    Trusted by Industry Leaders
                </span>
            </div>
            <h2 class="reveal stagger-1 section-title mb-4">
                <span data-id="Angka yang Berbicara" data-en="Numbers That Speak">Numbers That Speak</span>
            </h2>
            <p class="reveal stagger-2 section-subtitle">
                <span data-id="Lebih dari satu dekade membuktikan keunggulan operasional di Indonesia dan Asia Tenggara."
                      data-en="Over a decade of proving operational excellence across Indonesia and Southeast Asia.">
                    Over a decade of proving operational excellence across Indonesia and Southeast Asia.
                </span>
            </p>
        </div>

        {{-- ── Stats Grid ── --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-20">
            @php
            $stats = [
                [
                    'number'  => 48500,
                    'suffix'  => '+',
                    'label_id'=> 'Pengiriman Berhasil',
                    'label_en'=> 'Successful Shipments',
                    'icon'    => '<path d="M8 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-4m-4 4l-4-4h8l-4 4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
                    'color'   => '#F59E0B',
                    'bg'      => 'rgba(245,158,11,0.10)',
                    'border'  => 'rgba(245,158,11,0.20)',
                ],
                [
                    'number'  => 320,
                    'suffix'  => '+',
                    'label_id'=> 'Klien Aktif',
                    'label_en'=> 'Active Clients',
                    'icon'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="9" cy="7" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M23 21v-2a4 4 0 0 0-3-3.87" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M16 3.13a4 4 0 0 1 0 7.75" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
                    'color'   => '#10B981',
                    'bg'      => 'rgba(16,185,129,0.10)',
                    'border'  => 'rgba(16,185,129,0.20)',
                ],
                [
                    'number'  => 18,
                    'suffix'  => '',
                    'label_id'=> 'Negara Terjangkau',
                    'label_en'=> 'Countries Covered',
                    'icon'    => '<circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.8"/><line x1="2" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" fill="none" stroke="currentColor" stroke-width="1.8"/>',
                    'color'   => '#3B82F6',
                    'bg'      => 'rgba(59,130,246,0.10)',
                    'border'  => 'rgba(59,130,246,0.20)',
                ],
                [
                    'number'  => 98.7,
                    'suffix'  => '%',
                    'decimals'=> '1',
                    'label_id'=> 'Tingkat Ketepatan Waktu',
                    'label_en'=> 'On-Time Delivery Rate',
                    'icon'    => '<circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.8"/><polyline points="12 6 12 12 16 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
                    'color'   => '#8B5CF6',
                    'bg'      => 'rgba(139,92,246,0.10)',
                    'border'  => 'rgba(139,92,246,0.20)',
                ],
            ];
            @endphp

            @foreach($stats as $i => $stat)
            <div class="reveal sgi-card p-7 text-center stagger-{{ $i + 1 }}"
                 role="region"
                 aria-label="{{ $stat['label_en'] }}">
                {{-- Icon --}}
                <div class="flex justify-center mb-5">
                    <div class="flex items-center justify-center w-12 h-12 rounded-xl"
                         style="background:{{ $stat['bg'] }};border:1px solid {{ $stat['border'] }};color:{{ $stat['color'] }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">
                            {!! $stat['icon'] !!}
                        </svg>
                    </div>
                </div>

                {{-- Counter --}}
                <div class="stat-number mb-1">
                    <span data-counter="{{ $stat['number'] }}"
                          @isset($stat['decimals']) data-decimals="{{ $stat['decimals'] }}" @endisset
                          data-suffix="{{ $stat['suffix'] }}"
                          style="color:{{ $stat['color'] }}"
                          aria-label="{{ $stat['number'] }}{{ $stat['suffix'] }}">
                        0{{ $stat['suffix'] }}
                    </span>
                </div>

                {{-- Label --}}
                <p class="stat-label"
                   data-id="{{ $stat['label_id'] }}"
                   data-en="{{ $stat['label_en'] }}">
                    {{ $stat['label_en'] }}
                </p>
            </div>
            @endforeach
        </div>

        {{-- ── Trusted By Logos ── --}}
        <div class="reveal">
            <p class="text-center text-xs font-semibold mb-8 uppercase tracking-widest"
               style="color:#334155"
               data-id="Dipercaya oleh pemimpin industri"
               data-en="Trusted by industry leaders">
                Trusted by industry leaders
            </p>

            <div class="flex flex-wrap items-center justify-center gap-8 lg:gap-14">
                {{-- Logo placeholders — text-based for integrity; replace with real <img> tags when assets available --}}
                @foreach([
                    'Pertamina', 'PLN Nusantara', 'Adaro Energy',
                    'Freeport Indonesia', 'Vale Indonesia', 'Medco Energi',
                ] as $company)
                <div class="flex items-center justify-center px-4 py-2 rounded-lg"
                     style="background:rgba(30,41,59,0.4);border:1px solid rgba(51,65,85,0.3)">
                    <span class="text-sm font-bold tracking-tight whitespace-nowrap"
                          style="color:#334155">{{ $company }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Bottom divider --}}
    <div class="sgi-divider mt-16" aria-hidden="true"></div>
</section>
