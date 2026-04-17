<div><?php if (isset($component)) { $__componentOriginale960ae7ad1b1ce9e3596e483505fadc9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale960ae7ad1b1ce9e3596e483505fadc9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.layout.base','data' => ['livewire' => $this]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::layout.base'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['livewire' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($this)]); ?>
    <style>
        /* ─── Reset ─── */
        #vrs-overlay *, #vrs-overlay *::before, #vrs-overlay *::after { box-sizing: border-box; }

        /* ─── Full-screen overlay ─── */
        #vrs-overlay {
            position: fixed; inset: 0; z-index: 40; overflow-y: auto;
            background:
                radial-gradient(ellipse 80% 55% at 50% -5%, rgba(245,158,11,0.13) 0%, transparent 55%),
                radial-gradient(ellipse 55% 45% at 80% 90%, rgba(16,185,129,0.055) 0%, transparent 55%),
                linear-gradient(155deg, #060d1a 0%, #0f172a 48%, #111827 100%);
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        #vrs-overlay::before {
            content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image: radial-gradient(rgba(245,158,11,0.05) 1px, transparent 1px);
            background-size: 30px 30px;
            mask-image: radial-gradient(ellipse 95% 95% at 50% 50%, black 30%, transparent 100%);
        }

        /* ─── Particles ─── */
        #vrs-particles { position: fixed; inset: 0; z-index: 1; pointer-events: none; }

        /* ─── Top bar ─── */
        #vrs-topbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 60;
            display: flex; align-items: center; justify-content: space-between;
            padding: .9rem 1.75rem;
            background: rgba(6,13,26,.78);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(245,158,11,.1);
        }
        .vl { display: flex; align-items: center; gap: .6rem; text-decoration: none; }
        .vl-badge {
            width: 34px; height: 34px; border-radius: 8px; flex-shrink: 0;
            background: linear-gradient(135deg,#f59e0b,#d97706);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; font-weight: 900; color: #0f172a;
        }
        .vl-name { font-size: .875rem; font-weight: 700; color: #f8fafc; }
        .vl-sub  { font-size: .62rem; color: #94a3b8; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; }
        .vt-chip {
            display: inline-flex; align-items: center; gap: .38rem;
            padding: .28rem .7rem; border-radius: 9999px;
            background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.28);
            color: #34d399; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
        }
        .vt-dot { width: 6px; height: 6px; background: #10b981; border-radius: 9999px; animation: vp 1.5s ease-in-out infinite; }

        /* ─── Shell ─── */
        #vrs-shell {
            position: relative; z-index: 10;
            min-height: 100dvh; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 6rem 1rem 3rem;
        }

        /* ─── Card ─── */
        #vrs-card {
            width: 100%; max-width: 660px;
            background: rgba(18,28,48,.75);
            backdrop-filter: blur(26px); -webkit-backdrop-filter: blur(26px);
            border: 1px solid rgba(245,158,11,.18); border-radius: 24px;
            box-shadow: 0 40px 100px rgba(0,0,0,.5), 0 0 0 1px rgba(245,158,11,.07), inset 0 1px 0 rgba(255,255,255,.055);
            overflow: hidden; animation: vsu .8s cubic-bezier(.16,1,.3,1) forwards;
        }
        #vrs-accent { height: 3px; background: linear-gradient(90deg, transparent, #f59e0b 35%, #fcd34d 65%, transparent); }
        #vrs-body { padding: 2.25rem 2.25rem 1.75rem; }
        @media(max-width:520px){ #vrs-body{ padding:1.5rem 1.25rem 1.25rem; } }

        /* ─── Icon ─── */
        #vrs-icon { display:flex; justify-content:center; margin-bottom:1.6rem; animation: vpop .65s cubic-bezier(.34,1.56,.64,1) .2s both; }
        .vir { position:relative; width:88px; height:88px; display:flex; align-items:center; justify-content:center; }
        .vir-out { position:absolute; inset:-5px; border-radius:9999px; border:2px solid rgba(16,185,129,.28); border-top-color:rgba(16,185,129,.7); animation:vspin 9s linear infinite; }
        .vir-in  { position:absolute; inset:4px; border-radius:9999px; border:1px dashed rgba(16,185,129,.18); animation:vspin 14s linear infinite reverse; }
        .vid {
            width:76px; height:76px; border-radius:9999px;
            background: radial-gradient(ellipse at center,rgba(16,185,129,.22) 0%,rgba(16,185,129,.07) 55%,transparent 80%);
            border:2px solid rgba(16,185,129,.42); display:flex; align-items:center; justify-content:center;
            box-shadow:0 0 36px rgba(16,185,129,.18), inset 0 1px 0 rgba(255,255,255,.07);
        }
        .vid svg{ width:34px; height:34px; color:#10b981; stroke-width:2.5; }

        /* ─── Typography ─── */
        .ve { text-align:center; font-size:.7rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#10b981; margin-bottom:.5rem; animation:vfu .55s ease .35s both; }
        .vt { text-align:center; font-size:clamp(1.5rem,4vw,2rem); font-weight:800; letter-spacing:-.03em; line-height:1.18; color:#f8fafc; margin-bottom:.65rem; animation:vfu .55s ease .45s both; }
        .vta { background:linear-gradient(135deg,#f59e0b,#fcd34d); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .vs { text-align:center; color:#94a3b8; font-size:.9rem; line-height:1.65; max-width:48ch; margin:0 auto 1.75rem; animation:vfu .55s ease .55s both; }

        /* ─── Code Box ─── */
        .vc-sec { margin-bottom:1.75rem; animation:vfu .55s ease .65s both; }
        .vc-lbl { font-size:.7rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#64748b; text-align:center; margin-bottom:.6rem; }
        .vc-box {
            display:flex; align-items:center; gap:.75rem;
            padding:1rem 1.25rem;
            background:rgba(6,13,26,.65); border:1px solid rgba(245,158,11,.3);
            border-radius:14px; box-shadow:0 0 28px rgba(245,158,11,.07);
            position:relative; overflow:hidden;
        }
        .vc-sh { position:absolute; inset:0; background:linear-gradient(90deg,transparent,rgba(245,158,11,.04),transparent); animation:vshim 2.8s ease-in-out infinite; pointer-events:none; }
        .vc-icon { width:36px;height:36px; background:rgba(245,158,11,.1); border:1px solid rgba(245,158,11,.22); border-radius:9px; display:flex;align-items:center;justify-content:center; flex-shrink:0; }
        .vc-icon svg{ width:16px;height:16px;color:#f59e0b; }
        .vc-val { font-size:1.2rem; font-weight:800; letter-spacing:.1em; color:#f8fafc; text-transform:uppercase; font-variant-numeric:tabular-nums; flex:1; }
        .vc-empty { font-size:.875rem; color:#64748b; font-weight:500; flex:1; }
        .vc-btn {
            display:flex;align-items:center;gap:.3rem; padding:.38rem .65rem;
            background:none; border:1px solid rgba(245,158,11,.28); border-radius:8px;
            color:#f59e0b; font-family:inherit; font-size:.68rem; font-weight:700; letter-spacing:.04em; text-transform:uppercase;
            cursor:pointer; transition:all .2s ease; white-space:nowrap;
        }
        .vc-btn:hover{ background:rgba(245,158,11,.1);border-color:rgba(245,158,11,.5); }
        .vc-btn svg{ width:11px;height:11px; }

        /* ─── Timeline ─── */
        .vt-wrap{ margin-bottom:1.75rem; animation:vfu .55s ease .75s both; }
        .vt-lbl{ font-size:.68rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#64748b;margin-bottom:.85rem; }
        .vt-steps{ display:flex;flex-direction:column; }
        .vt-step{ display:flex;gap:.9rem; }
        .vt-track{ display:flex;flex-direction:column;align-items:center;width:30px;flex-shrink:0; }
        .vt-dot{ width:30px;height:30px;border-radius:9999px;display:flex;align-items:center;justify-content:center; }
        .vt-dot svg{ width:13px;height:13px; }
        .d-done  { background:rgba(16,185,129,.13);border:2px solid rgba(16,185,129,.5);color:#10b981; }
        .d-act   { background:rgba(245,158,11,.12);border:2px solid rgba(245,158,11,.55);color:#f59e0b;box-shadow:0 0 14px rgba(245,158,11,.2); }
        .d-pend  { background:rgba(51,65,85,.35);border:2px solid rgba(51,65,85,.55);color:#64748b; }
        .vt-line{ width:2px;flex:1;min-height:22px;margin:2px 0; border-radius:9999px; }
        .l-done  { background:rgba(16,185,129,.3); }
        .l-act   { background:linear-gradient(180deg,rgba(245,158,11,.5),rgba(51,65,85,.25));animation:vlp 2s ease-in-out infinite; }
        .l-pend  { background:rgba(51,65,85,.4); }
        .vt-cnt  { padding:.1rem 0 1.2rem;flex:1; }
        .vt-step:last-child .vt-cnt{ padding-bottom:0; }
        .vt-ttl  { font-size:.875rem;font-weight:700;color:#f1f5f9;margin-bottom:.15rem; }
        .vt-ttl.mu{ color:#64748b; }
        .vt-desc { font-size:.78rem;color:#94a3b8;line-height:1.52; }
        .vt-tag  { display:inline-flex;align-items:center;gap:.28rem;padding:.18rem .5rem;border-radius:9999px;font-size:.63rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-top:.32rem; }
        .t-done  { background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.28);color:#34d399; }
        .t-act   { background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.3);color:#f59e0b; }
        .t-pend  { background:rgba(51,65,85,.28);border:1px solid rgba(51,65,85,.4);color:#64748b; }

        /* ─── Divider ─── */
        .vdiv{ height:1px;background:linear-gradient(90deg,transparent,rgba(51,65,85,.55) 40%,rgba(51,65,85,.55) 60%,transparent);margin:1.5rem 0; }

        /* ─── Info Grid ─── */
        .vi-grid{ display:grid;grid-template-columns:1fr 1fr;gap:.65rem;margin-bottom:1.75rem;animation:vfu .55s ease .85s both; }
        @media(max-width:480px){.vi-grid{grid-template-columns:1fr;}.vb-row{flex-direction:column;}}
        .vi-item{ background:rgba(6,13,26,.5);border:1px solid rgba(51,65,85,.5);border-radius:11px;padding:.85rem .9rem;transition:border-color .2s ease; }
        .vi-item:hover{border-color:rgba(245,158,11,.25);}
        .vi-ic{ width:26px;height:26px;margin-bottom:.45rem;background:rgba(245,158,11,.1);border-radius:7px;display:flex;align-items:center;justify-content:center; }
        .vi-ic svg{width:13px;height:13px;color:#f59e0b;}
        .vi-ic.em{background:rgba(16,185,129,.1);}
        .vi-ic.em svg{color:#10b981;}
        .vi-lbl{font-size:.67rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:#64748b;margin-bottom:.18rem;}
        .vi-val{font-size:.85rem;font-weight:600;color:#f1f5f9;line-height:1.42;}

        /* ─── Buttons ─── */
        .vb-row{ display:flex;gap:.75rem;animation:vfu .55s ease .95s both; }
        .vb-cta{
            flex:1;display:inline-flex;align-items:center;justify-content:center;gap:.45rem;
            padding:.82rem 1.25rem;
            background:linear-gradient(135deg,#f59e0b,#d97706);color:#0f172a;
            font-family:inherit;font-weight:700;font-size:.875rem;border-radius:11px;border:none;cursor:pointer;
            text-decoration:none;transition:all .25s cubic-bezier(.16,1,.3,1);
            box-shadow:0 4px 18px rgba(245,158,11,.28);letter-spacing:-.01em;
        }
        .vb-cta:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(245,158,11,.42);filter:brightness(1.06);}
        .vb-cta svg{width:15px;height:15px;flex-shrink:0;}
        .vb-ghost{
            flex:1;display:inline-flex;align-items:center;justify-content:center;gap:.45rem;
            padding:.82rem 1.25rem;
            background:transparent;color:#cbd5e1;
            font-family:inherit;font-weight:600;font-size:.875rem;border-radius:11px;
            border:1px solid rgba(100,116,139,.35);cursor:pointer;text-decoration:none;
            transition:all .22s ease;letter-spacing:-.01em;
        }
        .vb-ghost:hover{transform:translateY(-2px);border-color:rgba(245,158,11,.45);color:#f59e0b;background:rgba(245,158,11,.05);}
        .vb-ghost svg{width:15px;height:15px;flex-shrink:0;}

        /* ─── Footer ─── */
        .vfn{ text-align:center;font-size:.73rem;color:#64748b;margin-top:1.4rem;line-height:1.65;animation:vfu .5s ease 1.05s both; }
        .vfn a{color:#f59e0b;text-decoration:none;font-weight:600;}
        .vfn a:hover{text-decoration:underline;}
        .vcp{ margin-top:1.75rem;text-align:center;font-size:.7rem;color:rgba(148,163,184,.45);animation:vfu .5s ease 1.1s both; }

        /* ─── Toast ─── */
        #vrs-toast{
            position:fixed;bottom:1.75rem;left:50%;
            transform:translateX(-50%) translateY(16px);
            background:rgba(16,185,129,.92);color:#fff;
            padding:.55rem 1.2rem;border-radius:9999px;
            font-family:'Plus Jakarta Sans',sans-serif;font-size:.78rem;font-weight:700;
            opacity:0;z-index:99999;pointer-events:none;
            transition:all .28s ease;backdrop-filter:blur(12px);
        }
        #vrs-toast.show{opacity:1;transform:translateX(-50%) translateY(0);}

        /* ─── Animations ─── */
        @keyframes vsu{ from{opacity:0;transform:translateY(36px) scale(.97)} to{opacity:1;transform:translateY(0) scale(1)} }
        @keyframes vpop{ from{opacity:0;transform:scale(.55)} to{opacity:1;transform:scale(1)} }
        @keyframes vfu{ from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
        @keyframes vp{ 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.55;transform:scale(.75)} }
        @keyframes vspin{ from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
        @keyframes vlp{ 0%,100%{opacity:1} 50%{opacity:.35} }
        @keyframes vshim{ 0%{transform:translateX(-100%)} 100%{transform:translateX(300%)} }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <div id="vrs-overlay">
        <canvas id="vrs-particles" aria-hidden="true"></canvas>

        
        <header id="vrs-topbar">
            <a href="<?php echo e(route('landing')); ?>" class="vl" aria-label="Kembali ke beranda SGI">
                <div class="vl-badge" aria-hidden="true">S</div>
                <div>
                    <div class="vl-name">SGI Logistics</div>
                    <div class="vl-sub">Strategic Global Industri</div>
                </div>
            </a>
            <div class="vt-chip" role="status" aria-live="polite">
                <span class="vt-dot" aria-hidden="true"></span>
                Pengajuan Diterima
            </div>
        </header>

        
        <main id="vrs-shell" role="main">
            <div id="vrs-card" aria-labelledby="vrs-heading">
                <div id="vrs-accent" aria-hidden="true"></div>
                <div id="vrs-body">

                    
                    <div id="vrs-icon" aria-hidden="true">
                        <div class="vir">
                            <div class="vir-out"></div>
                            <div class="vir-in"></div>
                            <div class="vid">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <p class="ve">✦ Pengajuan Berhasil</p>
                    <h1 class="vt" id="vrs-heading">
                        Registrasi Vendor<br><span class="vta">Telah Diterima</span>
                    </h1>
                    <p class="vs">
                        Terima kasih telah mendaftar sebagai mitra vendor SGI.
                        Tim kami akan meninjau dokumen Anda dan menghubungi PIC yang terdaftar.
                    </p>

                    
                    <div class="vc-sec">
                        <p class="vc-lbl">Kode Registrasi Anda</p>
                        <div class="vc-box">
                            <div class="vc-sh" aria-hidden="true"></div>
                            <div class="vc-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                                </svg>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->code): ?>
                                <span class="vc-val" id="vrs-code-display"><?php echo e($this->code); ?></span>
                                <button class="vc-btn" id="vrs-copy-btn" type="button"
                                    onclick="vrsСopy(this,'<?php echo e(e($this->code)); ?>')"
                                    aria-label="Salin kode registrasi">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5A3.375 3.375 0 006.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0015 2.25h-1.5a2.251 2.251 0 00-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.5a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 22.5h10.5A2.25 2.25 0 0017.25 20.25V16.5m-12.75-9h4.5"/>
                                    </svg>
                                    Salin
                                </button>
                            <?php else: ?>
                                <span class="vc-empty">Kode akan dikirimkan via email resmi Anda</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="vt-wrap">
                        <p class="vt-lbl">Alur Proses Verifikasi</p>
                        <nav class="vt-steps" aria-label="Status proses verifikasi">
                            
                            <div class="vt-step">
                                <div class="vt-track">
                                    <div class="vt-dot d-done" aria-label="Selesai">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </div>
                                    <div class="vt-line l-done" aria-hidden="true"></div>
                                </div>
                                <div class="vt-cnt">
                                    <p class="vt-ttl">Formulir Dikirim</p>
                                    <p class="vt-desc">Data perusahaan & dokumen pendukung berhasil diterima sistem.</p>
                                    <span class="vt-tag t-done"><svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>Selesai</span>
                                </div>
                            </div>
                            
                            <div class="vt-step">
                                <div class="vt-track">
                                    <div class="vt-dot d-act" aria-label="Sedang berjalan">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div class="vt-line l-act" aria-hidden="true"></div>
                                </div>
                                <div class="vt-cnt">
                                    <p class="vt-ttl">Verifikasi Internal</p>
                                    <p class="vt-desc">Tim SGI meninjau kelengkapan dokumen Anda. Estimasi 1–3 hari kerja.</p>
                                    <span class="vt-tag t-act"><svg width="7" height="7" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>Sedang Berjalan</span>
                                </div>
                            </div>
                            
                            <div class="vt-step">
                                <div class="vt-track">
                                    <div class="vt-dot d-pend" aria-label="Menunggu">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    </div>
                                    <div class="vt-line l-pend" aria-hidden="true"></div>
                                </div>
                                <div class="vt-cnt">
                                    <p class="vt-ttl mu">Kontak PIC</p>
                                    <p class="vt-desc">Tim menghubungi PIC terdaftar via email / WhatsApp untuk konfirmasi.</p>
                                    <span class="vt-tag t-pend">Menunggu</span>
                                </div>
                            </div>
                            
                            <div class="vt-step">
                                <div class="vt-track">
                                    <div class="vt-dot d-pend" aria-label="Menunggu">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
                                    </div>
                                </div>
                                <div class="vt-cnt">
                                    <p class="vt-ttl mu">Keputusan Final</p>
                                    <p class="vt-desc">Status akhir persetujuan/penolakan dikirimkan melalui email resmi Anda.</p>
                                    <span class="vt-tag t-pend">Menunggu</span>
                                </div>
                            </div>
                        </nav>
                    </div>

                    
                    <div class="vdiv" aria-hidden="true"></div>
                    <div class="vi-grid">
                        <div class="vi-item">
                            <div class="vi-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                            <p class="vi-lbl">Estimasi Review</p><p class="vi-val">1–3 Hari Kerja</p>
                        </div>
                        <div class="vi-item">
                            <div class="vi-ic em" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg></div>
                            <p class="vi-lbl">Notifikasi Via</p><p class="vi-val">Email & WhatsApp</p>
                        </div>
                        <div class="vi-item">
                            <div class="vi-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg></div>
                            <p class="vi-lbl">Data Anda</p><p class="vi-val">Tersimpan & Aman</p>
                        </div>
                        <div class="vi-item">
                            <div class="vi-ic em" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg></div>
                            <p class="vi-lbl">Jam Operasional</p><p class="vi-val">Senin–Jumat, 08–17</p>
                        </div>
                    </div>

                    
                    <div class="vb-row">
                        <a href="/vendor-registration" class="vb-cta" id="vrs-btn-new" aria-label="Daftar vendor baru">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                            Daftar Vendor Baru
                        </a>
                        <a href="<?php echo e(route('landing')); ?>" class="vb-ghost" id="vrs-btn-home" aria-label="Kembali ke beranda">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                            Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>

            <p class="vfn">
                Simpan kode Anda. Gunakan untuk memantau status di
                <a href="<?php echo e(route('landing')); ?>#tracking" id="vrs-link-track">halaman tracking SGI</a>.
            </p>
            <p class="vcp">© <?php echo e(date('Y')); ?> PT Strategic Global Industri &middot; Vendor Registration Portal</p>
        </main>
    </div>

    <div id="vrs-toast" role="alert" aria-live="assertive" aria-atomic="true">✓ Kode berhasil disalin!</div>

    <script>
        (function(){
            var c=document.getElementById('vrs-particles');if(!c)return;
            var x=c.getContext('2d'),W,H,P=[];
            var cols=['rgba(245,158,11,.5)','rgba(16,185,129,.38)','rgba(248,250,252,.2)'];
            function r(){W=c.width=innerWidth;H=c.height=innerHeight;}r();
            addEventListener('resize',r);
            for(var i=0;i<70;i++)P.push({x:Math.random()*W,y:Math.random()*H,r:Math.random()*1.5+.35,vx:(Math.random()-.5)*.28,vy:(Math.random()-.5)*.28,a:Math.random()*.45+.1,col:cols[Math.floor(Math.random()*3)]});
            function tick(){
                x.clearRect(0,0,W,H);
                P.forEach(function(p){p.x+=p.vx;p.y+=p.vy;if(p.x<0)p.x=W;if(p.x>W)p.x=0;if(p.y<0)p.y=H;if(p.y>H)p.y=0;x.save();x.globalAlpha=p.a;x.fillStyle=p.col;x.beginPath();x.arc(p.x,p.y,p.r,0,Math.PI*2);x.fill();x.restore();});
                requestAnimationFrame(tick);
            }
            tick();
        })();

        function vrsСopy(btn,code){
            var ok=function(){
                var t=document.getElementById('vrs-toast');if(t){t.classList.add('show');setTimeout(function(){t.classList.remove('show');},2800);}
                if(btn){var o=btn.innerHTML;btn.style.color='#10b981';btn.style.borderColor='rgba(16,185,129,.55)';btn.innerHTML='✓ Tersalin!';setTimeout(function(){btn.innerHTML=o;btn.style.color='';btn.style.borderColor='';},2500);}
            };
            if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(code).then(ok).catch(function(){ok();});}
            else{var el=document.createElement('textarea');el.value=code;el.style.cssText='position:fixed;opacity:0';document.body.appendChild(el);el.select();try{document.execCommand('copy');}catch(e){}document.body.removeChild(el);ok();}
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale960ae7ad1b1ce9e3596e483505fadc9)): ?>
<?php $attributes = $__attributesOriginale960ae7ad1b1ce9e3596e483505fadc9; ?>
<?php unset($__attributesOriginale960ae7ad1b1ce9e3596e483505fadc9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale960ae7ad1b1ce9e3596e483505fadc9)): ?>
<?php $component = $__componentOriginale960ae7ad1b1ce9e3596e483505fadc9; ?>
<?php unset($__componentOriginale960ae7ad1b1ce9e3596e483505fadc9); ?>
<?php endif; ?></div>
<?php /**PATH /app/resources/views/filament/public/pages/vendor-registration-success.blade.php ENDPATH**/ ?>