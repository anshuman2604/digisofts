<header class="bg-white border-b border-slate-100 sticky top-0 z-[100] w-full" x-data="{ mobileMenuOpen: false }">
    <div class="container mx-auto px-4 md:px-8 xl:px-12">
        <nav class="flex justify-between items-center h-20 md:h-28">
            
            <a href="/" class="flex items-center shrink-0 relative z-[120] transition-transform hover:scale-[1.02]">
                <img src="/assets/img/digi-logo-208x52.webp" alt="Digisoft Services" class="h-10 md:h-12 xl:h-14 w-auto" width="208" height="52">
            </a>

            <!-- Desktop Menu -->
            <div class="hidden xl:flex items-center xl:space-x-6 2xl:space-x-12">
                <a href="/" class="text-sm 2xl:text-base font-bold tracking-[0.15em] text-slate-900 hover:text-primary transition-colors">Home</a>
                <a href="/about-us.php" class="text-sm 2xl:text-base font-bold tracking-[0.15em] text-slate-900 hover:text-primary transition-colors">About Us</a>
                <a href="/updates.php" class="text-sm 2xl:text-base font-bold tracking-[0.15em] text-slate-900 hover:text-primary transition-colors">Updates</a>
                
                <!-- Products Menu -->
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="text-sm 2xl:text-base font-bold tracking-[0.15em] text-slate-900 group-hover:text-primary flex items-center gap-1 h-20 md:h-28 focus-visible:ring-2 focus-visible:ring-primary/50 outline-none border-b-2 border-transparent group-hover:border-primary transition-all duration-300">
                        Products
                        <svg class="w-3 h-3 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="absolute top-full -left-10 w-[380px] max-h-[calc(100vh-140px)] overflow-y-auto custom-scrollbar bg-white border border-slate-100 shadow-2xl rounded-2xl p-6 z-[130] flex flex-col gap-4">
                        <!-- SharePro -->
                        <div>
                            <div class="space-y-3">
                                <a href="/products/sharepro-in-faridabad.php" class="block text-base font-bold text-slate-600 hover:text-primary hover:translate-x-1 transition-all">SharePro</a>
                            </div>
                        </div>
                        <!-- TallyPrime -->
                        <div>
                            <div class="space-y-3">
                                <a href="/products/tallyprime-in-noida.php" class="block text-base font-bold text-slate-600 hover:text-primary hover:translate-x-1 transition-all"><span class="normal-case">TallyPrime</span></a>
                                <div class="pl-4 border-l border-slate-200 space-y-2">
                                    <a href="/products/tallyprime-silver-in-vaishali.php" class="block text-sm font-bold text-slate-500 hover:text-primary transition-all">├─ TallyPrime Silver</a>
                                    <a href="/products/tallyprime-gold-in-indirapuram.php" class="block text-sm font-bold text-slate-500 hover:text-primary transition-all">├─ TallyPrime Gold</a>
                                    <a href="/products/tallyprime-server-in-gurugram.php" class="block text-sm font-bold text-slate-500 hover:text-primary transition-all">├─ TallyPrime Server</a>
                                    <a href="/products/tss-in-delhi.php" class="block text-sm font-bold text-slate-500 hover:text-primary transition-all">└─ Tally Software Services (TSS)</a>
                                </div>
                            </div>
                        </div>
                        <!-- DigiCloud Services -->
                        <div>
                            <div class="space-y-3">
                                <a href="/products/digicloud-in-ghaziabad.php" class="block text-base font-bold text-slate-600 hover:text-primary hover:translate-x-1 transition-all">DigiCloud Services</a>
                                <div class="pl-4 border-l border-slate-200 space-y-2">
                                    <a href="/products/tallyprime-on-cloud-in-greater-noida.php" class="block text-sm font-bold text-slate-500 hover:text-primary transition-all">├─ TallyPrime on Cloud</a>
                                    <a href="/products/sharepro-on-cloud-in-delhi-NCR.php" class="block text-sm font-bold text-slate-500 hover:text-primary transition-all">└─ SharePro on Cloud</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Services Menu -->
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="text-sm 2xl:text-base font-bold tracking-[0.15em] text-slate-900 group-hover:text-primary flex items-center gap-1 h-20 md:h-28 focus-visible:ring-2 focus-visible:ring-primary/50 outline-none border-b-2 border-transparent group-hover:border-primary transition-all duration-300">
                        Services
                        <svg class="w-3 h-3 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="absolute top-full -right-[100px] w-[640px] max-h-[calc(100vh-140px)] bg-white border border-slate-100 shadow-[0_40px_100px_rgba(0,0,0,0.1)] rounded-2xl p-10 overflow-y-auto custom-scrollbar z-[130]">
                        <!-- TallyPrime Services -->
                        <div class="grid grid-cols-2 gap-x-12 gap-y-4">
                            <div class="col-span-2 border-b border-slate-50 pb-3 mb-2"><h4 class="text-xs font-black text-slate-400 tracking-[0.4em]">Accounting & ERP Services</h4></div>
                            <a href="/services/tally-prime/installation.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1"><span class="normal-case">TallyPrime</span> Installation</a>
                            <a href="/services/tally-prime/training.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1"><span class="normal-case">TallyPrime</span> Training</a>
                            <a href="/services/tally-prime/implementation.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1"><span class="normal-case">TallyPrime</span> Implementation</a>
                            <a href="/services/tally-prime/support.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1"><span class="normal-case">DigiSoft</span> Support</a>
                            <a href="/services/tally-prime/amc.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1"><span class="normal-case">TallyPrime</span> AMC</a>
                            <a href="/products/tallyprime-on-cloud-in-greater-noida.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1"><span class="normal-case">TallyPrime</span> on Cloud</a>
                            <a href="/services/tally-prime/migration.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Data Migration</a>
                            <a href="/services/tally-prime/sync.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Data Synchronization</a>
                            <a href="/services/tally-prime/invoice-customization.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Invoice Customization</a>
                            <a href="/services/tally-prime/integration.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Integration Services</a>
                            <a href="/services/tally-prime/api-integration.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Tally API Integration</a>
                            <a href="/services/tally-prime/excel-import.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Excel to Tally Import</a>
                            <a href="/services/tally-prime/ecommerce-integration.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">E-commerce Integration</a>
                            <a href="/services/tally-prime/gst-solutions.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">GST Solutions</a>
                            <a href="/services/tally-prime/business-vertical-solutions.php" class="text-base font-bold text-slate-600 hover:text-primary transition hover:translate-x-1">Business Vertical Solutions</a>
                        </div>
                    </div>
                </div>

                <!-- Solutions Menu -->
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="text-sm 2xl:text-base font-bold tracking-[0.15em] text-slate-900 group-hover:text-primary flex items-center gap-1 h-20 md:h-28 focus-visible:ring-2 focus-visible:ring-primary/50 outline-none border-b-2 border-transparent group-hover:border-primary transition-all duration-300">
                        Solutions
                        <svg class="w-3 h-3 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-transition class="absolute top-full left-0 w-64 bg-white border border-slate-100 shadow-2xl rounded-2xl py-6 z-[130]">
                        <a href="/solutions/manufacturing.php" class="block px-8 py-3 text-base font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition">Manufacturing</a>
                        <a href="/solutions/retail.php" class="block px-8 py-3 text-base font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition">Retail Sector</a>
                        <a href="/solutions/trading.php" class="block px-8 py-3 text-base font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition">Trading Operations</a>
                        <a href="/solutions/distribution.php" class="block px-8 py-3 text-base font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition">Distribution Networks</a>
                        <a href="/solutions/accounting-firms.php" class="block px-8 py-3 text-base font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition">Accounting Firms</a>
                        <a href="/solutions/sme.php" class="block px-8 py-3 text-base font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition">SME Scale Solutions</a>
                    </div>
                </div>
                <a href="/contact.php" class="bg-primary text-white px-6 py-3.5 rounded-xl font-bold text-xs tracking-widest hover:bg-primary-dark transition-all shadow-xl shadow-primary/20">Contact Us</a>
            </div>

            <!-- Mobile Burger Trigger -->
            <button @click="mobileMenuOpen = true" class="xl:hidden p-3 text-slate-900 bg-slate-50 rounded-xl" aria-label="Open Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </nav>
    </div>

    
    <template x-teleport="body">
        <div x-show="mobileMenuOpen" style="display: none;" class="fixed inset-0 z-[200] xl:hidden">
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="absolute inset-0 bg-slate-900/80 backdrop-blur-md" @click="mobileMenuOpen = false"></div>
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-400 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" class="absolute inset-y-0 right-0 w-full max-w-[320px] bg-white shadow-2xl flex flex-col">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white sticky top-0 z-10">
                    <img src="/assets/img/digi-logo-208x52.webp" alt="Digisoft" class="h-8 w-auto" width="208" height="52">
                    <button @click="mobileMenuOpen = false" class="p-3 text-slate-400 hover:text-slate-900 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <div class="flex-1 overflow-y-auto px-8 py-8" x-data="{ active: null }">
                    <div class="space-y-2">
                        <a href="/" class="block py-4 text-lg font-black text-slate-900 tracking-widest border-b border-slate-50">Home</a>
                        <a href="/about-us.php" class="block py-4 text-lg font-black text-slate-900 tracking-widest border-b border-slate-50">About Us</a>
                        <a href="/updates.php" class="block py-4 text-lg font-black text-slate-900 tracking-widest border-b border-slate-50">Updates</a>
                        
                        
                        <div class="border-b border-slate-50">
                            <button @click="active === 'products' ? active = null : active = 'products'" class="w-full flex justify-between items-center py-4 text-lg font-black text-slate-900 tracking-widest focus-visible:ring-2 focus-visible:ring-primary/50 outline-none">Products <svg class="w-4 h-4 transition-transform duration-300" :class="active === 'products' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg></button>
                            <div x-show="active === 'products'" x-collapse class="bg-slate-50 rounded-xl p-5 mb-4 space-y-5">
                                <!-- SharePro -->
                                <div>
                                    <a href="/products/sharepro-in-faridabad.php" class="block text-lg font-bold text-slate-600">SharePro</a>
                                </div>
                                <!-- TallyPrime -->
                                <div>
                                    <a href="/products/tallyprime-in-noida.php" class="block text-lg font-bold text-slate-600"><span class="normal-case">TallyPrime</span></a>
                                    <div class="pl-4 border-l border-slate-200 space-y-2 mt-2">
                                        <a href="/products/tallyprime-silver-in-vaishali.php" class="block text-base font-bold text-slate-500">├─ TallyPrime Silver</a>
                                        <a href="/products/tallyprime-gold-in-indirapuram.php" class="block text-base font-bold text-slate-500">├─ TallyPrime Gold</a>
                                        <a href="/products/tallyprime-server-in-gurugram.php" class="block text-base font-bold text-slate-500">├─ TallyPrime Server</a>
                                        <a href="/products/tss-in-delhi.php" class="block text-base font-bold text-slate-500">└─ Tally Software Services (TSS)</a>
                                    </div>
                                </div>
                                <!-- DigiCloud Services -->
                                <div>
                                    <a href="/products/digicloud-in-ghaziabad.php" class="block text-lg font-bold text-slate-600">DigiCloud Services</a>
                                    <div class="pl-4 border-l border-slate-200 mt-2 space-y-2">
                                        <a href="/products/tallyprime-on-cloud-in-greater-noida.php" class="block text-base font-bold text-slate-500">├─ TallyPrime on Cloud</a>
                                        <a href="/products/sharepro-on-cloud-in-delhi-NCR.php" class="block text-base font-bold text-slate-500">└─ SharePro on Cloud</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="border-b border-slate-50">
                            <button @click="active === 'services' ? active = null : active = 'services'" class="w-full flex justify-between items-center py-4 text-lg font-black text-slate-900 tracking-widest focus-visible:ring-2 focus-visible:ring-primary/50 outline-none">Services <svg class="w-4 h-4 transition-transform duration-300" :class="active === 'services' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg></button>
                            <div x-show="active === 'services'" x-collapse class="bg-slate-50 rounded-xl p-5 mb-4 space-y-3">
                                <a href="/services/tally-prime/installation.php" class="block text-base font-bold text-slate-500">Installation</a>
                                <a href="/services/tally-prime/training.php" class="block text-base font-bold text-slate-500">Training</a>
                                <a href="/services/tally-prime/implementation.php" class="block text-base font-bold text-slate-500">Implementation</a>
                                <a href="/services/tally-prime/support.php" class="block text-base font-bold text-slate-500">Support</a>
                                <a href="/services/tally-prime/amc.php" class="block text-base font-bold text-slate-500">AMC Services</a>
                                <a href="/products/tallyprime-on-cloud-in-greater-noida.php" class="block text-base font-bold text-slate-500">Cloud Hosting</a>
                                <a href="/services/tally-prime/migration.php" class="block text-base font-bold text-slate-500">Data Migration</a>
                                <a href="/services/tally-prime/sync.php" class="block text-base font-bold text-slate-500">Data Sync</a>
                                <a href="/services/tally-prime/invoice-customization.php" class="block text-base font-bold text-slate-500">Invoice Customization</a>
                                <a href="/services/tally-prime/integration.php" class="block text-base font-bold text-slate-500">Integration Services</a>
                                <a href="/services/tally-prime/api-integration.php" class="block text-base font-bold text-slate-500">API Integration</a>
                                <a href="/services/tally-prime/excel-import.php" class="block text-base font-bold text-slate-500">Excel Import</a>
                                <a href="/services/tally-prime/ecommerce-integration.php" class="block text-base font-bold text-slate-500">E-commerce Sync</a>
                                <a href="/services/tally-prime/gst-solutions.php" class="block text-base font-bold text-slate-500">GST Solutions</a>
                                <a href="/services/tally-prime/business-vertical-solutions.php" class="block text-base font-bold text-slate-500">Vertical Solutions</a>
                            </div>
                        </div>

                        
                        <div class="border-b border-slate-50">
                            <button @click="active === 'solutions' ? active = null : active = 'solutions'" class="w-full flex justify-between items-center py-4 text-lg font-black text-slate-900 tracking-widest focus-visible:ring-2 focus-visible:ring-primary/50 outline-none">Solutions <svg class="w-4 h-4 transition-transform duration-300" :class="active === 'solutions' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg></button>
                            <div x-show="active === 'solutions'" x-collapse class="bg-slate-50 rounded-xl p-5 mb-4 space-y-3">
                                <a href="/solutions/manufacturing.php" class="block text-lg font-bold text-slate-600">Manufacturing</a>
                                <a href="/solutions/retail.php" class="block text-lg font-bold text-slate-600">Retail Sector</a>
                                <a href="/solutions/trading.php" class="block text-lg font-bold text-slate-600">Trading Operations</a>
                                <a href="/solutions/distribution.php" class="block text-lg font-bold text-slate-600">Distribution Networks</a>
                                <a href="/solutions/accounting-firms.php" class="block text-lg font-bold text-slate-600">Accounting Firms</a>
                                <a href="/solutions/sme.php" class="block text-lg font-bold text-slate-600">SME Solutions</a>
                                <a href="/solutions/multi-location.php" class="block text-lg font-bold text-slate-600">Multi-Location Business</a>
                            </div>
                        </div>
                    </div>
                    <div class="mt-12">
                        <a href="/contact.php" class="block w-full bg-primary text-white text-center py-5 rounded-xl font-bold text-base tracking-widest shadow-xl shadow-primary/20 transition-transform active:scale-95">Connect Now</a>
                    </div>
                </div>
            </div>
        </div>
    </template>
</header>

