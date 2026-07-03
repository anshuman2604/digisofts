<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Statutory Compliance Excellence
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">GST Solutions.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Simplify your GST compliance with <span class="normal-case">TallyPrime</span>. From e-invoicing to return filing, manage every aspect of GST accurately and effortlessly.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#compliance" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Ensure Compliance</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="compliance" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Error-Free Filing</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Complete <span class="text-primary">GST Suite.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    <span class="normal-case">TallyPrime</span> is designed to ensure you never miss a deadline or make a filing error. Experience a "Prevention, Detection, Correction" mechanism that keeps you audit-ready.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php 
                $gst_features = [
                    'E-Invoicing' => 'Generate e-invoices instantly and fetch IRN/QR codes directly from the IRP without leaving <span class="normal-case">TallyPrime</span>.',
                    'E-Way Bill' => 'Create and track e-way bills for goods movement with automatic threshold checks and direct portal integration.',
                    'GSTR Filing' => 'Prepare filing-ready returns for GSTR-1, GSTR-3B, and GSTR-4 with one-click data export to the GST portal.',
                    'ITC Reconciliation' => 'Easily reconcile your purchase data with GSTR-2A and 2B to ensure maximum and accurate Input Tax Credit claims.',
                    'Multi-GSTIN' => 'Manage multiple GST registrations across different states within a single company file for centralized control.',
                    'Error Detection' => 'Automatically identify and fix tax mismatches, incorrect GSTINs, or missing HSN codes before filing returns.'
                ];
                foreach($gst_features as $title => $desc): ?>
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4"><?php echo $title; ?></h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium"><?php echo $desc; ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center py-12 border-t border-slate-100">
                <div class="space-y-6">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Tax Engine</span>
                    <h3 class="text-3xl font-extrabold text-slate-900">Robust Compliance Controls</h3>
                    <p class="text-slate-500 text-xl leading-relaxed">
                        TallyPrime validates tax calculations dynamically based on transaction configurations, detecting mismatches instantly before filing GST returns.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Automatic calculation of state and central GST parameters
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Direct JSON export matching portal verification requirements
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center">
                    <div class="relative w-full max-w-md aspect-video bg-slate-950 rounded-3xl border border-slate-800 shadow-xl overflow-hidden flex items-center justify-center p-8">
                        <svg viewBox="0 0 240 135" class="w-full h-full text-primary" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="20" y="20" width="200" height="95" rx="10" stroke-width="3" fill="currentColor" class="fill-primary/5"/>
                            <rect x="50" y="45" width="140" height="45" rx="8" class="stroke-primary" fill="white" stroke-width="2"/>
                            <path d="M70 67 H170" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">GST Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Compliance <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Does <span class="normal-case">TallyPrime</span> support e-invoicing for all businesses?' => 'Yes, <span class="normal-case">TallyPrime</span> supports e-invoicing for all eligible businesses as per the government mandate, including direct integration with the IRP.',
                    'Can I manage multiple state branches in one Tally data?' => 'Absolutely. With <span class="normal-case">TallyPrime</span> 3.0 and above, you can manage multiple GSTINs (branches) within the same company for consolidated reporting.',
                    'How does Tally help in avoiding GST penalties?' => 'Tally\'s built-in "PDC" (Prevention, Detection, Correction) mechanism flags errors in real-time during data entry, ensuring your returns are always accurate.',
                    'Is it possible to file returns directly from Tally?' => 'While Tally prepares the JSON files for returns, you can use <span class="normal-case">TallyPrime</span>\'s direct integration to upload data and reconcile directly with the GST portal.',
                    'Do you provide support for GST audit?' => 'Yes, <span class="normal-case">TallyPrime</span> maintains a complete digital audit trail of all transactions, making it very easy for your auditors to verify data during GST audits.'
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

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Stay 100% <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Compliant.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Automate your GST workflow today.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=gst" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Get GST Consultation</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


