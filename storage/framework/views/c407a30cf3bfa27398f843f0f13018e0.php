
<footer class="relative pt-16 pb-8" style="background:#060D1A" aria-label="Footer">
    <div class="sgi-container">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10" style="border-bottom:1px solid rgba(51,65,85,0.45)">
            <div>
                <a href="<?php echo e(route('landing')); ?>" class="flex items-center gap-3 mb-4" aria-label="SGI home">
                    <div class="flex items-center justify-center w-9 h-9 rounded-xl"
                         style="background:linear-gradient(135deg,#F59E0B,#D97706)">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M3 10L10 3L17 10M5 8V16H15V8" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="7.5" y="11.5" width="5" height="4.5" rx="0.5" stroke="#0F172A" stroke-width="1.8"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-black leading-none" style="color:#F1F5F9">SGI</p>
                        <p class="text-xs" style="color:#64748B">Strategic Global Industri</p>
                    </div>
                </a>
                <p class="text-sm leading-relaxed" style="color:#64748B"
                   data-id="Mitra logistik strategis untuk pertumbuhan bisnis yang cepat, aman, dan terukur."
                   data-en="Strategic logistics partner for fast, secure, and measurable business growth.">
                    Strategic logistics partner for fast, secure, and measurable business growth.
                </p>
                <div class="mt-4 flex items-center gap-2">
                    <a class="social-link" href="#" aria-label="LinkedIn SGI">in</a>
                    <a class="social-link" href="#" aria-label="Instagram SGI">ig</a>
                    <a class="social-link" href="#" aria-label="YouTube SGI">yt</a>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold mb-4" style="color:#F1F5F9">Quick Links</h3>
                <div class="space-y-2">
                    <a href="#home" class="footer-link">Home</a><br>
                    <a href="#services" class="footer-link">Services</a><br>
                    <a href="#tracking" class="footer-link">Tracking Demo</a><br>
                    <a href="#testimonials" class="footer-link">Testimonials</a><br>
                    <a href="#contact" class="footer-link">Contact</a>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold mb-4" style="color:#F1F5F9">Public Access</h3>
                <div class="space-y-2">
                    <a href="/vendor-registration" class="footer-link">Vendor Registration</a><br>
                    <a href="/backoffice/login" class="footer-link">Backoffice Login</a><br>
                    <a href="<?php echo e(route('health')); ?>" class="footer-link">System Health</a>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold mb-4" style="color:#F1F5F9">Compliance</h3>
                <div class="space-y-2">
                    <p class="text-sm" style="color:#64748B">ISO 9001:2015</p>
                    <p class="text-sm" style="color:#64748B">IATA Certified Partner</p>
                    <p class="text-sm" style="color:#64748B">Customs Compliance Ready</p>
                </div>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs" style="color:#475569">&copy; <?php echo e(now()->year); ?> PT Strategic Global Industri. All rights reserved.</p>
            <p class="text-xs" style="color:#475569"
               data-id="Dibangun dengan standar keamanan enterprise"
               data-en="Built with enterprise security standards">
                Built with enterprise security standards
            </p>
        </div>
    </div>
</footer>
<?php /**PATH /app/resources/views/landing/footer.blade.php ENDPATH**/ ?>