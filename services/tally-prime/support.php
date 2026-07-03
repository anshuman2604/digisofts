<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    24/7 Expert Assistance
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">DigiSoft</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Support.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Reliable, fast, and professional support for all your <span class="normal-case">TallyPrime</span> queries. We minimize downtime and keep your business running smoothly.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#channels" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Support Channels</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="channels" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">How We Help</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Always <span class="text-primary">Connected.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Choose the support method that works best for your team. Our certified engineers are ready to assist with software, data, and statutory queries.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500 text-center">
                    <div class="w-20 h-20 bg-primary/10 rounded-3xl flex items-center justify-center text-3xl mb-8 mx-auto group-hover:rotate-12 transition-transform">💻</div>
                    <h4 class="text-xl font-black text-slate-900 border-b border-primary/20 pb-4">Remote Support</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Instant resolution via secure screen-sharing tools like AnyDesk or TeamViewer for immediate software troubleshooting.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500 text-center">
                    <div class="w-20 h-20 bg-primary/10 rounded-3xl flex items-center justify-center text-3xl mb-8 mx-auto group-hover:rotate-12 transition-transform">🏢</div>
                    <h4 class="text-xl font-black text-slate-900 border-b border-primary/20 pb-4">On-Site Support</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Physical visits by certified engineers for complex networking, Tally Gateway Server setup, or hardware-related data issues.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500 text-center">
                    <div class="w-20 h-20 bg-primary/10 rounded-3xl flex items-center justify-center text-3xl mb-8 mx-auto group-hover:rotate-12 transition-transform">📞</div>
                    <h4 class="text-xl font-black text-slate-900 border-b border-primary/20 pb-4">Helpdesk</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Priority telephonic support for quick functional queries, report customizations, and GST filing assistance.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Support Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Troubleshooting <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'What is your standard response time for support queries?' => 'We offer an SLA-based response time. Critical issues are addressed within 2 hours, while general functional queries are resolved on the same day.',
                    'Can you help with data recovery if my Tally data is corrupted?' => 'Yes, our senior technical team specializes in data repair and recovery from various stages of corruption, though success depends on the severity of the damage.',
                    'Do you provide support for GST return filing errors?' => 'Absolutely. We assist in identifying and resolving "Uncertain Transactions" in your GST reports to ensure error-free filing on the portal.',
                    'Is remote support secure for my financial data?' => 'Yes, we use encrypted, password-protected remote tools. You maintain full control over the session and can terminate it at any time.',
                    'What are your support hours?' => 'Our standard helpdesk is available Monday through Saturday, from 9:00 AM to 7:00 PM. Priority support for AMC clients can be extended based on the plan.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Technical Expertise</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Comprehensive <br><span class="text-success text-left">Coverage.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Our support extends beyond simple bug fixes. We help you optimize your entire Tally ecosystem.
                    </p>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                        <?php foreach(['Data Corruption Repair', 'GST Return Filing Help', 'E-Invoicing Setup', 'Multi-Branch Sync Support', 'User Security Mgmt', 'Backup Strategy'] as $scope): ?>
                        <li class="flex items-center gap-4 text-white font-bold text-xs tracking-widest border-l-2 border-success pl-4">
                            <?php echo $scope; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                         <div class="absolute top-0 right-0 w-24 h-24 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                         <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 text-center">Response SLA</h4>
                         <div class="space-y-8 relative z-10">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Critical Issues</span>
                                <span class="text-success font-bold text-base">Under 2 Hours</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-400 text-sm font-black tracking-widest">General Queries</span>
                                <span class="text-white font-bold text-base">Same Day</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Availability</span>
                                <span class="text-white font-bold text-base">Mon - Sat (9am - 7pm)</span>
                            </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Need <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Help?</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Don't let technical hurdles slow down your business growth.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=support" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Get Support Now</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


