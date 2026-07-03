<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Unified Business Hub
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">Tally</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Integration.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Achieve a single version of truth. We integrate <span class="normal-case">TallyPrime</span> with your CRM, ERP, and internal software for automated, zero-error data exchange across your entire organization.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#integration-scenarios" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Explore Connectivity</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="integration-scenarios" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Enterprise Synergy</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Seamless <span class="text-primary">Sync.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Break down departmental silos. Our integration services ensure that sales, procurement, and accounting teams work on the same real-time data.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php 
                $scenarios = [
                    'CRM Connectivity' => 'Sync customer leads, sales orders, and invoices between <span class="normal-case">TallyPrime</span> and platforms like Salesforce or Zoho CRM.',
                    'ERP Consolidation' => 'Bridge the gap between specialized manufacturing or HR ERPs and your core Tally accounting for unified reporting.',
                    'Payment Gateways' => 'Automate payment reconciliation by integrating Razorpay, PayU, or Bank APIs for instant "Paid" status updates.',
                    'E-commerce Bridges' => 'Automate high-volume order posting from Amazon, Shopify, and Magento directly into Tally sales vouchers.',
                    'HRMS & Payroll' => 'Connect your biometric attendance and HRMS tools to <span class="normal-case">TallyPrime</span> for error-free, automated salary processing.',
                    'Business Intelligence' => 'Utilize ODBC connectivity to push live Tally data into Power BI or Tableau for advanced visual analytics.'
                ];
                foreach($scenarios as $title => $desc): ?>
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4"><?php echo $title; ?></h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium"><?php echo $desc; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Synergy Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Integration <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Can <span class="normal-case">TallyPrime</span> sync data bidirectionally?' => 'Yes. Our integration allows data to flow both ways—for example, a sales order in CRM creates a voucher in Tally, and a payment in Tally updates the order status in CRM.',
                    'Will integration slow down my Tally performance?' => 'No. We use optimized API and ODBC protocols that run as lightweight background processes, ensuring no impact on your daily accounting speed.',
                    'Do you support custom-built software integration?' => 'Absolutely. We specialize in developing custom API bridges for proprietary software using Tally\'s robust REST and XML interfaces.',
                    'How do you handle data security during sync?' => 'We implement AES-256 bit encryption and secure Tally.NET authentication tokens to ensure your financial data is never exposed during transit.',
                    'Can we integrate multiple companies into one dashboard?' => 'Yes, our integration services can consolidate data from multiple Tally company files into a single CRM or BI tool for group-level visibility.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Business Intelligence</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Unified <br><span class="text-success text-left">Ecosystem.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Eliminate manual entry and data leakage. Organizations with integrated accounting report a **45% increase** in operational efficiency and zero data reconciliation errors.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Real-time Data Visibility', 'Zero Manual Entry', 'Automated Reconciliations', 'Cross-Platform Reporting'] as $point): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $point; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10">Connectivity Map</h4>
                        <div class="space-y-4 relative z-10">
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">CRM & Cloud</span>
                                <span class="text-success font-bold text-base">API Driven</span>
                            </div>
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">BI & Analytics</span>
                                <span class="text-white font-bold text-base">ODBC Bridge</span>
                            </div>
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Legacy ERP</span>
                                <span class="text-white font-bold text-base">XML Exchange</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Unify Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Systems.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Connect your business tools for a single version of the truth.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=integration" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Get Integration Quote</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


