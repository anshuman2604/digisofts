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
                Acceptable Usage Policy
            </h1>
            <p class="text-lg md:text-2xl text-primary mb-0 leading-relaxed max-w-4xl mx-auto font-extrabold">
                Rules and compliance guidelines for utilizing Digisoft Services cloud systems and network infrastructure.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 md:py-24 px-4 bg-white relative">
        <div class="container mx-auto max-w-4xl text-slate-800 text-lg md:text-xl font-semibold leading-relaxed space-y-8">
            <div class="space-y-4">
                <p>This Acceptable Usage Policy (AUP) governs the use of Tally on Cloud hosting, cloud backup servers, database systems, and associated communication platforms provided by Digisoft Services. By using these systems, you and your employees agree to maintain standard operational security and compliance.</p>
            </div>

            <hr class="border-slate-100" />

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">1. Account Security and User Obligations</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Users are responsible for safeguarding login credentials, password profiles, and remote desk connection keys. Sharing credentials between multiple employees is highly discouraged; individual user accounts should be configured.</li>
                    <li>Users must immediately report any suspected credential leaks, unusual security popups, or unauthorized file uploads to our Support Team.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">2. Prohibited Uses of Cloud Infrastructure</h2>
                <p>Digisoft Services cloud instances are optimized exclusively for business accounting, ERP management, TallyPrime operations, and official document storage. The following activities are strictly prohibited:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Running crypto-mining tools, file-sharing nodes, video rendering networks, or public proxy services.</li>
                    <li>Uploading, compiling, or executing malicious scripts, malware, cracking keygens, or viruses onto the virtual cloud drive.</li>
                    <li>Attempting unauthorized port-scanning, vulnerability testing, or performance stress tests on Digisoft network clusters.</li>
                    <li>Hosting, transmitting, or distributing content that violates national and international intellectual property, safety, or legal regulations.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">3. Resource Utilization Boundaries</h2>
                <p>To ensure consistent server performance and high availability for all hosted businesses, users must respect resource utilization guidelines. Repeatedly running non-essential third-party automation tools that overload CPU cores or flood network bandwidth may result in temporary account throttling or configuration adjustments.</p>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">4. Enforcement & Account Suspension</h2>
                <p>Digisoft Services monitors overall server health metrics and security parameters. If we detect violations of this AUP, we reserve the right to immediately suspend or terminate the offending virtual server instance without prior notice to preserve overall server environment safety.</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
