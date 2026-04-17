
<section id="tracking"
         class="relative py-24"
         style="background:linear-gradient(180deg,#0F172A 0%,#060D1A 50%,#0F172A 100%)"
         aria-label="Cek status registrasi vendor">

    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:700px;height:420px;background:radial-gradient(ellipse,rgba(245,158,11,0.08) 0%,transparent 72%);border-radius:9999px;"></div>
    </div>

    <div class="sgi-container relative z-10">
        <div class="flex flex-col lg:flex-row gap-14 items-center">
            <div class="lg:w-5/12 text-center lg:text-left">
                <div class="reveal flex justify-center lg:justify-start mb-4">
                    <span class="badge-amber">
                        <span class="w-2 h-2 rounded-full animate-pulse-amber" style="background:#F59E0B;display:inline-block" aria-hidden="true"></span>
                        <span data-id="Status Registrasi" data-en="Registration Status">Status Registrasi</span>
                    </span>
                </div>

                <h2 class="reveal stagger-1 section-title mb-6">
                    <span data-id="Cek Progres" data-en="Check Your">Check Your</span><br>
                    <span style="color:#F59E0B"
                          data-id="Registrasi Vendor" data-en="Vendor Registration">
                        Vendor Registration
                    </span>
                </h2>

                <p class="reveal stagger-2 mb-8"
                   style="color:#64748B;line-height:1.75;font-size:1rem">
                    <span data-id="Masukkan kode registrasi untuk melihat tahapan verifikasi secara real-time: dokumen diterima, review internal, hingga keputusan akhir."
                          data-en="Enter your registration code to monitor real-time verification stages: submission received, internal review, and final decision.">
                        Masukkan kode registrasi untuk melihat tahapan verifikasi secara real-time: dokumen diterima, review internal, hingga keputusan akhir.
                    </span>
                </p>

                <ul class="reveal stagger-3 space-y-4 list-none p-0 m-0 text-left">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        ['Validasi format kode otomatis', '#F59E0B'],
                        ['Status selalu sinkron dengan data registrasi', '#10B981'],
                        ['Riwayat tahapan verifikasi mudah dipahami', '#3B82F6'],
                        ['Bisa lanjut daftar baru kapan saja', '#8B5CF6'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$feat, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-7 h-7 rounded-lg shrink-0"
                             style="background:rgba(<?php echo e(match($color) { '#F59E0B' => '245,158,11', '#10B981' => '16,185,129', '#3B82F6' => '59,130,246', default => '139,92,246' }); ?>,0.12)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="<?php echo e($color); ?>" stroke-width="2.5" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium" style="color:#94A3B8"><?php echo e($feat); ?></span>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>

            <div class="lg:w-7/12 w-full reveal-right">
                <div class="tracking-card max-w-lg mx-auto">
                    <div class="p-5" style="border-bottom:1px solid rgba(51,65,85,0.5)">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full animate-pulse-amber" style="background:#F59E0B" aria-hidden="true"></div>
                                <span class="text-sm font-bold" style="color:#F1F5F9"
                                      data-id="Cek Status Registrasi" data-en="Check Registration Status">
                                    Cek Status Registrasi
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <div class="w-2.5 h-2.5 rounded-full" style="background:#334155" aria-hidden="true"></div>
                                <div class="w-2.5 h-2.5 rounded-full" style="background:#334155" aria-hidden="true"></div>
                                <div class="w-2.5 h-2.5 rounded-full" style="background:#F59E0B" aria-hidden="true"></div>
                            </div>
                        </div>

                        <form id="tracking-form" novalidate aria-label="Form cek status registrasi">
                            <div class="flex gap-2">
                                <label for="tracking-input" class="sr-only">Masukkan kode registrasi</label>
                                <input id="tracking-input"
                                       type="text"
                                       placeholder="Masukkan kode (contoh: SGI - VND 01 - ABC)"
                                       class="flex-1 px-4 py-3 text-sm rounded-xl transition-all duration-200"
                                       style="background:rgba(30,41,59,0.8);border:1px solid rgba(51,65,85,0.6);color:#F1F5F9;font-family:inherit;outline:none"
                                       onfocus="this.style.borderColor='rgba(245,158,11,0.5)'"
                                       onblur="this.style.borderColor='rgba(51,65,85,0.6)'"
                                       aria-required="true"
                                       autocomplete="off"/>
                                <button type="submit"
                                        class="btn-primary"
                                        style="padding:0.75rem 1.25rem;border-radius:10px"
                                        aria-label="Cek status registrasi">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"/>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    </svg>
                                </button>
                            </div>
                        </form>

                        <p class="text-xs mt-3" style="color:#475569"
                           data-id="Tips: salin kode registrasi dari halaman sukses atau email notifikasi SGI."
                           data-en="Tip: copy your registration code from the success page or SGI notification email.">
                            Tips: salin kode registrasi dari halaman sukses atau email notifikasi SGI.
                        </p>
                    </div>

                    <div class="p-5">
                            <div id="tracking-loader" class="hidden py-8 text-center"
                             role="status" aria-live="polite">
                               <div class="w-8 h-8 rounded-full animate-spin mx-auto"
                                 aria-hidden="true"
                                 style="border:2px solid rgba(51,65,85,0.5);border-top-color:#F59E0B;"></div>
                               <p class="text-sm mt-3" style="color:#475569"
                               data-id="Sedang mengambil status registrasi..."
                               data-en="Loading registration status...">
                                Sedang mengambil status registrasi...
                            </p>
                        </div>

                        <div id="tracking-error"
                             class="hidden py-4 px-4 rounded-xl text-sm"
                             style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.20);color:#F87171"
                             role="alert" aria-live="assertive">
                        </div>

                        <div id="tracking-result">
                            <div class="py-10 flex flex-col items-center justify-center gap-4 text-center">
                                <div class="flex items-center justify-center w-16 h-16 rounded-2xl"
                                     style="background:rgba(30,41,59,0.8);border:1px solid rgba(51,65,85,0.5)">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"/>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold" style="color:#475569"
                                       data-id="Masukkan kode registrasi"
                                       data-en="Enter your registration code">
                                        Masukkan kode registrasi
                                    </p>
                                    <p class="text-xs mt-1" style="color:#334155"
                                       data-id="untuk melihat progres pengajuan vendor Anda"
                                       data-en="to view your vendor registration progress">
                                        untuk melihat progres pengajuan vendor Anda
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 pb-5">
                        <div class="flex items-center justify-between pt-4"
                             style="border-top:1px solid rgba(51,65,85,0.4)">
                            <p class="text-xs" style="color:#334155">
                                <span data-id="Data status terhubung langsung ke sistem master vendor SGI"
                                      data-en="Status data is connected directly to SGI master vendor system">
                                    Data status terhubung langsung ke sistem master vendor SGI
                                </span>
                            </p>
                            <a href="/vendor-registration"
                               class="text-xs font-semibold"
                               style="color:#F59E0B;text-decoration:none"
                               data-id="Daftar baru →" data-en="New registration →">
                                Daftar baru →
                            </a>
                        </div>
                    </div>
                </div>

                <p class="text-center text-xs mt-4" style="color:#334155">
                    <span data-id="Ingin mempercepat proses?"
                          data-en="Want to accelerate your process?">
                        Ingin mempercepat proses?
                    </span>
                    <a href="/vendor-registration" style="color:#F59E0B;text-decoration:none"
                       data-id=" Lengkapi registrasi vendor sekarang"
                       data-en=" Complete your vendor registration now">
                        Lengkapi registrasi vendor sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>
<?php /**PATH /app/resources/views/landing/tracking-demo.blade.php ENDPATH**/ ?>