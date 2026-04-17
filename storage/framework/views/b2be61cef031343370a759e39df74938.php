
<header id="sgi-navbar" class="navbar-nav" role="banner">
    <div class="sgi-container">
        <nav class="flex items-center justify-between gap-4" aria-label="Main navigation">

            
            <a href="<?php echo e(route('landing')); ?>" aria-label="PT Strategic Global Industri — Home" class="flex items-center gap-3 shrink-0">
                <div class="relative flex items-center justify-center w-9 h-9 rounded-xl shrink-0"
                     style="background:linear-gradient(135deg,#F59E0B,#D97706);box-shadow:0 0 20px rgba(245,158,11,0.3)">
                    
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M3 10L10 3L17 10M5 8V16H15V8" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="7.5" y="11.5" width="5" height="4.5" rx="0.5" stroke="#0F172A" stroke-width="1.8"/>
                    </svg>
                </div>
                <div class="leading-none">
                    <span class="block text-base font-black tracking-tight" style="color:#F1F5F9;letter-spacing:-0.03em">SGI</span>
                    <span class="block text-xs font-medium" style="color:#475569;letter-spacing:0.02em">Logistics</span>
                </div>
            </a>

            
            <ul class="hidden lg:flex items-center gap-1 list-none m-0 p-0" role="list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                    ['#home',       'Home',       'Beranda'],
                    ['#tracking',   'Registration Status',   'Cek Status Registrasi'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $en, $id]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e($href); ?>"
                       class="nav-link"
                       data-en="<?php echo e($en); ?>"
                       data-id="<?php echo e($id); ?>"><?php echo e($en); ?></a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>

            
            <div class="flex items-center gap-3">

                
                <div class="hidden md:flex items-center gap-0.5 rounded-lg p-0.5" style="background:rgba(30,41,59,0.6);border:1px solid rgba(51,65,85,0.5)">
                    <button class="lang-btn active" data-lang-btn="ID" aria-label="Switch to Indonesian">ID</button>
                    <button class="lang-btn" data-lang-btn="EN" aria-label="Switch to English">EN</button>
                </div>

                
                <a href="/vendor-registration"
                   class="btn-ghost hidden md:inline-flex"
                   aria-label="Daftar vendor baru SGI">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <line x1="19" y1="8" x2="19" y2="14"/>
                        <line x1="22" y1="11" x2="16" y2="11"/>
                    </svg>
                    <span data-id="Daftar Vendor" data-en="Vendor Registration">Daftar Vendor</span>
                </a>

                
                <a href="#tracking"
                   class="btn-primary hidden sm:inline-flex"
                   id="nav-cta"
                   aria-label="Lompat ke cek status registrasi">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <span data-id="Cek Status Registrasi" data-en="Check Registration Status">Cek Status Registrasi</span>
                </a>

                
                <button id="mobile-menu-btn"
                        class="lg:hidden flex items-center justify-center w-9 h-9 rounded-lg"
                        style="background:rgba(30,41,59,0.6);border:1px solid rgba(51,65,85,0.5)"
                        aria-label="Open navigation menu"
                        aria-expanded="false"
                        aria-controls="mobile-menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>
        </nav>
    </div>
</header>


<div id="mobile-menu" class="mobile-menu" role="dialog" aria-label="Mobile navigation" aria-modal="true">
    
    <button id="mobile-menu-close"
            class="absolute top-5 right-5 flex items-center justify-center w-10 h-10 rounded-xl"
            style="background:rgba(30,41,59,0.6);border:1px solid rgba(51,65,85,0.5)"
            aria-label="Close navigation menu">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </button>

    
    <div class="flex items-center gap-3 mb-8">
        <div class="flex items-center justify-center w-9 h-9 rounded-xl shrink-0"
             style="background:linear-gradient(135deg,#F59E0B,#D97706)">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M3 10L10 3L17 10M5 8V16H15V8" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="7.5" y="11.5" width="5" height="4.5" rx="0.5" stroke="#0F172A" stroke-width="1.8"/>
            </svg>
        </div>
        <span class="text-lg font-black tracking-tight" style="color:#F1F5F9">SGI Logistics</span>
    </div>

    
    <nav aria-label="Mobile navigation">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['#home',       'Home',      'Beranda'],
            ['#tracking',   'Registration Status',  'Cek Status Registrasi'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $en, $id]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e($href); ?>" class="mobile-nav-link" data-id="<?php echo e($id); ?>" data-en="<?php echo e($en); ?>"><?php echo e($en); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </nav>

    
    <div class="mt-auto pt-8 space-y-3">
        
        <div class="flex items-center gap-2 mb-4">
            <span class="text-xs font-medium" style="color:#475569">Language:</span>
            <div class="flex items-center gap-0.5 rounded-lg p-0.5" style="background:rgba(30,41,59,0.6);border:1px solid rgba(51,65,85,0.5)">
                <button class="lang-btn active" data-lang-btn="ID">ID</button>
                <button class="lang-btn" data-lang-btn="EN">EN</button>
            </div>
        </div>

        <a href="#tracking" class="btn-primary w-full justify-center">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Cek Status Registrasi
        </a>
        <a href="/vendor-registration" class="btn-secondary w-full justify-center">
            Daftar Vendor Baru
        </a>
    </div>
</div>
<?php /**PATH /app/resources/views/landing/navbar.blade.php ENDPATH**/ ?>