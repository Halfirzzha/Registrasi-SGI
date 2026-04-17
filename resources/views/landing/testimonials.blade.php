{{--
    SGI Testimonials Section
    ─────────────────────────────────────────────────────────────
    3-column testimonial grid with star ratings and avatars
--}}
<section id="testimonials"
         class="relative py-24"
         style="background:#0F172A"
         aria-label="Client testimonials and success stories">

    <div class="sgi-container">

        {{-- ── Section Header ── --}}
        <div class="text-center mb-16">
            <div class="reveal flex justify-center mb-4">
                <span class="badge-emerald">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="#10B981" aria-hidden="true">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <span data-id="Testimoni Klien" data-en="Client Testimonials">Client Testimonials</span>
                </span>
            </div>
            <h2 class="reveal stagger-1 section-title mb-4">
                <span data-id="Kata Mereka Tentang SGI" data-en="What Our Clients Say">
                    What Our Clients Say
                </span>
            </h2>
            <p class="reveal stagger-2 section-subtitle">
                <span data-id="Kepercayaan klien adalah fondasi bisnis kami. Simak pengalaman nyata dari mitra strategis SGI."
                      data-en="Client trust is the foundation of our business. Hear real experiences from SGI's strategic partners.">
                    Client trust is the foundation of our business. Hear real experiences from SGI's strategic partners.
                </span>
            </p>
        </div>

        {{-- ── Testimonials Grid ── --}}
        @php
        $testimonials = [
            [
                'quote_id'  => '"SGI mengubah total operasional logistik kami. Waktu pengiriman membaik 35% dan visibilitas rantai pasok kami meningkat drastis. Platform tracking mereka adalah yang terbaik yang pernah kami gunakan."',
                'quote_en'  => '"SGI completely transformed our logistics operations. Delivery time improved by 35% and our supply chain visibility increased dramatically. Their tracking platform is the best we\'ve ever used."',
                'name'      => 'Budi Santoso',
                'role_id'   => 'VP Supply Chain',
                'role_en'   => 'VP Supply Chain',
                'company'   => 'PT Adaro Energy Tbk',
                'avatar_bg' => '#F59E0B',
                'initials'  => 'BS',
                'rating'    => 5,
            ],
            [
                'quote_id'  => '"Dari pertama daftar vendor hingga operasional penuh, prosesnya sangat mulus. Tim SGI sangat profesional dan responsif. Tidak ada downtime dalam 8 bulan bermitra."',
                'quote_en'  => '"From vendor registration to full operations, the process was seamless. The SGI team is extremely professional and responsive. Zero downtime in 8 months of partnership."',
                'name'      => 'Dewi Rahayu',
                'role_id'   => 'Head of Procurement',
                'role_en'   => 'Head of Procurement',
                'company'   => 'PT Vale Indonesia',
                'avatar_bg' => '#10B981',
                'initials'  => 'DR',
                'rating'    => 5,
            ],
            [
                'quote_id'  => '"Optimasi rute AI mereka menghemat biaya logistik kami hingga 28%. Ini bukan sekadar vendor logistik biasa — SGI adalah mitra strategis yang benar-benar peduli dengan pertumbuhan bisnis kami."',
                'quote_en'  => '"Their AI route optimization saved us up to 28% in logistics costs. This is not just another logistics vendor — SGI is a strategic partner that truly cares about our business growth."',
                'name'      => 'Ahmad Fauzi',
                'role_id'   => 'Direktur Operasional',
                'role_en'   => 'Operations Director',
                'company'   => 'PT Medco Energi',
                'avatar_bg' => '#3B82F6',
                'initials'  => 'AF',
                'rating'    => 5,
            ],
            [
                'quote_id'  => '"Kepatuhan bea cukai adalah hal kritis untuk bisnis kami. SGI tidak pernah gagal — 100% tepat waktu dengan zero compliance issues selama 2 tahun terakhir. Luar biasa."',
                'quote_en'  => '"Customs compliance is critical for our business. SGI has never failed — 100% on-time with zero compliance issues over the past 2 years. Outstanding."',
                'name'      => 'Siti Nurhaliza',
                'role_id'   => 'Import/Export Manager',
                'role_en'   => 'Import/Export Manager',
                'company'   => 'PT Freeport Indonesia',
                'avatar_bg' => '#8B5CF6',
                'initials'  => 'SN',
                'rating'    => 5,
            ],
            [
                'quote_id'  => '"Dashboard real-time SGI memberikan visibilitas yang belum pernah kami miliki sebelumnya. Tim manajemen kami bisa mengambil keputusan lebih cepat berdasarkan data aktual."',
                'quote_en'  => '"SGI\'s real-time dashboard provided visibility we never had before. Our management team can make faster decisions based on actual data."',
                'name'      => 'Hendro Wijaya',
                'role_id'   => 'Supply Chain Director',
                'role_en'   => 'Supply Chain Director',
                'company'   => 'PT PLN Nusantara',
                'avatar_bg' => '#F97316',
                'initials'  => 'HW',
                'rating'    => 5,
            ],
            [
                'quote_id'  => '"Fasilitas pergudangan SGI di lokasi strategis sangat mendukung ekspansi kami ke pasar Sumatera. Integrasi WMS mereka dengan ERP kami berjalan sempurna dari hari pertama."',
                'quote_en'  => '"SGI\'s warehousing facilities in strategic locations strongly supported our Sumatra market expansion. Their WMS integration with our ERP worked perfectly from day one."',
                'name'      => 'Maya Kusuma',
                'role_id'   => 'Head of Logistics',
                'role_en'   => 'Head of Logistics',
                'company'   => 'PT Pertamina',
                'avatar_bg' => '#EC4899',
                'initials'  => 'MK',
                'rating'    => 5,
            ],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $i => $t)
            <article class="testimonial-card reveal stagger-{{ ($i % 3) + 1 }}"
                     role="article"
                     aria-label="Testimonial from {{ $t['name'] }}">

                {{-- Stars --}}
                <div class="flex gap-1 mb-4" role="img" aria-label="{{ $t['rating'] }} out of 5 stars">
                    @for($s = 0; $s < $t['rating']; $s++)
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="#F59E0B" aria-hidden="true">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    @endfor
                </div>

                {{-- Quote --}}
                <blockquote class="text-sm leading-relaxed mb-6"
                            style="color:#94A3B8"
                            data-id="{{ $t['quote_id'] }}"
                            data-en="{{ $t['quote_en'] }}">
                    {{ $t['quote_en'] }}
                </blockquote>

                {{-- Author --}}
                <div class="flex items-center gap-3 pt-4"
                     style="border-top:1px solid rgba(51,65,85,0.30)">
                    <div class="testimonial-avatar"
                         style="background:rgba({{ match($t['avatar_bg']) {
                             '#F59E0B'  => '245,158,11',
                             '#10B981'  => '16,185,129',
                             '#3B82F6'  => '59,130,246',
                             '#8B5CF6'  => '139,92,246',
                             '#F97316'  => '249,115,22',
                             default    => '236,72,153',
                         } }},0.20);color:{{ $t['avatar_bg'] }}"
                         aria-hidden="true">
                        {{ $t['initials'] }}
                    </div>
                    <div>
                        <p class="text-sm font-bold" style="color:#F1F5F9">{{ $t['name'] }}</p>
                        <p class="text-xs" style="color:#475569">
                            <span data-id="{{ $t['role_id'] }}" data-en="{{ $t['role_en'] }}">{{ $t['role_en'] }}</span>
                            <span style="color:#334155"> · </span>{{ $t['company'] }}
                        </p>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Overall Rating Summary --}}
        <div class="reveal mt-14 text-center">
            <div class="inline-flex flex-wrap items-center gap-6 px-8 py-5 rounded-2xl"
                 style="background:rgba(30,41,59,0.50);border:1px solid rgba(51,65,85,0.40)">
                <div class="text-center">
                    <p class="text-4xl font-black" style="color:#F59E0B;letter-spacing:-0.04em">4.9</p>
                    <div class="flex justify-center gap-0.5 my-1" aria-label="4.9 out of 5 stars">
                        @for($s = 0; $s < 5; $s++)
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="#F59E0B" aria-hidden="true">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        @endfor
                    </div>
                    <p class="text-xs" style="color:#475569">Average Rating</p>
                </div>
                <div class="h-12 w-px" style="background:rgba(51,65,85,0.4)" aria-hidden="true"></div>
                <div class="text-center">
                    <p class="text-4xl font-black" style="color:#F1F5F9;letter-spacing:-0.04em">320+</p>
                    <p class="text-xs mt-1.5" style="color:#475569">Satisfied Clients</p>
                </div>
                <div class="h-12 w-px" style="background:rgba(51,65,85,0.4)" aria-hidden="true"></div>
                <div class="text-center">
                    <p class="text-4xl font-black" style="color:#10B981;letter-spacing:-0.04em">98%</p>
                    <p class="text-xs mt-1.5" style="color:#475569">Would Recommend</p>
                </div>
            </div>
        </div>
    </div>
</section>
