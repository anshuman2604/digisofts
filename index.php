<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-12 md:pb-20 px-4 border-b border-gray-50">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.3]"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[120px] -mr-48 -mt-48 pointer-events-none"></div>
        
        <div class="container mx-auto relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-20">
                <div class="lg:w-3/5 text-center lg:text-left">
                    <div class="mb-10">
                        <!-- <span class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-primary/5 border border-primary/10 text-primary font-bold text-xs tracking-widest"> -->
                            <!-- <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-success"></span>
                            </span>
                            Certified Tally Solutions Partner
                        </span> -->
                    </div>
                    
                    <h1 class="text-4xl md:text-7xl lg:text-8xl font-extrabold text-slate-900 leading-[1.1] mb-8 tracking-tight">
                        Authorized <br> <span class="text-primary"><span class="normal-case">TallyPrime</span></span> <br> 
                        <span class="relative inline-block">
                            <span class="relative z-10 text-secondary">Partner.</span>
                            <span class="absolute bottom-2 left-0 w-full h-3 bg-secondary/10 -z-0"></span>
                        </span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-500 mb-12 leading-relaxed max-w-2xl mx-auto lg:mx-0 font-medium">
                        Helping businesses with authorized <span class="normal-case">TallyPrime</span> experts and fast, secure cloud hosting. We help you turn complex data into clear insights for your business.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                        <a href="/contact.php?type=demo" class="bg-primary text-white px-10 py-5 rounded-xl font-bold text-base tracking-widest hover:bg-primary-dark transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2 group">
                            Book Free Demo 
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                        <a href="tel:+919650531116" class="bg-white text-slate-900 border border-slate-200 px-10 py-5 rounded-xl font-bold text-lg tracking-widest hover:border-primary hover:text-primary transition-all flex items-center justify-center">Talk to an Expert</a>
                    </div>

                    
                    <div class="mt-20 pt-10 border-t border-slate-100 flex flex-wrap justify-center lg:justify-start gap-12" 
                          x-data="{ 
                            years: 0, 
                            installations: 0, 
                            startCount() {
                                let y = 0, i = 0;
                                let targetY = <?php echo $years_experience; ?>;
                                let targetI = <?php echo $installations_num; ?>;
                                let timer = setInterval(() => {
                                    if(y < targetY) y++;
                                    if(i < targetI) i += Math.ceil(targetI / 50);
                                    this.years = y;
                                    this.installations = Math.min(i, targetI);
                                    if(y >= targetY && i >= targetI) {
                                        this.installations = targetI;
                                        clearInterval(timer);
                                    }
                                }, 30);
                            }
                          }" x-intersect="startCount()">
                        <div class="space-y-2 group/stat">
                            <p class="text-3xl font-black text-slate-900 tracking-tighter" x-text="years + '+'"></p>
                            <p class="text-lg font-bold tracking-[0.2em] text-slate-400">Years of Experience</p>
                            <?php if (!empty($tally_link)): ?>
                            <a href="<?php echo $tally_link; ?>" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-gradient-to-r from-primary/10 to-primary/5 hover:from-primary/20 hover:to-primary/10 border border-primary/20 hover:border-primary/40 rounded-full transition-all duration-300 shadow-sm shadow-primary/5 hover:shadow-primary/10 hover:-translate-y-0.5 group">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                                </span>
                                <span class="text-[11px] font-black text-primary-dark tracking-wider uppercase group-hover:text-primary transition-colors"><?php echo $tally_rating; ?></span>
                                <svg class="w-3 h-3 text-primary opacity-70 group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <?php endif; ?>
                        </div>
                        <div class="space-y-2 group/stat">
                            <p class="text-3xl font-black text-slate-900 tracking-tighter" x-text="installations + '+'"></p>
                            <p class="text-lg font-bold tracking-[0.2em] text-slate-400">Successful Installations</p>
                            <?php if (!empty($google_link)): ?>
                            <a href="<?php echo $google_link; ?>" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-gradient-to-r from-amber-500/10 to-amber-500/5 hover:from-amber-500/20 hover:to-amber-500/10 border border-amber-500/20 hover:border-amber-500/40 rounded-full transition-all duration-300 shadow-sm shadow-amber-500/5 hover:shadow-amber-500/10 hover:-translate-y-0.5 group">
                                <span class="text-amber-500 animate-pulse text-xs leading-none">★</span>
                                <span class="text-[11px] font-black text-amber-700 tracking-wider uppercase group-hover:text-amber-600 transition-colors">Google: <?php echo $google_rating; ?>/5</span>
                                <svg class="w-3 h-3 text-amber-600 opacity-70 group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <?php endif; ?>
                        </div>
                        <div class="space-y-2">
                            <p class="text-3xl font-black text-success tracking-tighter">24/7</p>
                            <p class="text-lg font-bold tracking-[0.2em] text-slate-400">Expert Support</p>
                        </div>
                    </div>
                </div>

                
                <div class="lg:w-2/5 w-full relative">
                    <div class="relative z-10 bg-slate-900 rounded-[2.5rem] p-4 shadow-2xl border-8 border-slate-800 group overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
                        <img src="/assets/img/main-image.webp" 
                             srcset="/assets/img/main-image-sm.webp 480w, /assets/img/main-image.webp 964w" 
                             sizes="(max-width: 768px) 100vw, 480px" 
                             alt="Enterprise Dashboard" 
                             class="w-full h-auto rounded-2xl grayscale-[0.2] group-hover:grayscale-0" 
                             width="480" 
                             height="812" 
                             fetchpriority="high">
                    </div>
                    
                    <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-secondary/10 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-primary/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 bg-slate-50 overflow-hidden relative border-y border-slate-200/60">
        <div class="container mx-auto px-4 mb-6 text-center">
            <h2 class="text-sm font-black text-slate-500 tracking-[0.6em]">Trusted by Global Industry Leaders</h2>
        </div>
        <div class="flex overflow-hidden relative">
            <div class="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-slate-50 to-transparent z-10"></div>
            <div class="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-slate-50 to-transparent z-10"></div>
            <div class="flex animate-marquee whitespace-nowrap items-center py-4 gap-8 pr-8 md:gap-36 md:pr-36 shrink-0">
                <img src="/assets/img/navia_markets.webp" alt="Navia Markets Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/keynote_capitals.webp" alt="Keynote Capitals Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/alankit.webp" alt="Alankit Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/pnb_investment.webp" alt="PNB Investment Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/rk_global.webp" alt="R K Global Logo" class="h-12 md:h-20 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="356" height="200">
                <img src="/assets/img/exclusive_securities.webp" alt="Exclusive Securities Logo" class="h-10 md:h-16 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="284" height="160">
            </div>
            
            <div class="flex animate-marquee whitespace-nowrap items-center py-4 gap-8 pr-8 md:gap-36 md:pr-36 shrink-0" aria-hidden="true">
                <img src="/assets/img/navia_markets.webp" alt="Navia Markets Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/keynote_capitals.webp" alt="Keynote Capitals Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/alankit.webp" alt="Alankit Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/pnb_investment.webp" alt="PNB Investment Logo" class="h-8 md:h-12 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="213" height="120">
                <img src="/assets/img/rk_global.webp" alt="R K Global Logo" class="h-12 md:h-20 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="356" height="200">
                <img src="/assets/img/exclusive_securities.webp" alt="Exclusive Securities Logo" class="h-10 md:h-16 w-auto shrink-0 object-contain opacity-75 hover:opacity-100 transition-opacity cursor-default" loading="lazy" width="284" height="160">
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50/50">
        <div class="container mx-auto">
            <div data-animate="fade-up" class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight">Complete Tools for <br> <span class="text-primary">Business Automation.</span></h2>
                <p class="text-slate-500 text-xl md:text-xl font-medium leading-relaxed">Fast and secure digital tools built for modern accounting and finance.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div data-animate="fade-up" data-delay="200" class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-2xl hover:shadow-primary/10 group flex flex-col overflow-hidden relative">
                    <a href="/products/tallyprime-in-noida.php" class="absolute inset-0 z-30" aria-label="Explore TallyPrime in Noida"></a>
                    <div class="relative h-64 bg-slate-950 flex items-center justify-center p-8 overflow-hidden">
                        
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/10 via-transparent to-transparent opacity-60"></div>
                        
                        
                        <div class="relative z-10 w-full max-w-[220px] px-4 animate-[logoBreathe_4s_ease-in-out_infinite]">
                            
                            <div class="relative">
                                <img src="/assets/img/tally-logo-black.svg" alt="Official TallyPrime Logo" class="w-full h-auto relative z-10 brightness-0 invert">

                                
                                <div class="absolute inset-0 z-20 pointer-events-none overflow-hidden">
                                    <div class="absolute inset-0 animate-[lightSweep_4s_ease-in-out_infinite] bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full"></div>
                                </div>
                            </div>
                            
                            
                            <div class="absolute -inset-8 bg-primary/10 blur-3xl rounded-full opacity-60 animate-pulse -z-10"></div>
                        </div>

                        
                        <div class="absolute bottom-4 left-6 flex items-center gap-2">
                            <span class="w-1 h-1 rounded-full bg-success animate-ping"></span>
                            <span class="text-[7px] font-black text-white/30 tracking-[0.4em]">Engine Active</span>
                        </div>
                    </div>
                    <div class="p-10 flex-1 flex flex-col">
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-primary transition-colors"><span class="normal-case">TallyPrime</span></h3>
                        <p class="text-slate-500 text-xl leading-relaxed mb-10 font-medium">Modern accounting and inventory tools built to keep you compliant and help you grow.</p>
                        <div class="mt-auto">
                            <span class="inline-flex items-center text-primary font-bold text-sm tracking-widest gap-2 group/btn">Explore Integration <span class="w-6 h-6 rounded-full bg-primary/5 flex items-center justify-center group-hover/btn:bg-primary group-hover/btn:text-white transition-all">→</span></span>
                        </div>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="400" class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-2xl hover:shadow-primary/10 group flex flex-col overflow-hidden relative">
                    <a href="/products/digicloud-in-ghaziabad.php" class="absolute inset-0 z-30" aria-label="Explore DigiCloud Hosting"></a>
                    <div class="relative h-64 bg-primary flex items-center justify-center p-8 overflow-hidden">
                        <div class="absolute inset-0 bg-black/5 pattern-grid-lg opacity-40"></div>
                        <div class="relative z-10 flex flex-col items-center">
                            
                            <div class="w-32 h-32 bg-white/10 rounded-[2rem] border border-white/20 flex items-center justify-center backdrop-blur-xl shadow-2xl relative group-hover:rotate-[10deg]">
                                <span class="text-6xl filter drop-shadow-2xl">☁️</span>
                                
                                <div class="absolute -top-2 -right-2 w-10 h-10 bg-white rounded-xl shadow-lg flex items-center justify-center text-primary text-xl border border-primary/10 animate-float">💻</div>
                                <div class="absolute -bottom-2 -left-2 w-10 h-10 bg-white rounded-xl shadow-lg flex items-center justify-center text-primary text-xl border border-primary/10 animate-float" style="animation-delay: 1.5s;">📱</div>
                            </div>
                            <p class="mt-6 text-sm font-black text-white/60 tracking-[0.4em]">Enterprise Hosting</p>
                        </div>
                    </div>
                    <div class="p-10 flex-1 flex flex-col">
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-primary transition-colors">DigiCloud</h3>
                        <p class="text-slate-500 text-xl leading-relaxed mb-10 font-medium">Authorized <span class="normal-case">TallyPrime</span> on Cloud hosting. Secure cloud servers with 99.9% uptime and fast access from anywhere.</p>
                        <div class="mt-auto">
                            <span class="inline-flex items-center text-primary font-bold text-sm tracking-widest gap-2 group/btn">Explore Hosting <span class="w-6 h-6 rounded-full bg-primary/5 flex items-center justify-center group-hover/btn:bg-primary group-hover/btn:text-white transition-all">→</span></span>
                        </div>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="600" class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-2xl hover:shadow-primary/10 group flex flex-col overflow-hidden relative">
                    <a href="/products/sharepro-in-faridabad.php" class="absolute inset-0 z-30" aria-label="Explore SharePro"></a>
                    <div class="relative h-64 bg-slate-100 flex items-center justify-center p-8 overflow-hidden">
                        <div class="absolute inset-0 bg-success/5 pattern-grid-lg opacity-40"></div>
                        <div class="relative flex flex-col items-center justify-center">
                            <img src="/assets/img/StanSoft-logo.webp" alt="StanSoft Logo" class="h-20 w-auto object-contain animate-float group-hover:scale-110 transition-transform duration-500" loading="lazy">
                        </div>
                    </div>
                    <div class="p-10 flex-1 flex flex-col">
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-primary transition-colors">SharePro</h3>
                        <p class="text-slate-500 text-xl leading-relaxed mb-10 font-medium">Comprehensive backoffice management system for Stockbrokers, Commodity Brokers, Depository Participants (DP), and Portfolio Managers (PMS).</p>
                        <div class="mt-auto">
                            <span class="inline-flex items-center text-primary font-bold text-sm tracking-widest gap-2 group/btn">Explore Solutions <span class="w-6 h-6 rounded-full bg-primary/5 flex items-center justify-center group-hover/btn:bg-primary group-hover/btn:text-white transition-all">→</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16 md:py-28 px-4 bg-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.2]"></div>
        <div class="container mx-auto relative z-10">
            <div data-animate="fade-up" class="text-center max-w-3xl mx-auto mb-16 md:mb-24">
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight tracking-tight text-center">Industries We <span class="text-primary">Serve.</span></h2>
                <p class="text-slate-500 text-xl md:text-xl font-medium leading-relaxed">Specialized accounting implementation and Tally solutions built for your industry vertical.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php 
                $industries = [
                    [
                        'name' => 'Manufacturing',
                        'desc' => 'Track raw materials, bills of materials (BOM), manage production stages, and handle stock journals.',
                        'color' => 'primary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21H3V8l6-4v4l6-4v4l6-4v17z" /><path stroke-linecap="round" stroke-linejoin="round" d="M7 14h2v3H7v-3zm6 0h2v3h-2v-3z" /></svg>'
                    ],
                    [
                        'name' => 'Distribution & Wholesale',
                        'desc' => 'Manage multiple godowns, set up batch-wise inventory tracking, and streamline bulk invoicing.',
                        'color' => 'secondary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-14L4 7m8 4v10M4 7v10l8 4" /></svg>'
                    ],
                    [
                        'name' => 'Retail & Point of Sale',
                        'desc' => 'Speed up billing with barcode scanners, manage multi-counter sales, and track daily cash drawers.',
                        'color' => 'success',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>'
                    ],
                    [
                        'name' => 'CA & Audit Firms',
                        'desc' => 'Simplify compliance audits, export clean tax returns, and collaborate with multi-user access.',
                        'color' => 'primary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M12 6v14m0 0H9m3 0h3M4 17a4 4 0 014-4h0a4 4 0 014 4m8 0a4 4 0 01-4-4h0a4 4 0 01-4 4" /></svg>'
                    ],
                    [
                        'name' => 'Pharmaceuticals & Health',
                        'desc' => 'Track batches, monitor batch expiry dates, and remain fully compliant with drug regulations.',
                        'color' => 'secondary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.436 4.564a9 9 0 10-12.728 12.728 9 9 0 0012.728-12.728zm0 0L6.708 17.292M14 8.5h.01M10 12.5h.01" /></svg>'
                    ],
                    [
                        'name' => 'Engineering & Build',
                        'desc' => 'Track cost centers, manage project budgets, monitor stage-wise expenses, and audit project profitability.',
                        'color' => 'success',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><circle cx="12" cy="12" r="3" /></svg>'
                    ],
                    [
                        'name' => 'Agro & Food Processing',
                        'desc' => 'Handle seasonal crop inventory, configure unit conversions, and manage local market invoicing.',
                        'color' => 'primary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19c0-6 3-9 7-10-4 1-6 4-7 10zm0 0c0-6-3-9-7-10 4 1 6 4 7 10zm0 0v2" /></svg>'
                    ],
                    [
                        'name' => 'Logistics & Transport',
                        'desc' => 'Manage fleet maintenance expenses, track fuel logs, and generate clean shipping manifests.',
                        'color' => 'secondary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm11 0a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M5 17H3V5a2 2 0 012-2h9v12m0 0H9m5 0h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V17H17" /></svg>'
                    ],
                    [
                        'name' => 'Hospitality & Hotels',
                        'desc' => 'Track kitchen inventory, handle guest room billing, and audit banquet bookings easily.',
                        'color' => 'success',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v2m9-10h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293H8.414a1 1 0 01-.707-.293L5.293 12.7a1 1 0 00-.707-.293H2M12 4a8 8 0 00-8 8h16a8 8 0 00-8-8z" /></svg>'
                    ],
                    [
                        'name' => 'Real Estate & Builders',
                        'desc' => 'Track building materials purchase, audit contractor billing, and manage unit booking installments.',
                        'color' => 'primary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>'
                    ],
                    [
                        'name' => 'Education & Academies',
                        'desc' => 'Track student fee collections, manage staff payroll, and generate institute-wide balance sheets.',
                        'color' => 'secondary',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.22" /></svg>'
                    ],
                    [
                        'name' => 'SME & Trading Retail',
                        'desc' => 'Optimize small business accounting, track outstanding payments, and automate payment reminders.',
                        'color' => 'success',
                        'icon' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>'
                    ]
                ];

                $themeClasses = [
                    'primary' => [
                        'bg' => 'bg-primary/5',
                        'text' => 'text-primary',
                        'hoverBorder' => 'hover:border-primary/40',
                        'hoverShadow' => 'hover:shadow-primary/5',
                    ],
                    'secondary' => [
                        'bg' => 'bg-secondary/5',
                        'text' => 'text-secondary',
                        'hoverBorder' => 'hover:border-secondary/40',
                        'hoverShadow' => 'hover:shadow-secondary/5',
                    ],
                    'success' => [
                        'bg' => 'bg-success/5',
                        'text' => 'text-success',
                        'hoverBorder' => 'hover:border-success/40',
                        'hoverShadow' => 'hover:shadow-success/5',
                    ],
                ];

                foreach($industries as $ind): 
                    $classes = $themeClasses[$ind['color']];
                ?>
                <div data-animate="fade-up" class="p-8 bg-slate-50/60 rounded-3xl border border-slate-200/60 <?php echo $classes['hoverBorder']; ?> <?php echo $classes['hoverShadow']; ?> hover:bg-white transition-all duration-300 group hover:-translate-y-1 flex flex-col justify-between min-h-[260px]">
                    <div>
                        <div class="w-12 h-12 rounded-2xl <?php echo $classes['bg']; ?> <?php echo $classes['text']; ?> flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <?php echo $ind['icon']; ?>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-primary transition-colors"><?php echo $ind['name']; ?></h3>
                        <p class="text-slate-500 text-base font-semibold leading-relaxed"><?php echo $ind['desc']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white border-y border-slate-100">
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
                <div data-animate="fade-up" class="lg:w-1/2">
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-12 md:mb-16 leading-tight tracking-tight">Our Simple <br> <span class="text-primary">Setup</span> <br> Process.</h2>
                    <div class="space-y-12 md:space-y-16 relative">
                        <div class="absolute left-6 top-0 bottom-0 w-px bg-slate-100 hidden md:block"></div>
                        
                        <div class="flex gap-6 md:gap-8 relative z-10 group">
                            <div class="shrink-0 w-12 h-12 rounded-lg bg-primary text-white flex items-center justify-center font-black text-base shadow-xl shadow-primary/20 group-hover:scale-110 transition-transform">01</div>
                            <div>
                                <h3 class="text-xl md:text-2xl font-black text-primary tracking-[0.05em] mb-3">1. Understanding Your Needs</h3>
                                <p class="text-slate-500 text-xl leading-relaxed font-medium">We analyze your work to ensure the software matches your exact business needs and goals.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 md:gap-8 relative z-10 group">
                            <div class="shrink-0 w-12 h-12 rounded-lg bg-secondary text-white flex items-center justify-center font-black text-base shadow-xl shadow-secondary/20 group-hover:scale-110 transition-transform">02</div>
                            <div>
                                <h3 class="text-xl md:text-2xl font-black text-secondary tracking-[0.05em] mb-3">2. Expert Setup</h3>
                                <p class="text-slate-500 text-xl leading-relaxed font-medium">We move your data safely and optimize your servers with our Tally-certified experts.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 md:gap-8 relative z-10 group">
                            <div class="shrink-0 w-12 h-12 rounded-lg bg-success text-white flex items-center justify-center font-black text-base shadow-xl shadow-success/20 group-hover:scale-110 transition-transform">03</div>
                            <div>
                                <h3 class="text-xl md:text-2xl font-black text-success tracking-[0.05em] mb-3">3. Ongoing Support</h3>
                                <p class="text-slate-500 text-xl leading-relaxed font-medium">We provide full team training and priority support to help your business succeed and grow.</p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div data-animate="slide-right" data-delay="500" class="lg:w-1/2 w-full">
                    <div class="grid grid-cols-2 gap-4 md:gap-6">
                        <!-- Box 1: Years of Experience — Animated Clock -->
                        <div class="bg-slate-900 rounded-2xl p-6 md:p-10 flex flex-col justify-between aspect-square border border-slate-800 shadow-2xl relative group overflow-hidden">
                            <div class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity"></div>
                            <!-- Animated clock with working rotating hands -->
                            <div class="absolute top-2 right-2 md:top-4 md:right-4 w-28 h-28 md:w-36 md:h-36 pointer-events-none opacity-40 group-hover:opacity-55 transition-opacity duration-500">
                                <svg viewBox="0 0 100 100" class="w-full h-full">
                                    <style>
                                        @keyframes rotateHour { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
                                        @keyframes rotateMinute { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
                                        .clock-hour { animation: rotateHour 40s linear infinite; transform-origin: 50px 50px; }
                                        .clock-minute { animation: rotateMinute 6s linear infinite; transform-origin: 50px 50px; }
                                    </style>
                                    <!-- Outer ring -->
                                    <circle cx="50" cy="50" r="47" fill="none" stroke="white" stroke-width="1" opacity="0.25"/>
                                    <!-- Inner ring -->
                                    <circle cx="50" cy="50" r="44" fill="none" stroke="white" stroke-width="0.5" opacity="0.15"/>
                                    <!-- Major marks (12, 3, 6, 9) -->
                                    <rect x="48.5" y="5" width="3" height="10" rx="1.5" fill="white" opacity="0.8"/>
                                    <rect x="48.5" y="85" width="3" height="10" rx="1.5" fill="white" opacity="0.8"/>
                                    <rect x="85" y="48.5" width="10" height="3" rx="1.5" fill="white" opacity="0.8"/>
                                    <rect x="5" y="48.5" width="10" height="3" rx="1.5" fill="white" opacity="0.8"/>
                                    <!-- Minor marks -->
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(30,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(60,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(120,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(150,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(210,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(240,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(300,50,50)"/>
                                    <rect x="49.25" y="7" width="1.5" height="5" rx="0.75" fill="white" opacity="0.3" transform="rotate(330,50,50)"/>
                                    <!-- Hour hand -->
                                    <rect class="clock-hour" x="48.5" y="24" width="3" height="28" rx="1.5" fill="white" opacity="0.8"/>
                                    <!-- Minute hand -->
                                    <rect class="clock-minute" x="49" y="14" width="2" height="38" rx="1" fill="white" opacity="0.55"/>
                                    <!-- Center cap -->
                                    <circle cx="50" cy="50" r="4" fill="white" opacity="0.7"/>
                                    <circle cx="50" cy="50" r="2" fill="#0f172a" opacity="0.8"/>
                                </svg>
                            </div>
                            <div class="relative z-10">
                                <p class="text-3xl sm:text-5xl font-black text-white tracking-tighter mb-2"><?php echo $years_experience; ?>+</p>
                                <p class="text-sm md:text-sm font-bold text-primary tracking-[0.2em] md:tracking-[0.4em]">Years of Experience</p>
                            </div>
                        </div>

                        <!-- Box 2: Success Projects — Animated Bar Chart -->
                        <div class="bg-white rounded-2xl p-6 md:p-10 flex flex-col justify-between aspect-square border border-slate-100 shadow-xl shadow-slate-200/40 relative group overflow-hidden">
                            <!-- Animated rising bar chart -->
                            <div class="absolute bottom-12 right-4 md:bottom-16 md:right-6 flex items-end gap-2 md:gap-3 h-20 md:h-28 pointer-events-none opacity-15 group-hover:opacity-25 transition-opacity duration-500">
                                <div class="w-3 md:w-4 bg-secondary/80 rounded-t-sm animate-bar-rise-1" style="height:30%"></div>
                                <div class="w-3 md:w-4 bg-secondary rounded-t-sm animate-bar-rise-2" style="height:50%"></div>
                                <div class="w-3 md:w-4 bg-secondary/80 rounded-t-sm animate-bar-rise-3" style="height:40%"></div>
                                <div class="w-3 md:w-4 bg-secondary rounded-t-sm animate-bar-rise-1" style="height:60%;animation-delay:1.2s"></div>
                                <div class="w-3 md:w-4 bg-secondary/80 rounded-t-sm animate-bar-rise-2" style="height:45%;animation-delay:0.6s"></div>
                            </div>
                            <!-- Upward trend arrow -->
                            <div class="absolute top-4 right-4 md:top-6 md:right-6 pointer-events-none opacity-10 group-hover:opacity-20 transition-opacity duration-500">
                                <svg class="w-10 h-10 md:w-14 md:h-14 text-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                                    <polyline points="17 6 23 6 23 12"/>
                                </svg>
                            </div>
                            <div class="relative z-10"></div>
                            <div class="relative z-10">
                                <p class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tighter mb-2">2000+</p>
                                <p class="text-sm md:text-sm font-bold text-secondary tracking-[0.2em] md:tracking-[0.4em]">Success Projects</p>
                            </div>
                        </div>

                        <!-- Box 3: Support Center — Animated Headset + Chat Bubbles -->
                        <div class="bg-white rounded-2xl p-6 md:p-10 flex flex-col justify-between aspect-square border border-slate-100 shadow-xl shadow-slate-200/40 relative group overflow-hidden">
                            <!-- Large headset icon -->
                            <div class="absolute top-3 right-3 md:top-5 md:right-5 w-16 h-16 md:w-24 md:h-24 pointer-events-none opacity-[0.12] group-hover:opacity-20 transition-opacity duration-500">
                                <svg viewBox="0 0 24 24" class="w-full h-full text-success" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3" />
                                </svg>
                            </div>
                            <!-- Animated floating chat bubbles -->
                            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                                <!-- Chat bubble 1 -->
                                <div class="absolute bottom-16 right-6 md:bottom-20 md:right-8 opacity-[0.15] group-hover:opacity-25 transition-opacity duration-500 animate-float">
                                    <svg width="40" height="32" viewBox="0 0 40 32" class="text-success">
                                        <rect x="0" y="0" width="40" height="26" rx="8" fill="currentColor"/>
                                        <polygon points="10,26 16,32 18,26" fill="currentColor"/>
                                        <line x1="10" y1="9" x2="30" y2="9" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                                        <line x1="10" y1="15" x2="24" y2="15" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                                    </svg>
                                </div>
                                <!-- Chat bubble 2 (smaller, delayed) -->
                                <div class="absolute bottom-8 right-16 md:bottom-10 md:right-20 opacity-[0.1] group-hover:opacity-[0.18] transition-opacity duration-500" style="animation:float 5s ease-in-out infinite 1.5s">
                                    <svg width="30" height="24" viewBox="0 0 30 24" class="text-success">
                                        <rect x="0" y="0" width="30" height="19" rx="6" fill="currentColor"/>
                                        <polygon points="20,19 24,24 26,19" fill="currentColor"/>
                                        <line x1="7" y1="7" x2="23" y2="7" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                                        <line x1="7" y1="12" x2="18" y2="12" stroke="white" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
                                    </svg>
                                </div>
                            </div>
                            <!-- Live indicator dot -->
                            <div class="absolute top-4 right-4 md:top-6 md:right-6 flex items-center gap-2 pointer-events-none">
                                <span class="relative flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success/40"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-success/60"></span>
                                </span>
                                <span class="text-[10px] font-bold text-success/50 tracking-widest">LIVE</span>
                            </div>
                            <div class="relative z-10"></div>
                            <div class="relative z-10">
                                <p class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tighter mb-2">Active</p>
                                <p class="text-sm md:text-sm font-bold text-success tracking-[0.2em] md:tracking-[0.4em]">Support Center</p>
                            </div>
                        </div>

                        <!-- Box 4: Tally Expert Partner — Animated Tally Logo -->
                        <div class="bg-primary rounded-2xl p-6 md:p-10 flex flex-col justify-between aspect-square shadow-2xl shadow-primary/20 relative group overflow-hidden">
                            <!-- Animated Tally logo in background -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-28 h-28 md:w-36 md:h-36 opacity-[0.15] group-hover:opacity-[0.25] transition-opacity duration-500 animate-float" style="animation-duration:6s">
                                    <img src="assets/img/tally-logo-black.svg" alt="" class="w-full h-full object-contain brightness-0 invert" />
                                </div>
                            </div>
                            <div class="relative z-10"></div>
                            <div class="relative z-10">
                                <p class="text-3xl sm:text-4xl font-black text-white tracking-tighter mb-2"><span class="normal-case">Tally</span></p>
                                <p class="text-sm md:text-sm font-bold text-white/60 tracking-[0.2em] md:tracking-[0.4em]">Expert Partner</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 bg-slate-50/50">
        <div class="container mx-auto">
            <div class="max-w-3xl mx-auto text-center mb-24">
                <h2 data-animate="fade-up" class="text-3xl md:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">What Our Clients Say.</h2>
                <div class="w-12 h-1 bg-primary mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <?php 
                require_once 'includes/review_fetcher.php';
                $reviews = get_google_reviews();
                $delays = [200, 400, 600];
                $colors = ['bg-primary', 'bg-secondary', 'bg-success'];
                foreach ($reviews as $index => $review):
                    $delay = $delays[$index % 3];
                    $color = $colors[$index % 3];
                ?>
                <div data-animate="fade-up" data-delay="<?php echo $delay; ?>" class="p-12 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-xl flex flex-col">
                    <p class="text-slate-600 text-xl leading-relaxed mb-12 font-medium">"<?php echo htmlspecialchars($review['text']); ?>"</p>
                    <div class="flex items-center gap-5 mt-auto pt-8 border-t border-slate-50">
                        <div class="w-12 h-12 <?php echo $color; ?> text-white rounded-lg flex items-center justify-center font-bold text-lg"><?php echo htmlspecialchars($review['author_initial'] ?? substr($review['author_name'], 0, 1)); ?></div>
                        <div>
                            <p class="font-black text-slate-900 text-lg tracking-widest"><?php echo htmlspecialchars($review['author_name']); ?></p>
                            <p class="text-lg font-bold text-slate-400 tracking-tighter mt-1"><?php echo htmlspecialchars($review['company']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-20">
                <h2 data-animate="fade-up" class="text-3xl md:text-5xl font-black text-slate-900 mb-4 tracking-tight">Common Questions</h2>
                <p class="text-slate-600 text-xl tracking-[0.3em] font-bold">Frequently Asked Questions</p>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <div x-cloak data-animate="fade-up" data-delay="200" class="border border-slate-100 rounded-xl overflow-hidden" :class="active === 1 ? 'border-primary/20 bg-slate-50/50' : ''">
                    <button @click="active === 1 ? active = null : active = 1" class="w-full flex justify-between items-center p-8 text-left focus-visible:ring-2 focus-visible:ring-primary/50 outline-none group">
                        <span class="text-lg md:text-lg font-bold text-slate-900 group-hover:text-primary transition-colors">Which software versions do you provide?</span>
                        <span class="text-2xl text-slate-300 transition-transform duration-500" :class="active === 1 ? 'rotate-[225deg] text-primary' : ''">+</span>
                    </button>
                    <div x-show="active === 1" x-collapse><div class="px-8 pb-8 text-slate-500 text-xl leading-relaxed font-medium">We provide <span class="normal-case">TallyPrime</span> Silver, Gold, Server, and specialized cloud editions tailored to your organizational scale.</div></div>
                </div>
                <div x-cloak data-animate="fade-up" data-delay="400" class="border border-slate-100 rounded-xl overflow-hidden" :class="active === 2 ? 'border-primary/20 bg-slate-50/50' : ''">
                    <button @click="active === 2 ? active = null : active = 2" class="w-full flex justify-between items-center p-8 text-left focus-visible:ring-2 focus-visible:ring-primary/50 outline-none group">
                        <span class="text-lg md:text-lg font-bold text-slate-900 group-hover:text-primary transition-colors">Is our business data secure on the cloud?</span>
                        <span class="text-2xl text-slate-300 transition-transform duration-500" :class="active === 2 ? 'rotate-[225deg] text-primary' : ''">+</span>
                    </button>
                    <div x-show="active === 2" x-collapse><div class="px-8 pb-8 text-slate-500 text-xl leading-relaxed font-medium">Yes. Our cloud solutions utilize data centers with bank-grade encryption and automated multi-point backups.</div></div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.05]"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-in" class="max-w-4xl mx-auto">
                <h2 class="text-4xl md:text-7xl font-extrabold text-white mb-10 leading-tight tracking-tight">Scale with <span class="text-primary">Confidence.</span></h2>
                <p class="text-xl md:text-2xl text-slate-400 mb-16 font-medium leading-relaxed">Join 2000+ organizations leveraging Digisoft’s authorized engineering excellence.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="/contact.php" class="bg-primary text-white px-12 py-6 rounded-xl font-bold text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 group">
                        Get Started 
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                    <a href="https://helpdesk.digisofts.com/login.php" class="bg-transparent text-white border border-white/20 px-12 py-6 rounded-xl font-bold text-lg hover:bg-white hover:text-slate-900 transition-all backdrop-blur-sm">Technical Support</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

