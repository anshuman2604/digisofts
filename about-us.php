<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-20 md:pt-32 pb-16 md:pb-24 px-4 bg-slate-50 border-b border-slate-100">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.3]"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[120px] -mr-48 -mt-48 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-secondary/5 rounded-full blur-[100px] -ml-24 -mb-24 pointer-events-none"></div>
        
        <div class="container mx-auto relative z-10 text-center">
            <h1 class="text-4xl md:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-8 tracking-tight max-w-4xl mx-auto">
                About Us
            </h1>
            
            <p class="text-lg md:text-2xl text-primary mb-0 leading-relaxed max-w-4xl mx-auto font-extrabold">
                Delhi NCR's most trusted TallyPrime Partner <?php echo $years_experience; ?> years, <?php echo $successful_installations; ?> businesses, and counting.
            </p>
        </div>
    </section>

    
    <section class="py-16 md:py-28 px-4 bg-white relative">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-start">
                
                <div data-animate="fade-up" class="space-y-8">
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Company Overview
                    </h2>
                    <div class="space-y-6 text-slate-800 text-lg md:text-xl font-semibold leading-relaxed">
                        <p>
                            Digisoft Services is a Noida based Certified TallyPrime Partner with over <?php echo $years_experience; ?> years of experience serving businesses across Delhi NCR. We specialise in TallyPrime licensing, cloud deployment, data migration, and business automation, helping companies of every size run their accounts with clarity and confidence.
                        </p>
                        <p>
                            From single user SMEs to multi branch enterprises, we have implemented TallyPrime for <?php echo $successful_installations; ?> clients across manufacturing, retail, trading, and professional services. Our commitment is not just to sell software, it is to make sure your business gets the most out of it, every day.
                        </p>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="200" class="bg-slate-50 p-10 md:p-16 rounded-[2.5rem] border border-slate-200 shadow-xl relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-primary/5 rounded-full blur-3xl"></div>
                    <div class="relative z-10 space-y-8">
                        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            Our Credentials
                        </h2>
                        <div class="space-y-6 text-slate-800 text-lg md:text-xl font-semibold leading-relaxed">
                            <p>
                                Digisoft Services holds Certified TallyPrime Partner status awarded directly by Tally Solutions Pvt. Ltd. Our team of certified consultants is trained in implementation, customisation, and cloud infrastructure, ensuring every deployment meets TallyPrime's highest standards.
                            </p>
                        </div>
                        
                        <div class="border-t border-slate-200 pt-8 mt-8">
                            <p class="text-slate-950 font-black text-lg mb-4">We are here to help you:</p>
                            <ul class="space-y-4">
                                <?php 
                                $helps = [
                                    "Buy and install TallyPrime",
                                    "Move your data from older systems",
                                    "Access TallyPrime securely from anywhere via cloud",
                                    "Create custom reports and templates",
                                    "Automate manual tasks to save time"
                                ];
                                foreach($helps as $help):
                                ?>
                                <li class="flex items-start gap-3 text-slate-850 text-lg font-bold">
                                    <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span><?php echo $help; ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16 md:py-28 px-4 bg-slate-50 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.2]"></div>
        <div class="container mx-auto max-w-6xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-start">
                
                <div class="lg:col-span-4" data-animate="fade-up">
                    <span class="inline-flex items-center gap-2 text-xs font-black text-primary tracking-[0.2em] uppercase mb-4">
                        Pillars of Growth
                    </span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        About Our Organization
                    </h2>
                    <div class="w-16 h-1 bg-primary mt-6"></div>
                </div>

                
                <div class="lg:col-span-8 space-y-12" data-animate="fade-up" data-delay="150">
                    
                    <div class="space-y-4">
                        <h3 class="text-2xl md:text-3xl font-black text-primary tracking-wide uppercase block">Our Vision</h3>
                        <p class="text-slate-800 text-lg md:text-xl font-semibold leading-relaxed">
                            To be the most trusted technology partner for businesses. We want to help companies move from basic systems to smart, modern, and automatic workflows.
                        </p>
                    </div>
                    
                    <div class="border-t border-slate-205"></div>

                    
                    <div class="space-y-4">
                        <h3 class="text-2xl md:text-3xl font-black text-secondary tracking-wide uppercase block">Our Mission</h3>
                        <p class="text-slate-800 text-lg md:text-xl font-semibold leading-relaxed">
                            To make business operations simple, reliable, and secure. We focus on giving our clients clear insights and smooth tools to work with confidence every day.
                        </p>
                    </div>

                    <div class="border-t border-slate-205"></div>

                    
                    <div class="space-y-4">
                        <h3 class="text-2xl md:text-3xl font-black text-success tracking-wide uppercase block">Our Values</h3>
                        <p class="text-slate-800 text-lg md:text-xl font-semibold leading-relaxed">
                            We believe accounting software should reduce stress, not create it. That is why every client gets a dedicated consultant, not a helpdesk ticket number.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16 md:py-28 px-4 bg-slate-50 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.2]"></div>
        <div class="container mx-auto relative z-10">
            <div data-animate="fade-up" class="text-center max-w-3xl mx-auto mb-16 md:mb-24">
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    What We Do: Business Automation
                </h2>
                <p class="text-slate-800 text-lg md:text-xl font-bold mt-6">
                    At Digisoft Services, we provide a complete range of solutions that help businesses modernize their accounting and operational systems.
                </p>
                <p class="text-slate-600 text-base font-semibold mt-2">
                    Our Core Offerings Include:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12">
                
                
                <div data-animate="fade-up" class="bg-white border border-slate-200 p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1 space-y-6 flex flex-col justify-between group">
                    <div class="space-y-6">
                        <div class="w-14 h-14 bg-primary/5 border border-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">TallyPrime Solutions</h3>
                        <p class="text-slate-950 font-black text-sm uppercase tracking-wider">We help businesses with:</p>
                        <ul class="space-y-3.5 text-slate-700 text-lg font-bold">
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>TallyPrime licensing</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Implementation and setup</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Data migration</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>User onboarding</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>System configuration</span>
                            </li>
                        </ul>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="150" class="bg-white border border-slate-200 p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1 space-y-6 flex flex-col justify-between group">
                    <div class="space-y-6">
                        <div class="w-14 h-14 bg-secondary/5 border border-secondary/10 rounded-2xl flex items-center justify-center text-secondary group-hover:bg-secondary group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">TallyPrime Customization</h3>
                        <p class="text-slate-950 font-black text-sm uppercase tracking-wider">We design and deliver customized solutions for businesses that need:</p>
                        <ul class="space-y-3.5 text-slate-700 text-lg font-bold">
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0 mt-2.5"></span>
                                <span>Specialized reports</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0 mt-2.5"></span>
                                <span>Custom invoice formats</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0 mt-2.5"></span>
                                <span>Workflow automation</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0 mt-2.5"></span>
                                <span>Process-specific enhancements</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0 mt-2.5"></span>
                                <span>Operational efficiency tools</span>
                            </li>
                        </ul>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="300" class="bg-white border border-slate-200 p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1 space-y-6 flex flex-col justify-between group">
                    <div class="space-y-6">
                        <div class="w-14 h-14 bg-success/5 border border-success/10 rounded-2xl flex items-center justify-center text-success group-hover:bg-success group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">TallyPrime on Cloud</h3>
                        <p class="text-slate-950 font-black text-sm uppercase tracking-wider">We enable secure, reliable, and anywhere-access accounting access through cloud-based TallyPrime deployment. This allows businesses to:</p>
                        <ul class="space-y-3.5 text-slate-700 text-lg font-bold">
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-success shrink-0 mt-2.5"></span>
                                <span>Access TallyPrime remotely,</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-success shrink-0 mt-2.5"></span>
                                <span>Collaborate across locations,</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-success shrink-0 mt-2.5"></span>
                                <span>Improve business continuity,</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-success shrink-0 mt-2.5"></span>
                                <span>Reduce dependency on local systems.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="450" class="bg-white border border-slate-200 p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1 space-y-6 flex flex-col justify-between group">
                    <div class="space-y-6">
                        <div class="w-14 h-14 bg-primary/5 border border-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">Support & AMC Services</h3>
                        <p class="text-slate-950 font-black text-sm uppercase tracking-wider">Our support team assists businesses with:</p>
                        <ul class="space-y-3.5 text-slate-700 text-lg font-bold">
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Technical issue resolution</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Usage support</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Troubleshooting</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Software optimization</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 mt-2.5"></span>
                                <span>Annual maintenance services</span>
                            </li>
                        </ul>
                    </div>
                </div>

                
                <div data-animate="fade-up" data-delay="600" class="bg-white border border-slate-200 p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1 space-y-6 flex flex-col justify-between group lg:col-span-2">
                    <div class="space-y-6">
                        <div class="w-14 h-14 bg-secondary/5 border border-secondary/10 rounded-2xl flex items-center justify-center text-secondary group-hover:bg-secondary group-hover:text-white transition-all duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">Business Automation Services</h3>
                        <p class="text-slate-800 text-lg font-bold leading-relaxed">
                            We help organizations reduce repetitive manual work and improve process visibility through automation-led business solutions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 bg-white relative border-y border-slate-100">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 text-center" 
                 x-data="{ 
                    years: 0, 
                    customers: 0, 
                    startCount() {
                        let y = 0, c = 0;
                        let targetY = <?php echo $years_experience; ?>;
                        let timer = setInterval(() => {
                            if(y < targetY) y++;
                            if(c < 2000) c += 40;
                            this.years = y;
                            this.customers = c;
                            if(y >= targetY && c >= 2000) clearInterval(timer);
                        }, 30);
                    }
                 }" x-intersect="startCount()">
                <div class="space-y-2" data-animate="fade-up">
                    <p class="text-4xl md:text-5xl font-black text-primary tracking-tighter" x-text="years + '+'"></p>
                    <p class="text-base md:text-lg font-bold tracking-[0.15em] text-slate-500 uppercase">Years of Experience</p>
                    <?php if (!empty($tally_link)): ?>
                    <div class="pt-1">
                        <a href="<?php echo $tally_link; ?>" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-gradient-to-r from-primary/10 to-primary/5 hover:from-primary/20 hover:to-primary/10 border border-primary/20 hover:border-primary/40 rounded-full transition-all duration-300 shadow-sm shadow-primary/5 hover:shadow-primary/10 hover:-translate-y-0.5 group">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                            </span>
                            <span class="text-[11px] font-black text-primary-dark tracking-wider uppercase group-hover:text-primary transition-colors"><?php echo $tally_rating; ?></span>
                            <svg class="w-3 h-3 text-primary opacity-70 group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="space-y-2" data-animate="fade-up" data-delay="100">
                    <p class="text-4xl md:text-5xl font-black text-slate-900 tracking-tighter" x-text="customers + '+'"></p>
                    <p class="text-base md:text-lg font-bold tracking-[0.15em] text-slate-500 uppercase">Customers Served</p>
                    <?php if (!empty($google_link)): ?>
                    <div class="pt-1">
                        <a href="<?php echo $google_link; ?>" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-gradient-to-r from-amber-500/10 to-amber-500/5 hover:from-amber-500/20 hover:to-amber-500/10 border border-amber-500/20 hover:border-amber-500/40 rounded-full transition-all duration-300 shadow-sm shadow-amber-500/5 hover:shadow-amber-500/10 hover:-translate-y-0.5 group">
                            <span class="text-amber-500 animate-pulse text-xs leading-none">★</span>
                            <span class="text-[11px] font-black text-amber-700 tracking-wider uppercase group-hover:text-amber-600 transition-colors">Google: <?php echo $google_rating; ?>/5</span>
                            <svg class="w-3 h-3 text-amber-600 opacity-70 group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="space-y-2" data-animate="fade-up" data-delay="200">
                    <p class="text-4xl md:text-5xl font-black text-success tracking-tighter">24/7</p>
                    <p class="text-base md:text-lg font-bold tracking-[0.15em] text-slate-500 uppercase">Expert Support</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16 md:py-28 px-4 bg-slate-50 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.2]"></div>
        <div class="container mx-auto relative z-10">
            <div data-animate="fade-up" class="text-center max-w-3xl mx-auto mb-16 md:mb-24">
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Awards and Recognition
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php 
                $awards = [
                    [
                        "title" => "Best Performance Award, July 2016",
                        "image" => "best-performance-award-tally-2016.webp"
                    ],
                    [
                        "title" => "Excellence in Customer Management Practices FY 2024/25",
                        "image" => "customer-management-excellence-award-2025.webp"
                    ],
                    [
                        "title" => "Tarun Kaushik Tally Pinnacle,Tally Super League! Champion of the Year 2022/23",
                        "image" => "tally-super-league-champion-award-2022.webp"
                    ],
                    [
                        "title" => "Excellence in TaalMel TPS Business H2 2024/25",
                        "image" => "excellence-taalmel-tps-business-award-2025.webp"
                    ],
                    [
                        "title" => "Yellow Belt Yodha 2nd Runner Up Delhi Region 2018/19",
                        "image" => "yellow-belt-yodha-runner-up-award-2019.webp"
                    ],
                    [
                        "title" => "Award for Stunning Performance during Dangal Sales Drive. 30th March 2017",
                        "image" => "stunning-dangal-sales-drive-award-2017.webp"
                    ],
                    [
                        "title" => "Achievers Award 2017/18 H1 Topper Adhinav",
                        "image" => "achievers-topper-award-2018.webp"
                    ]
                ];
                $adelay = 0;
                foreach($awards as $award):
                    $adelay += 100;
                ?>
                <div data-animate="fade-up" data-delay="<?php echo $adelay; ?>" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-xl hover:shadow-primary/5 transition-all duration-300 group hover:-translate-y-1 flex flex-col">
                    <div class="relative overflow-hidden bg-slate-50 p-6 aspect-[4/5] flex items-center justify-center border-b border-slate-100">
                        <img src="/assets/img/awards/<?php echo $award['image']; ?>" 
                             alt="<?php echo $award['title']; ?>" 
                             class="max-h-full max-w-full object-contain rounded-lg group-hover:scale-[1.03] transition-transform duration-500 shadow-sm"
                             loading="lazy">
                    </div>
                    <div class="p-8 flex-1 flex flex-col justify-center">
                        <h3 class="text-lg font-black text-slate-900 leading-snug group-hover:text-primary transition-colors text-center"><?php echo $award['title']; ?></h3>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    
    <section class="py-16 md:py-28 px-4 bg-white relative">
        <div class="container mx-auto max-w-5xl">
            <div data-animate="fade-up" class="text-center mb-20">
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Our Journey
                </h2>
                <p class="text-slate-700 text-lg md:text-xl font-extrabold mt-4 max-w-2xl mx-auto">
                    To help businesses run better through smart and dependable technology.
                </p>
            </div>

            <div class="relative border-l-2 border-slate-200 ml-4 md:ml-36 space-y-16">
                
                <div class="relative pl-8 md:pl-16" data-animate="fade-up">
                    <div class="absolute -left-3 top-1.5 w-6 h-6 rounded-full bg-white border-4 border-primary flex items-center justify-center shadow-md"></div>
                    <div class="hidden md:block absolute -left-40 top-1 text-right w-32">
                        <span class="text-xl font-black text-primary">Evolution 1</span>
                    </div>
                    <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-primary/5 transition-all duration-300">
                        <p class="text-slate-800 text-lg leading-relaxed font-semibold">
                            We started as a small team helper and have grown into a full business solution provider. We now help businesses set up, configure, and automate all their accounting work.
                        </p>
                    </div>
                </div>

                
                <div class="relative pl-8 md:pl-16" data-animate="fade-up" data-delay="100">
                    <div class="absolute -left-3 top-1.5 w-6 h-6 rounded-full bg-white border-4 border-secondary flex items-center justify-center shadow-md"></div>
                    <div class="hidden md:block absolute -left-40 top-1 text-right w-32">
                        <span class="text-xl font-black text-secondary">Evolution 2</span>
                    </div>
                    <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-primary/5 transition-all duration-300">
                        <p class="text-slate-800 text-lg leading-relaxed font-semibold">
                            Working across many industries taught us that every business is unique. We always design solutions that fit your specific daily processes perfectly.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Team Directory Section -->
    <style>
        .social-btn {
            transition: all 0.3s ease;
        }
        .social-btn i {
            transition: color 0.3s ease;
        }
        /* LinkedIn */
        .btn-lnk-linkedin { color: #0077b5; }
        .btn-lnk-linkedin:hover { background-color: #0077b5 !important; color: #ffffff !important; }
        .btn-lnk-linkedin:hover i { color: #ffffff !important; }
        
        /* Instagram */
        .btn-lnk-instagram { color: #e1306c; }
        .btn-lnk-instagram:hover { background-color: #e1306c !important; color: #ffffff !important; }
        .btn-lnk-instagram:hover i { color: #ffffff !important; }
        
        /* Facebook */
        .btn-lnk-facebook { color: #1877f2; }
        .btn-lnk-facebook:hover { background-color: #1877f2 !important; color: #ffffff !important; }
        .btn-lnk-facebook:hover i { color: #ffffff !important; }
        
        /* Call */
        .btn-lnk-phone { color: #126b9f; }
        .btn-lnk-phone:hover { background-color: #126b9f !important; color: #ffffff !important; }
        .btn-lnk-phone:hover i { color: #ffffff !important; }
        
        /* WhatsApp */
        .btn-lnk-whatsapp { color: #25d366; }
        .btn-lnk-whatsapp:hover { background-color: #25d366 !important; color: #ffffff !important; }
        .btn-lnk-whatsapp:hover i { color: #ffffff !important; }
        
        /* Email */
        .btn-lnk-envelope { color: #126b9f; }
        .btn-lnk-envelope:hover { background-color: #126b9f !important; color: #ffffff !important; }
        .btn-lnk-envelope:hover i { color: #ffffff !important; }
    </style>
    <section class="py-24 px-4 bg-white" x-data="{ 
        searchQuery: '',
        activeDept: 'all',
        activeMember: null,
        members: <?php echo htmlspecialchars(json_encode($team), ENT_QUOTES, 'UTF-8'); ?>,
        departments: {
            'all': 'All Departments',
            'leadership': 'Leadership',
            'technology_it': 'Technology & IT',
            'tally_consulting': 'Tally Consulting',
            'finance_compliance': 'Finance & Compliance',
            'support': 'Support & Success',
            'human_resources': 'HR'
        },

        getFilteredMembers() {
            return this.members.filter(m => {
                const name = m.name.toLowerCase();
                const designation = m.designation.toLowerCase();
                const q = this.searchQuery.toLowerCase();
                const matchesSearch = name.includes(q) || designation.includes(q);
                
                if (this.activeDept === 'all') return matchesSearch;
                
                let dept = 'other';
                const d = m.designation.toLowerCase();
                if (/ceo|founder|coo|cfo|chief|head/i.test(d)) dept = 'leadership';
                else if (/technology|it|technical/i.test(d) && !/support/i.test(d)) dept = 'technology_it';
                else if (/tally|consultant/i.test(d)) dept = 'tally_consulting';
                else if (/finance|financial|taxation|compliance/i.test(d)) dept = 'finance_compliance';
                else if (/support|client success/i.test(d)) dept = 'support';
                else if (/hr/i.test(d)) dept = 'human_resources';
                
                return matchesSearch && (dept === this.activeDept);
            });
        },
        getDeptCount(deptKey) {
            if (deptKey === 'all') return this.members.length;
            return this.members.filter(m => {
                let dept = 'other';
                const d = m.designation.toLowerCase();
                if (/ceo|founder|coo|cfo|chief|head/i.test(d)) dept = 'leadership';
                else if (/technology|it|technical/i.test(d) && !/support/i.test(d)) dept = 'technology_it';
                else if (/tally|consultant/i.test(d)) dept = 'tally_consulting';
                else if (/finance|financial|taxation|compliance/i.test(d)) dept = 'finance_compliance';
                else if (/support|client success/i.test(d)) dept = 'support';
                else if (/hr/i.test(d)) dept = 'human_resources';
                return dept === deptKey;
            }).length;
        }
    }">
        <div class="container mx-auto">
            <div data-animate="fade-up" class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 text-xs font-black text-primary tracking-[0.2em] uppercase mb-4">
                    Expert Professionals
                </span>
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Our Team Directory
                </h2>
                <p class="text-slate-500 text-lg md:text-xl font-medium mt-6">
                    Connect directly with our authorized specialists across accounts, support, customisation, and integrations.
                </p>
            </div>

            <!-- Search and Department Filters -->
            <div class="max-w-4xl mx-auto mb-12 space-y-6">
                <div class="relative">
                    <input type="text" x-model="searchQuery" placeholder="Search team by name, specialization..." class="w-full px-6 py-5 pl-14 text-lg bg-slate-50 border border-slate-200 focus:border-primary focus:bg-white rounded-2xl outline-none transition duration-300 font-bold text-slate-900 shadow-sm">
                    <svg class="w-6 h-6 text-slate-400 absolute left-5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="flex flex-wrap gap-3 justify-center">
                    <template x-for="(name, key) in departments" :key="key">
                        <button @click="activeDept = key" :class="activeDept === key ? 'bg-primary text-white shadow-md' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'" class="px-5 py-2.5 rounded-xl text-sm font-bold transition duration-300 flex items-center gap-2">
                            <span x-text="name"></span>
                            <span :class="activeDept === key ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'" class="px-2 py-0.5 rounded-md text-[10px] font-black" x-text="getDeptCount(key)"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Team Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <template x-for="m in getFilteredMembers()" :key="m.id">
                    <div @click="activeMember = m" class="bg-white rounded-3xl border border-slate-200 p-8 text-center flex flex-col justify-between hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300 group hover:-translate-y-1 cursor-pointer">
                        <div class="flex flex-col items-center">
                            <div class="w-28 h-28 rounded-full border-4 border-white shadow-xl mb-6 relative overflow-hidden group-hover:scale-105 transition-transform duration-500">
                                <img :src="'/data/digisoft/' + m.photo" :alt="m.name" class="w-full h-full object-cover">
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-1 group-hover:text-primary transition" x-text="m.name"></h3>
                            <p class="text-slate-400 font-bold text-xs tracking-wider uppercase mb-3" x-text="m.designation"></p>

                            <!-- Social Links Row on main card -->
                            <div class="flex gap-5 mb-6 justify-center" @click.stop="" x-show="m.linkedin || m.instagram || m.facebook">
                                <template x-if="m.linkedin">
                                    <a :href="m.linkedin" target="_blank" class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-linkedin"><i class="fab fa-linkedin-in text-xs"></i></a>
                                </template>
                                <template x-if="m.instagram">
                                    <a :href="m.instagram" target="_blank" class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-instagram"><i class="fab fa-instagram text-xs"></i></a>
                                </template>
                                <template x-if="m.facebook">
                                    <a :href="m.facebook" target="_blank" class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-facebook"><i class="fab fa-facebook-f text-xs"></i></a>
                                </template>
                            </div>
                            <div class="h-6" x-show="!m.linkedin && !m.instagram && !m.facebook"></div>
                        </div>
                        
                        <div class="space-y-4" @click.stop="">
                            <div class="flex gap-4 justify-center">
                                <a :href="'tel:' + m.mobile.replace(/\s+/g, '')" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-phone" title="Call Member"><i class="fas fa-phone text-sm"></i></a>
                                <a :href="'https://wa.me/' + m.mobile.replace(/[^0-9]/g, '') + '?text=Hi%20' + encodeURIComponent(m.name) + '%2C%20I%20visited%20your%20digital%20card%20on%20Digisoft%20Services%20about%20page%20and%20wanted%20to%20connect%20regarding%20TallyPrime%20solutions.'" target="_blank" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-whatsapp" title="WhatsApp Member"><i class="fab fa-whatsapp text-sm"></i></a>
                                <a :href="'mailto:' + m.email" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-envelope" title="Email Member"><i class="fas fa-envelope text-sm"></i></a>
                            </div>
                            <button @click="activeMember = m" class="w-full py-3 bg-slate-100 hover:bg-primary hover:text-white text-slate-800 font-black text-xs tracking-widest uppercase rounded-xl transition duration-300 shadow-sm">View Profile</button>
                        </div>
                    </div>
                </template>
            </div>
            
            <div x-show="getFilteredMembers().length === 0" x-transition class="text-center py-20">
                <p class="text-slate-400 font-bold text-lg">No team members found matching your search query.</p>
            </div>
        </div>

        <!-- Dynamic Card Dialog Modal (Option A) -->
        <div x-show="activeMember" class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-md" x-transition x-cloak>
            <div @click.away="activeMember = null" class="relative w-full max-w-md bg-white text-slate-800 rounded-[2.5rem] shadow-2xl border border-slate-100 overflow-hidden flex flex-col p-8 md:p-10 select-none">
                <!-- Close Button -->
                <button @click="activeMember = null" class="absolute top-6 right-6 w-10 h-10 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-800 transition duration-300 z-10"><i class="fas fa-times"></i></button>

                <div class="flex flex-col items-center text-center mt-6">
                    <div class="w-32 h-32 rounded-full border-4 border-slate-100 shadow-lg mb-6 relative overflow-hidden bg-slate-50">
                        <img :src="activeMember ? '/data/digisoft/' + activeMember.photo : ''" :alt="activeMember ? activeMember.name : ''" class="w-full h-full object-cover">
                    </div>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-950 tracking-tight" x-text="activeMember ? activeMember.name : ''"></h2>
                    <p class="text-primary font-bold text-sm tracking-wider uppercase mt-1 mb-4" x-text="activeMember ? activeMember.designation : ''"></p>
                    
                    <!-- Social Links -->
                    <div class="flex gap-6 mb-6 justify-center" x-show="activeMember && (activeMember.linkedin || activeMember.instagram || activeMember.facebook)">
                        <template x-if="activeMember && activeMember.linkedin">
                            <a :href="activeMember.linkedin" target="_blank" class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-linkedin"><i class="fab fa-linkedin-in text-sm"></i></a>
                        </template>
                        <template x-if="activeMember && activeMember.instagram">
                            <a :href="activeMember.instagram" target="_blank" class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-instagram"><i class="fab fa-instagram text-sm"></i></a>
                        </template>
                        <template x-if="activeMember && activeMember.facebook">
                            <a :href="activeMember.facebook" target="_blank" class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center social-btn btn-lnk-facebook"><i class="fab fa-facebook-f text-sm"></i></a>
                        </template>
                    </div>

                    <div class="w-full border-t border-slate-100 pt-6 space-y-4 text-left">
                        <a :href="'tel:' + (activeMember ? activeMember.mobile.replace(/\s+/g, '') : '')" class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-slate-100 transition duration-300">
                            <div class="w-10 h-10 rounded-xl bg-primary/5 text-primary flex items-center justify-center"><i class="fas fa-phone"></i></div>
                            <div class="flex-1">
                                <span class="text-[10px] uppercase font-black text-slate-400 tracking-wider">Mobile Number</span>
                                <p class="text-base font-extrabold text-slate-800 leading-none mt-1" x-text="activeMember ? activeMember.mobile : ''"></p>
                            </div>
                        </a>

                        <a :href="'mailto:' + (activeMember ? activeMember.email : '')" class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-slate-100 transition duration-300">
                            <div class="w-10 h-10 rounded-xl bg-primary/5 text-primary flex items-center justify-center"><i class="fas fa-envelope"></i></div>
                            <div class="flex-1">
                                <span class="text-[10px] uppercase font-black text-slate-400 tracking-wider">Email Address</span>
                                <p class="text-base font-extrabold text-slate-800 leading-none mt-1 break-all" x-text="activeMember ? activeMember.email : ''"></p>
                            </div>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-4 w-full mt-8">
                        <a :href="'https://wa.me/' + (activeMember ? activeMember.mobile.replace(/[^0-9]/g, '') : '') + '?text=Hi%20' + encodeURIComponent(activeMember ? activeMember.name : '') + '%2C%20I%20visited%20your%20digital%20card%20on%20Digisoft%20Services%20about%20page%20and%20wanted%20to%20connect.'" target="_blank" class="py-4 bg-[#25D366] hover:bg-[#20ba5a] text-white text-center font-black text-xs tracking-widest uppercase rounded-2xl transition duration-300 flex items-center justify-center gap-2"><i class="fab fa-whatsapp text-sm"></i> WhatsApp</a>
                        <a :href="'/kp.php?co=digisoft&id=' + (activeMember ? activeMember.id : '') + '&vcf=1'" class="py-4 bg-primary hover:bg-primary-dark text-white text-center font-black text-xs tracking-widest uppercase rounded-2xl transition duration-300 flex items-center justify-center gap-2 shadow-lg shadow-primary/10"><i class="fas fa-address-book text-sm"></i> Save Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)]"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-in" class="max-w-4xl mx-auto">
                <h2 class="text-4xl md:text-7xl font-extrabold text-white mb-10 leading-tight tracking-tight">
                    Scale with <span class="text-primary">Confidence.</span>
                </h2>
                <p class="text-xl md:text-2xl text-slate-300 mb-16 font-medium leading-relaxed">
                    Ready to modernize your operations? Talk to our certified TallyPrime and cloud infrastructure experts today.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="/contact.php" class="bg-primary text-white px-12 py-6 rounded-xl font-bold text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 group">
                        Get Started 
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                    <a href="/contact.php?type=expert" class="bg-transparent text-white border border-white/20 px-12 py-6 rounded-xl font-bold text-lg hover:bg-white hover:text-slate-900 transition-all backdrop-blur-sm">Talk to an Expert</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
