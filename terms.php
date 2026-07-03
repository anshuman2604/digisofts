<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    <!-- Hero Section -->
    <section class="relative pt-20 md:pt-32 pb-16 md:pb-24 px-4 bg-slate-50 border-b border-slate-100">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.3]"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[120px] -mr-48 -mt-48 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-secondary/5 rounded-full blur-[100px] -ml-24 -mb-24 pointer-events-none"></div>
        
        <div class="container mx-auto relative z-10 text-center">
            <h1 class="text-4xl md:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-8 tracking-tight max-w-4xl mx-auto">
                Terms & Conditions
            </h1>
            <p class="text-lg md:text-2xl text-primary mb-0 leading-relaxed max-w-4xl mx-auto font-extrabold">
                Understand the governing guidelines for using our services, licensing, and cloud hosting.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 md:py-24 px-4 bg-white relative">
        <div class="container mx-auto max-w-4xl text-slate-800 text-lg md:text-xl font-semibold leading-relaxed space-y-8">
            <div class="space-y-4">
                <p>Welcome to Digisoft Services. By purchasing TallyPrime licenses, subscribing to Tally on Cloud hosting, or booking custom development and maintenance support from us, you agree to comply with and be bound by the following Terms and Conditions.</p>
            </div>

            <hr class="border-slate-100" />

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">1. Product Licenses & Upgrades</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>All TallyPrime Silver, Gold, or Server software licenses are governed directly by the End User License Agreement (EULA) of Tally Solutions Pvt. Ltd.</li>
                    <li>To receive online statutory updates, remote access features, and security patches, clients must renew their annual Tally Software Service (TSS) subscription. Failing to renew TSS does not disable offline transaction recording but limits software update features.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">2. Cloud Hosting Subscription & Terms</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Our Tally on Cloud subscription is billed in advance on an annual or quarterly basis.</li>
                    <li>Server storage capacity and performance configurations (vCPU and RAM) correspond strictly to your chosen plan. Exceeding system thresholds may necessitate plan upgrades.</li>
                    <li>If a subscription is not renewed within 15 days of the due date, Digisoft Services reserves the right to suspend server access. Customer data directories are safely exported and archived for up to 30 days before permanent deletion from active servers.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">3. Support Limitations & Backup Responsibilities</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Our technical support extends to configuration, software updates, client connection setups, custom modules, and data migration. It does not include standard bookkeeping, accounts auditing, or professional business tax advisory services.</li>
                    <li>For offline physical installations, clients must maintain daily offline backup directories. While we implement cloud backup schedules for hosted clients, they are strongly advised to regularly download local offline archives of their critical company data.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">4. Modifications to Terms</h2>
                <p>We reserve the right to modify these Terms and Conditions at any time. Any changes will be posted on this page with an updated revision date. Continual use of our licensing or hosting services constitutes acceptance of the modified Terms.</p>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">5. Governing Law</h2>
                <p>These terms and conditions are governed by and construed in accordance with the laws of India, and any disputes will be subject to the exclusive jurisdiction of the courts of Noida (Uttar Pradesh) or New Delhi.</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
