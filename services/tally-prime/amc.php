<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Business Continuity Assurance
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">AMC.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Ensure your <span class="normal-case">TallyPrime</span> is always updated, compliant, and running at peak performance with our professional Annual Maintenance Contract.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#benefits" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Explore Benefits</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="benefits" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Comprehensive Coverage</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Peace of <span class="text-primary">Mind.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Our AMC service is a proactive partnership designed to handle technical complexities, ensuring 100% software uptime and statutory compliance.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php 
                $benefits = [
                    'Regular Updates' => 'Instant access to all new product releases and feature enhancements, ensuring you always use the latest technology.',
                    'Statutory Compliance' => 'Stay ahead of GST changes with timely software updates for GSTR-1, 3B, and instant e-invoice/e-way bill generation.',
                    'Priority Support' => 'Fast-track access to senior engineers via remote assistance and a dedicated helpdesk for business-critical issues.',
                    'Data Health Checks' => 'Quarterly audits of your Tally data to ensure integrity, fix incremental errors, and prevent potential data corruption.',
                    'Connectivity Setup' => 'Expert assistance in configuring Tally.NET, remote browser access, and secure multi-branch data synchronization.',
                    'Operational Advisory' => 'Expert guidance on utilizing advanced Tally modules effectively to improve your department-wise productivity.'
                ];
                foreach($benefits as $title => $desc): ?>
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
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Contract Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">AMC Service <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'What is the difference between TSS and AMC?' => 'TSS (Tally Software Services) is the official Tally product subscription for updates and connected services. AMC is a service contract provided by Digisoft for priority technical support, data health checks, and on-site assistance.',
                    'Is the cost of TSS included in the AMC?' => 'AMC plans can be customized. We offer "All-Inclusive" plans that cover both your official TSS renewal and our expert support services.',
                    'How often do you perform data health checks?' => 'We typically perform a thorough data health audit once every quarter, or more frequently if your transaction volume is very high.',
                    'Do you provide on-site visits under AMC?' => 'Yes, our premium AMC plans include a defined number of on-site visits for training, server optimization, or complex data troubleshooting.',
                    'Can I renew my AMC if it has already expired?' => 'Yes, but we recommend continuous coverage to avoid data sync issues and to ensure you have the latest statutory patches during GST filing periods.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Technical Excellence</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Enhanced <br><span class="text-success text-left">Productivity.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        AMC ensures your <span class="normal-case">TallyPrime</span> ecosystem is fully optimized with connected services.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Auto Bank Reconciliation', 'WhatsApp Integration', 'E-Way Bill Generation', 'Daily Cloud Backups'] as $service): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $service; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                         <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                         <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10">Service Integrity</h4>
                         <p class="text-slate-400 text-xl font-bold leading-relaxed relative z-10">Our AMC isn't just a contract; it's a partnership to ensure your accounting system evolves with your business scale and changing laws.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Secure Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Uptime.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Renew your contract or start a new AMC today.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=amc" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Request Quote</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


