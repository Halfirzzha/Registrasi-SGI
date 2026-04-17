{{--
    SGI Hero Section
    ─────────────────────────────────────────────────────────────
    Layout: Large headline | Subheadline | Dual CTAs | Visual
    Background: Dark navy + grid pattern + amber glow
--}}
<section id="home"
         class="relative sgi-hero-section flex items-center bg-hero-pattern overflow-hidden"
         aria-label="Hero section">

    {{-- ── Ambient Background Glows ── --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        {{-- Amber radial glow - top left --}}
        <div class="absolute"
             style="top:-10%;left:-5%;width:600px;height:600px;
                    background:radial-gradient(ellipse,rgba(245,158,11,0.10) 0%,transparent 70%);
                    border-radius:9999px;"></div>

        {{-- Blue radial glow - bottom right --}}
        <div class="absolute"
             style="bottom:-10%;right:0%;width:500px;height:500px;
                    background:radial-gradient(ellipse,rgba(59,130,246,0.06) 0%,transparent 70%);
                    border-radius:9999px;"></div>

        {{-- Subtle top border line --}}
        <div class="absolute top-0 left-0 right-0 h-px"
             style="background:linear-gradient(90deg,transparent,rgba(245,158,11,0.3),transparent)">
        </div>
    </div>

    <div class="sgi-container relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-14 lg:gap-20">

            {{-- ─────── Left: Content ─────── --}}
            <div class="flex-1 text-center lg:text-left max-w-3xl mx-auto lg:mx-0">

                {{-- Badge --}}
                <div class="reveal flex justify-center lg:justify-start mb-6">
                    <span class="hero-badge" role="status">
                        <span class="hero-badge-dot" aria-hidden="true"></span>
                        <span data-id="Portal Registrasi Vendor SGI" data-en="SGI Vendor Registration Portal">
                            Portal Registrasi Vendor SGI
                        </span>
                    </span>
                </div>

                {{-- Headline --}}
                <h1 class="reveal stagger-1 hero-headline mb-6"
                    style="font-size:clamp(3.1rem,7vw,5.4rem);font-weight:900;line-height:1.02;letter-spacing:-0.04em;">
                      <span data-id="Pantau Progres" data-en="Track Your">Pantau Progres</span><br>
                    <span style="-webkit-text-fill-color:#F59E0B;color:#F59E0B;"
                          data-id="Registrasi Vendor" data-en="Vendor Registration">Registrasi Vendor</span>
                </h1>

                {{-- Sub-headline --}}
                <p class="reveal stagger-2 mb-10"
                                     style="font-size:clamp(1.05rem,1.45vw,1.28rem);color:#94A3B8;line-height:1.72;max-width:50ch;margin-inline:auto">
                    <span class="lg:hidden" style="display:block"></span>
                                        <span data-id="Gunakan kode registrasi Anda untuk melihat tahapan verifikasi secara real-time, mulai dari dokumen diterima hingga keputusan akhir dari tim SGI."
                                                    data-en="Use your registration code to monitor real-time verification progress, from submission received until SGI final decision.">
                                                Gunakan kode registrasi Anda untuk melihat tahapan verifikasi secara real-time, mulai dari dokumen diterima hingga keputusan akhir dari tim SGI.
                    </span>
                </p>

                {{-- CTA Buttons --}}
                <div class="reveal stagger-3 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#tracking"
                       class="btn-primary"
                       id="hero-cta-primary"
                       aria-label="Buka panel cek status registrasi">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <span data-id="Cek Status Registrasi" data-en="Check Registration Status">Cek Status Registrasi</span>
                    </a>
                    <a href="/vendor-registration"
                       class="btn-secondary"
                       id="hero-cta-secondary"
                       aria-label="Buat registrasi vendor baru">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <line x1="19" y1="8" x2="19" y2="14"/>
                            <line x1="22" y1="11" x2="16" y2="11"/>
                        </svg>
                        <span data-id="Daftar Vendor Baru" data-en="Start New Registration">Daftar Vendor Baru</span>
                    </a>
                </div>

                {{-- Trust Signals --}}
                <div class="reveal stagger-4 flex flex-wrap items-center gap-x-6 gap-y-3 justify-center lg:justify-start mt-10">
                    @foreach([
                        ['Status terpusat dalam satu dashboard', '#10B981'],
                        ['Update progres real-time', '#F59E0B'],
                        ['Riwayat verifikasi transparan', '#3B82F6'],
                    ] as [$label, $color])
                    <div class="flex items-center gap-2">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $color }}" aria-hidden="true">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" fill="none" stroke="{{ $color }}" stroke-width="2"/>
                        </svg>
                        <span class="text-sm font-medium" style="color:#94A3B8">{{ $label }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Mobile visual preview for stronger first impression --}}
                <div class="reveal stagger-5 mt-12 lg:hidden">
                    <div class="hero-mobile-media">
                        <img src="{{ asset('images/landing/hero-logistics.jpg') }}"
                             alt="Container ship with stacked cargo containers at sea"
                             loading="eager"
                             decoding="async"
                             class="hero-media-image">
                        <div class="hero-media-vignette" aria-hidden="true"></div>
                    </div>
                </div>
            </div>

            {{-- ─────── Right: Visual ─────── --}}
            <div class="flex-1 hidden lg:flex justify-center items-center relative sgi-hero-visual">
                <div class="hero-media-shell reveal-right">
                    <div class="hero-media-card animate-float">
                        <img src="{{ asset('images/landing/hero-logistics.jpg') }}"
                             alt="Container ship transporting international freight"
                             loading="eager"
                             decoding="async"
                             class="hero-media-image">
                        <div class="hero-media-vignette" aria-hidden="true"></div>

                        <div class="hero-media-chip">
                            <span class="hero-badge-dot" aria-hidden="true"></span>
                            <span data-id="Status Engine - Vendor Registration" data-en="Status Engine - Vendor Registration">
                                Status Engine - Vendor Registration
                            </span>
                        </div>

                        <div class="hero-media-footer">
                            <div>
                                <p class="hero-media-label" data-id="Live Registration" data-en="Live Registration">Live Registration</p>
                                <p class="hero-media-value">SGI - VND 07 - ABC</p>
                                <p class="hero-media-meta" data-id="Tahap: Verifikasi Dokumen" data-en="Stage: Document Verification">Tahap: Verifikasi Dokumen</p>
                            </div>
                            <div class="hero-media-kpi">
                                <p class="hero-media-kpi-value">72%</p>
                                <p class="hero-media-kpi-label" data-id="Progress" data-en="Progress">Progress</p>
                            </div>
                        </div>
                    </div>

                    <div class="hero-float-card hero-float-left animate-fade-in-left">
                        <p class="hero-float-title" data-id="Rata-rata SLA Review" data-en="Average Review SLA">Average Review SLA</p>
                        <p class="hero-float-value">&lt; 2 Hari</p>
                        <p class="hero-float-meta" data-id="untuk verifikasi awal" data-en="for initial verification">for initial verification</p>
                    </div>

                    <div class="hero-float-card hero-float-right animate-fade-in-right">
                        <p class="hero-float-title" data-id="Monitoring 24/7" data-en="24/7 Monitoring">24/7 Monitoring</p>
                        <p class="hero-float-value">Realtime</p>
                        <p class="hero-float-meta" data-id="status diperbarui otomatis" data-en="status updated automatically">status updated automatically</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom fade --}}
    <div class="absolute bottom-0 left-0 right-0 h-24 pointer-events-none" aria-hidden="true"
         style="background:linear-gradient(transparent,#0F172A)"></div>
</section>
