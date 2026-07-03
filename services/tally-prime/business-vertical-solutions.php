<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Domain-Specific Accounting
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">Business</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Verticals.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Beyond standard ERP. We deploy industry-hardened <span class="normal-case">TallyPrime</span> modules designed for the unique operational complexities of Manufacturing, Pharma, Retail, and Distribution.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#verticals" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Explore Industry Modules</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="verticals" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Expertise Redefined</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Tailored <span class="text-primary">Workflows.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Generic software won't scale with specialized businesses. Our vertical solutions bridge the gap with deep-integrated modules built on the <span class="normal-case">TallyPrime</span> engine.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-24">
                
                <div class="p-6 md:p-12 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-2xl font-black text-slate-900 mb-6 border-b border-primary/20 pb-4">Manufacturing</h4>
                    <ul class="space-y-4 mb-8">
                        <?php foreach(['Multi-level BOM (Bill of Materials)', 'Job Costing & Profitability Tracking', 'Material Requirement Planning (MRP)', 'Production & Waste Journals'] as $f): ?>
                        <li class="flex items-center gap-3 text-slate-600 text-xl font-bold tracking-tight">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span><?php echo $f; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Complete visibility from raw material procurement to finished goods inventory.</p>
                </div>
                
                <div class="p-6 md:p-12 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-2xl font-black text-slate-900 mb-6 border-b border-primary/20 pb-4">Pharma & Healthcare</h4>
                    <ul class="space-y-4 mb-8">
                        <?php foreach(['FEFO (First Expired, First Out) Logic', 'Batch-wise Stock with Expiry Tracking', 'Drug License Compliance Management', 'PTR & PTS Pricing Structures'] as $f): ?>
                        <li class="flex items-center gap-3 text-slate-600 text-xl font-bold tracking-tight">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span><?php echo $f; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Ensuring 100% regulatory compliance and efficient shelf-life management.</p>
                </div>
                
                <div class="p-6 md:p-12 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-2xl font-black text-slate-900 mb-6 border-b border-primary/20 pb-4">Retail & POS</h4>
                    <ul class="space-y-4 mb-8">
                        <?php foreach(['High-speed Barcode POS Billing', 'Multi-mode Payments (Cash/Card/UPI)', 'Customer Loyalty & Discount Schemes', 'Multi-store Data Synchronization'] as $f): ?>
                        <li class="flex items-center gap-3 text-slate-600 text-xl font-bold tracking-tight">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span><?php echo $f; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Optimized for high-volume counter operations and centralized inventory control.</p>
                </div>
                
                <div class="p-6 md:p-12 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-2xl font-black text-slate-900 mb-6 border-b border-primary/20 pb-4">Distribution</h4>
                    <ul class="space-y-4 mb-8">
                        <?php foreach(['Reorder Level Alerts & Automation', 'Godown/Warehouse Bin Management', 'Route-wise Salesman Tracking', 'Bulk Order & Price List Mgmt'] as $f): ?>
                        <li class="flex items-center gap-3 text-slate-600 text-xl font-bold tracking-tight">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span><?php echo $f; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Streamlining complex logistics and high-frequency order fulfillment cycles.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Vertical Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Specialized <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Do these solutions require a separate Tally license?' => 'No, these are vertical-specific customizations and add-ons built on top of your existing <span class="normal-case">TallyPrime</span> Silver or Gold license.',
                    'Can we mix features from different verticals?' => 'Absolutely. We can create a hybrid solution—for example, combining Manufacturing BOMs with a Retail POS counter for a factory-outlet business model.',
                    'How do you handle industry-specific updates?' => 'We follow <span class="normal-case">TallyPrime</span>\'s standard SDK guidelines, ensuring that our vertical modules remain compatible with future software releases and statutory updates.',
                    'Is training provided for industry-specific modules?' => 'Yes, our implementation includes deep-dive training on the specialized workflows of your vertical, ensuring your staff is 100% proficient.',
                    'Can I see a demo for my specific industry?' => 'Yes, we have pre-configured demo environments for over 15 business verticals. Contact us to schedule a personalized walkthrough.'
                ];
                $idx = 1;
                foreach($faqs as $q => $a): ?>
                <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-500 bg-white" :class="active === <?php echo $idx; ?> ? 'border-primary/20 shadow-lg' : ''">
                    <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" class="w-full flex justify-between items-center p-6 sm:p-8 text-left outline-none group">
                        <span class="text-lg font-bold text-slate-900 group-hover:text-primary transition-colors"><?php echo $idx . '. ' . $q; ?></span>
                        <span class="text-xl text-slate-300 transition-transform duration-500" :class="active === <?php echo $idx; ?> ? 'rotate-[225deg] text-primary' : ''">+</span>
                    </button>
                    <div x-show="active === <?php echo $idx; ?>" x-collapse><div class="px-8 pb-8 text-slate-500 text-xl leading-relaxed font-medium border-l-4 border-primary ml-8"><?php echo $a; ?></div></div>
                </div>
                <?php $idx++; endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 opacity-30 pattern-grid-lg"></div>
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-24 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Global Standards</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Built for your <br><span class="text-success text-left">Vertical.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Don't settle for generic accounting. Our vertical solutions are tested across thousands of deployments, ensuring you get a robust, future-proof ERP experience.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Real-time WIP Tracking', 'FEFO Compliance', 'Barcode Integrated Billing', 'Automated Reordering'] as $point): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $point; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10">Industry Capability Map</h4>
                        <div class="space-y-4 relative z-10">
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Manufacturing</span>
                                <span class="text-success font-bold text-base">Full BOM/MRP</span>
                            </div>
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Pharma</span>
                                <span class="text-white font-bold text-base">Expiry Mgmt</span>
                            </div>
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Retail</span>
                                <span class="text-white font-bold text-base">Barcode POS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Empower Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Vertical.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Get a solution built for your specific industry.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=vertical" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Request Industry Free Demo</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


