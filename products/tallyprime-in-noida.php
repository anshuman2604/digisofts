<?php include '../includes/head.php'; ?>
<?php include '../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-animate="fade-up" class="">
                    <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                        TallyPrime Overview Page
                    </span>
                    <h1 class="text-4xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tighter">
                        <span class="normal-case">TallyPrime</span> <span class="text-primary">Power of Simplicity.</span>
                    </h1>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Discover the power of simplicity with <span class="normal-case">TallyPrime</span>—the complete business management software for small and medium enterprises. Manage accounting, inventory, GST, and more with ease.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-6">
                        <a href="#editions" class="bg-primary text-white px-10 py-5 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 text-center">View Editions</a>
                    </div>
                </div>
                <div data-animate="fade-in" class="relative flex justify-center">
                    <div class="relative w-full max-w-lg">
                        <div class="absolute inset-0 bg-primary/10 blur-3xl rounded-full opacity-60"></div>
                        <img src="/assets/img/tallyprime-hero.webp" alt="TallyPrime Dashboard Illustration" class="relative z-10 w-full h-auto rounded-3xl shadow-2xl border border-slate-800" width="640" height="640">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-animate="fade-up" style="transition-duration: 1s;" class="space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Experience Simplicity</span>
                    <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 leading-tight tracking-tight">What is <span class="normal-case">TallyPrime</span>?</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        <span class="normal-case">TallyPrime</span> is India's leading business management software designed for SMBs. It empowers business owners with insightful reports, seamless GST compliance, and efficient inventory management, all within an intuitive and easy-to-use interface.
                    </p>
                    <div class="space-y-4">
                        <h4 class="text-primary font-black text-xs tracking-widest border-b border-primary/10 pb-2">Official Capabilities</h4>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3">
                            <?php $features = ['Invoicing & Accounting', 'GST Compliance', 'Inventory Management', 'Insightful Reports', 'Cash Flow Management', 'E-Invoicing & E-Way Bill', 'Connected Banking', 'WhatsApp Integration', 'Excel Import Capabilities']; 
                            foreach($features as $f): ?>
                            <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                                <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> <?php echo $f; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div data-animate="fade-in" style="transition-duration: 1.2s;" class="relative">
                    <img src="/assets/img/tally-logo-black.svg" alt="Tally Logo" class="w-full max-w-sm mx-auto p-12 bg-slate-50 border border-slate-100 rounded-3xl shadow-xl">
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-20 px-4 bg-slate-50 border-t border-slate-200">
        <div class="container mx-auto max-w-6xl space-y-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Tax Compliance & Billing</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Speed & Precision in Invoicing</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        Create professional, fully GST-compliant invoices in a matter of seconds. TallyPrime allows you to manage multiple billing formats, automate tax calculations, customize print options, and handle multi-currency transactions. Whether you are generating e-invoices or print-ready invoices, the software ensures compliance with zero manual effort.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Custom templates and multi-currency billing
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Integrated e-Invoicing and e-Way Bill generation
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Automatic GST computation and tax verification
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center items-center">
                    <img src="/assets/img/tallyprime-billing.webp" alt="Invoicing and Billing Feature Illustration" class="w-full max-w-md h-auto rounded-3xl border border-slate-200 shadow-xl object-contain bg-white" width="640" height="640" loading="lazy">
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="lg:order-2 space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Real-Time Reporting & Insights</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Instant Access to Critical Business Reports</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        TallyPrime offers more than 400 reports that update in real-time as transactions are entered. Users can check their Balance Sheet, Profit & Loss Account, Trial Balance, Stock Summary, and Cash Flow status instantly. The "Go To" feature allows you to seamlessly find and open reports on the fly without breaking your current workflow.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Over 400 real-time financial and inventory reports
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> "Go To" search bar for instant report discovery
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Drill-down capabilities to view transaction-level details
                        </li>
                    </ul>
                </div>
                <div class="lg:order-1 flex justify-center items-center">
                    <img src="/assets/img/tallyprime-reports.webp" alt="Financial Reporting and Analysis Illustration" class="w-full max-w-md h-auto rounded-3xl border border-slate-200 shadow-xl object-contain bg-white" width="640" height="640" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-20 px-4 bg-white border-t border-slate-200">
        <div class="container mx-auto max-w-6xl space-y-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Your Growth Partner</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Growing Made Simple</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        TallyPrime acts as your growth partner by keeping everything in one place. As your business grows from a small shop to a larger company with multiple branches or departments, TallyPrime handles the extra load easily. It saves your time by doing manual tasks automatically, so you can focus on expanding your business.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Automatically handles more work as your business grows
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Cuts down manual paperwork to save your daily hours
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Keeps all department details in one unified dashboard
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center items-center">
                    <img src="/assets/img/tallyprime-growth.webp" alt="Business Growth Partner Illustration" class="w-full max-w-md h-auto rounded-3xl border border-slate-100 shadow-xl object-contain bg-white" width="640" height="640" loading="lazy">
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="lg:order-2 space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Better Control Over Cash Flow</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Smart Cash & Credit Control</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        Keep your money flowing smoothly with simple cash flow tracking. TallyPrime helps you check who owes you money and who you need to pay back. You can set customer credit limits to prevent delayed payments and view cash flow predictions to plan your expenses without any surprise shortages.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Bill-wise tracking to see pending customer invoices
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Set credit limits to warn you before billings go over
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Instant predictions to see how much cash you will have next month
                        </li>
                    </ul>
                </div>
                <div class="lg:order-1 flex justify-center items-center">
                    <img src="/assets/img/tallyprime-cashflow.webp" alt="Cash Flow and Financial Control Illustration" class="w-full max-w-md h-auto rounded-3xl border border-slate-100 shadow-xl object-contain bg-white" width="640" height="640" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section id="editions" class="py-12 md:py-20 px-4 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-20">
                <span class="text-primary font-black text-xs tracking-[0.5em] mb-4 block">TallyPrime Licensing</span>
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter">Choose Your Edition</h2>
                <p class="text-slate-500 text-xl font-medium max-w-2xl mx-auto mt-4">Select the license that fits your business model, scale, and multi-user requirements.</p>
            </div>
             <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                 <div data-animate="fade-up" style="transition-duration: 1s;" class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-slate-200 shadow-xl flex flex-col justify-between group hover:-translate-y-2">
                     <div>
                         <div class="mb-8">
                             <span class="text-primary font-black text-xs tracking-[0.3em] block mb-2">SINGLE USER LICENSE</span>
                             <h3 class="text-3xl font-black text-slate-900"><span class="normal-case">TallyPrime</span> Silver</h3>
                         </div>
                         <img src="/assets/img/tallyprime-silver.webp" alt="TallyPrime Silver Desktop Edition" class="w-full h-auto rounded-2xl mb-8 border border-slate-100" width="640" height="640" loading="lazy">
                         <p class="text-slate-500 text-xl font-medium leading-relaxed mb-8">
                             Designed for standalone usage on a single system. Best suited for startups, individual consultants, and small proprietorships requiring complete accounting capabilities.
                         </p>
                     </div>
                     <a href="/products/tallyprime-silver-in-vaishali.php" class="block w-full text-center py-5 bg-primary text-white rounded-xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-md">Explore Silver Edition (Single User)</a>
                 </div>
                 <div data-animate="fade-up" style="transition-duration: 1s; transition-delay: 200ms;" class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-slate-200 shadow-xl flex flex-col justify-between group hover:-translate-y-2">
                     <div>
                         <div class="mb-8">
                             <span class="text-secondary font-black text-xs tracking-[0.3em] block mb-2">MULTI-USER LICENSE</span>
                             <h3 class="text-3xl font-black text-slate-900"><span class="normal-case">TallyPrime</span> Gold</h3>
                         </div>
                         <img src="/assets/img/tallyprime-gold.webp" alt="TallyPrime Gold LAN Edition" class="w-full h-auto rounded-2xl mb-8 border border-slate-100" width="640" height="640" loading="lazy">
                         <p class="text-slate-500 text-xl font-medium leading-relaxed mb-8">
                             Designed for unlimited users on a Local Area Network (LAN). Best suited for mid-sized teams requiring simultaneous data access and departmental collaboration.
                         </p>
                     </div>
                     <a href="/products/tallyprime-gold-in-indirapuram.php" class="block w-full text-center py-5 bg-secondary text-white rounded-xl font-black text-base tracking-widest hover:bg-secondary-dark transition-all shadow-md">Explore Gold Edition (Multi-User)</a>
                 </div>
                 <div data-animate="fade-up" style="transition-duration: 1s; transition-delay: 400ms;" class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-slate-200 shadow-xl flex flex-col justify-between group hover:-translate-y-2">
                     <div>
                         <div class="mb-8">
                             <span class="text-success font-black text-xs tracking-[0.3em] block mb-2">ENTERPRISE ENGINE</span>
                             <h3 class="text-3xl font-black text-slate-900"><span class="normal-case">TallyPrime</span> Server</h3>
                         </div>
                         <img src="/assets/img/tallyprime-server-hero.webp" alt="TallyPrime Server Edition" class="w-full h-auto rounded-2xl mb-8 border border-slate-100" width="640" height="640">
                         <p class="text-slate-500 text-xl font-medium leading-relaxed mb-8">
                             Designed for high-concurrency medium to large enterprises. Enhances security, speeds up concurrent access, and provides administrative user monitoring.
                         </p>
                     </div>
                     <a href="/products/tallyprime-server-in-gurugram.php" class="block w-full text-center py-5 bg-success text-white rounded-xl font-black text-base tracking-widest hover:bg-success-dark transition-all shadow-md">Explore Server Edition (Enterprise)</a>
                 </div>
             </div>
        </div>
    </section>

    <section class="py-12 md:py-20 px-4 bg-white border-b border-slate-100">
        <div class="container mx-auto max-w-6xl">
            <div class="flex flex-col lg:flex-row gap-20 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-primary font-black text-xs tracking-[0.5em] mb-6 block">TSS Overview</span>
                    <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 tracking-tighter leading-none text-left">Tally Software <br><span class="text-primary">Services (TSS).</span></h2>
                    <p class="text-slate-600 text-xl font-bold mb-10 leading-relaxed border-l-4 border-primary pl-6">Supercharge TallyPrime with Connected Capabilities.</p>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed mb-12">
                        Unlock real-time multi-branch data synchronization, automated bank reconciliation, direct portal-linked e-Invoicing, and remote browser reports. TSS bridges your desktop TallyPrime with modern connected services.
                    </p>
                    <a href="/products/tss-in-delhi.php" class="inline-flex bg-slate-950 text-white px-10 py-5 rounded-xl font-black text-sm tracking-[0.2em] hover:bg-primary transition-all shadow-xl">Explore TSS Features</a>
                </div>
                <div class="lg:w-1/2 flex justify-center items-center" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="relative w-full max-w-md aspect-square bg-slate-50 rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden flex items-center justify-center p-12">
                        <svg viewBox="0 0 200 200" class="w-4/5 h-4/5 text-primary" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="100" cy="100" r="40" class="stroke-primary" fill="white" stroke-width="3"/>
                            <circle cx="100" cy="100" r="80" class="stroke-slate-200" stroke-dasharray="5 5"/>
                            <path d="M100 100 L150 50 M100 100 L150 150 M100 100 L50 150 M100 100 L50 50" class="stroke-slate-300" stroke-width="2"/>
                            <circle cx="150" cy="50" r="15" fill="white" class="stroke-primary" stroke-width="2"/>
                            <circle cx="150" cy="150" r="15" fill="white" class="stroke-primary" stroke-width="2"/>
                            <circle cx="50" cy="150" r="15" fill="white" class="stroke-primary" stroke-width="2"/>
                            <circle cx="50" cy="50" r="15" fill="white" class="stroke-primary" stroke-width="2"/>
                            <path d="M90 100 H110 M100 90 V110" class="stroke-primary" stroke-width="3"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="cloud" class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 opacity-30 pattern-grid-lg animate-pulse"></div>
        <div class="container mx-auto relative z-10 max-w-6xl">
            <div class="flex flex-col lg:flex-row gap-20 items-center">
                <div class="lg:w-1/2 text-center lg:text-left" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Hybrid Cloud Ecosystem</span>
                    <h2 class="text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none"><span class="normal-case">TallyPrime</span> <br><span class="text-success text-left">Cloud Access.</span></h2>
                    <div class="space-y-8 mb-12">
                        <p class="text-slate-300 text-lg md:text-xl font-medium leading-relaxed border-l-4 border-success pl-6">The Freedom to Work Anywhere.</p>
                        <p class="text-slate-400 text-xl md:text-lg font-medium leading-relaxed text-left">
                            Move your accounting from a single office PC to a high-performance virtual environment. Access TallyPrime securely from any device—whether it's a Mac, Linux desktop, iPad, or mobile phone.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-6">
                        <a href="/products/tallyprime-on-cloud-in-greater-noida.php" class="bg-white text-slate-900 px-10 py-5 rounded-xl font-black text-lg tracking-[0.2em] hover:bg-success hover:text-white transition-all shadow-2xl">Explore Cloud Features</a>
                    </div>
                </div>
                <div class="lg:w-1/2 flex justify-center items-center" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="relative w-full max-w-md aspect-square bg-slate-900 rounded-[2.5rem] border border-white/10 shadow-2xl overflow-hidden flex items-center justify-center p-12">
                        <div class="absolute inset-0 bg-gradient-to-tr from-success/10 via-transparent to-success/5"></div>
                        <svg viewBox="0 0 200 200" class="w-4/5 h-4/5 text-success" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M100 50 C120 50 135 65 135 85 C150 85 165 95 165 115 C165 135 150 145 130 145 H70 C50 145 35 135 35 115 C35 95 50 85 65 85 C65 65 80 50 100 50 Z" fill="currentColor" class="fill-success/5 stroke-success" stroke-width="3"/>
                            <rect x="70" y="95" width="60" height="30" rx="5" fill="none" stroke="currentColor" stroke-width="2"/>
                            <path d="M90 110 H110" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-20 px-4 bg-slate-50 overflow-hidden">
        <div class="container mx-auto max-w-6xl">
            <div class="flex flex-col lg:flex-row gap-24 items-center">
                <div class="lg:w-1/2 text-center lg:text-left" data-animate="fade-up" style="transition-duration: 1s;">
                    <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 tracking-tighter leading-none">Why Choose <br><span class="text-primary text-4xl md:text-8xl">Digisoft.</span></h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed max-w-xl mx-auto lg:mx-0 tracking-tight font-bold">Authorized engineering excellence with <?php echo $years_experience; ?>+ years of strategic deployment expertise.</p>
                </div>
                <div class="lg:w-1/2" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach(['Certified Tally Partner', 'Professional Deployment Assistance', 'Expert Consultation', 'Fast Implementation', 'Reliable Support', 'Cloud Deployment Expertise', 'Business-Focused Solutions'] as $point): ?>
                        <div class="p-6 bg-white rounded-xl border border-slate-200 shadow-sm flex items-center gap-4 hover:shadow-xl transition-all group">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary group-hover:scale-[3] transition-transform duration-500"></div>
                            <span class="text-slate-700 font-black text-sm tracking-widest"><?php echo $point; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-4xl">
            <h2 data-animate="fade-up" class="text-3xl md:text-5xl font-black text-slate-900 mb-16 text-center tracking-tight">Product Questions</h2>
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'What is the difference between <span class="normal-case">TallyPrime</span> Silver and Gold?' => 'Silver is a single-user license for one PC, while Gold is a multi-user license for unlimited users on a Local Area Network (LAN).',
                    'What are the key services included in TSS?' => 'TSS includes product updates, statutory (GST) updates, remote access, data synchronization, online reports via browser, and banking services.',
                    'Can I access <span class="normal-case">TallyPrime</span> on Mac or Linux?' => 'Yes, with <span class="normal-case">TallyPrime</span> Cloud Access, you can securely access your Tally data via a web browser on any platform, including Mac and Linux.',
                    'Is my data secure on <span class="normal-case">TallyPrime</span> Cloud?' => 'Absolutely. It uses dual-layer security (Tally.NET ID + Secure PIN) and is hosted on secure Oracle Cloud Infrastructure with automated daily backups.'
                ];
                $idx = 1;
                foreach($faqs as $q => $a): ?>
                <div class="border border-slate-100 rounded-xl overflow-hidden transition-all duration-500 shadow-sm" :class="active === <?php echo $idx; ?> ? 'border-primary/20 bg-slate-50' : ''">
                    <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" class="w-full flex justify-between items-center p-8 text-left focus-visible:ring-2 focus-visible:ring-primary/50 outline-none group">
                        <span class="text-lg font-bold text-slate-900 group-hover:text-primary transition-colors"><?php echo $idx . '. ' . $q; ?></span>
                        <span class="text-xl text-slate-300 transition-transform duration-500" :class="active === <?php echo $idx; ?> ? 'rotate-[225deg] text-primary' : ''">+</span>
                    </button>
                    <div x-show="active === <?php echo $idx; ?>" x-collapse><div class="px-8 pb-8 text-slate-500 text-xl leading-relaxed font-medium border-l-4 border-primary ml-8"><?php echo $a; ?></div></div>
                </div>
                <?php $idx++; endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
