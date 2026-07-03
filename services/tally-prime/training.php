<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Professional Skill Development
                </span>

                <h1 class="text-2xl sm:text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-3xl sm:text-5xl md:text-9xl">Training.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Empower your team with expert-led <span class="normal-case">TallyPrime</span> training. From basic accounting to advanced GST compliance, we bridge the gap between software and productivity.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#modules" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Explore Modules</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="modules" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Expert Learning Paths</h2>
                <h3 class="text-2xl sm:text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Comprehensive <span class="text-primary">Curriculum.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Our training programs are designed to cover every aspect of business management, ensuring your staff is proficient in all key modules from Day 1.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php 
                $modules = [
                    'Accounting & Invoicing' => 'Master the art of recording transactions and generating professional, GST-compliant invoices with multi-currency support.',
                    'Inventory Management' => 'Learn to organize stock groups, manage multiple godowns, batch tracking with expiry dates, and stock aging analysis.',
                    'GST & Compliance' => 'Deep dive into GST setup, filing GSTR-1/3B, auto-reconciliation, and generating e-invoices directly from the software.',
                    'Business Reporting' => 'Understand how to access and customize 400+ insightful reports, utilizing the "Go To" feature for instant data discovery.',
                    'Banking & Cash Flow' => 'Training on auto bank reconciliation for 145+ banks, cheque management, and secure e-payment integrations.',
                    'Payroll Management' => 'Manage employee records, process error-free salaries, and handle statutory compliance like PF, ESI, and PT.'
                ];
                foreach($modules as $title => $desc): ?>
                <div class="p-6 md:p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4"><?php echo $title; ?></h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium"><?php echo $desc; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 opacity-30 pattern-grid-lg"></div>
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-24 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Strategic Advantage</span>
                    <h2 class="text-2xl sm:text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Why Professional <br><span class="text-success text-left">Training?</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Software is only as powerful as the person using it. Our training ensures you maximize your investment in <span class="normal-case">TallyPrime</span> by unlocking 100% of its capabilities.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Reduced Human Errors', 'Faster Daily Operations', '100% Statutory Compliance', 'Optimized Audit Readiness'] as $benefit): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $benefit; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 text-center relative z-10">Training Formats</h4>
                        <div class="space-y-4 relative z-10">
                            <div class="p-6 bg-white/5 rounded-2xl border border-white/10 hover:border-success/30 transition-all">
                                <h5 class="text-success font-black text-base tracking-widest mb-2">On-Site Training</h5>
                                <p class="text-slate-400 text-xl font-bold tracking-tight">Personalized training at your office premises tailored to your industry workflows.</p>
                            </div>
                            <div class="p-6 bg-white/5 rounded-2xl border border-white/10 hover:border-success/30 transition-all">
                                <h5 class="text-success font-black text-base tracking-widest mb-2">Online Virtual Classes</h5>
                                <p class="text-slate-400 text-xl font-bold tracking-tight">Interactive remote sessions led by certified experts, perfect for remote teams.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Learning Queries</h2>
                <h3 class="text-2xl sm:text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Training <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'How long does a complete <span class="normal-case">TallyPrime</span> training course take?' => 'Basic training typically takes 5-7 days, while advanced modules including GST and Payroll can extend up to 15 days depending on the team size.',
                    'Do you provide certificates after training?' => 'Yes, we provide official completion certificates that validate your team\'s proficiency in the specific modules covered.',
                    'Is the training customized for my specific industry?' => 'Absolutely. We analyze your business type (Retail, Manufacturing, etc.) and tailor the curriculum to your daily operational scenarios.',
                    'Can we schedule training for weekends or after office hours?' => 'Yes, we offer flexible scheduling options to ensure your daily business operations are not disrupted.',
                    'Do you provide training on the latest <span class="normal-case">TallyPrime</span> releases?' => 'Yes, our curriculum is always updated with the latest releases, including new features like Dashboards, WhatsApp integration, and TallyDrive.'
                ];
                $idx = 1;
                foreach($faqs as $q => $a): ?>
                <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-500 bg-white" :class="active === <?php echo $idx; ?> ? 'border-primary/20 shadow-lg' : ''">
                    <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" class="w-full flex justify-between items-center p-6 sm:p-6 sm:p-8 text-left outline-none group">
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
            <h2 data-animate="fade-in" class="text-2xl sm:text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Ready to <br><span class="text-primary text-3xl sm:text-3xl sm:text-5xl md:text-9xl">Learn?</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Take the first step towards <span class="normal-case">TallyPrime</span> mastery today.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=training" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Book Training Session</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


