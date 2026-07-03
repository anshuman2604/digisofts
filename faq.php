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
                Frequently Asked Questions
            </h1>
            <p class="text-lg md:text-2xl text-primary mb-0 leading-relaxed max-w-4xl mx-auto font-extrabold">
                Everything you need to know about TallyPrime, Cloud Hosting, Licenses, and Support Services.
            </p>
        </div>
    </section>

    <!-- FAQ Accordion Section -->
    <section class="py-16 md:py-28 px-4 bg-white relative">
        <div class="container mx-auto max-w-4xl">
            <div x-data="{ active: 1 }" class="space-y-6">
                
                <!-- Category: TallyPrime Licensing & Upgrades -->
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-3">
                        <i class="fas fa-file-invoice-dollar text-primary text-xl"></i> TallyPrime & Licensing
                    </h2>
                    
                    <!-- Q1 -->
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden mb-4 transition-all duration-300">
                        <button @click="active = (active === 1 ? null : 1)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-extrabold text-lg text-slate-900 hover:text-primary transition-colors">
                            <span>What is the difference between TallyPrime Silver and TallyPrime Gold?</span>
                            <i class="fas" :class="active === 1 ? 'fa-chevron-up text-primary' : 'fa-chevron-down text-slate-400'"></i>
                        </button>
                        <div x-show="active === 1" x-collapse class="px-6 pb-6 text-slate-700 leading-relaxed font-semibold">
                            <p>TallyPrime Silver is a Single-User edition designed for a single computer. TallyPrime Gold is a Multi-User edition designed for multiple computers on a Local Area Network (LAN) where multiple users can access and work on the data concurrently.</p>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden mb-4 transition-all duration-300">
                        <button @click="active = (active === 2 ? null : 2)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-extrabold text-lg text-slate-900 hover:text-primary transition-colors">
                            <span>What is Tally Software Service (TSS) and is it mandatory to renew it?</span>
                            <i class="fas" :class="active === 2 ? 'fa-chevron-up text-primary' : 'fa-chevron-down text-slate-400'"></i>
                        </button>
                        <div x-show="active === 2" x-collapse class="px-6 pb-6 text-slate-700 leading-relaxed font-semibold">
                            <p>TSS is a subscription-based service that gives you access to regular product upgrades (like statutory compliance updates, e-invoicing, e-way bills), remote data access, and cloud reports. While your offline license does not expire, renewing TSS annually is highly recommended to stay compliant and access the latest features.</p>
                        </div>
                    </div>
                </div>

                <!-- Category: Cloud Hosting -->
                <div class="border-b border-slate-100 pb-4 pt-4">
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-3">
                        <i class="fas fa-cloud text-secondary text-xl"></i> Tally on Cloud
                    </h2>

                    <!-- Q3 -->
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden mb-4 transition-all duration-300">
                        <button @click="active = (active === 3 ? null : 3)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-extrabold text-lg text-slate-900 hover:text-primary transition-colors">
                            <span>How does Tally on Cloud work and is our data secure?</span>
                            <i class="fas" :class="active === 3 ? 'fa-chevron-up text-primary' : 'fa-chevron-down text-slate-400'"></i>
                        </button>
                        <div x-show="active === 3" x-collapse class="px-6 pb-6 text-slate-700 leading-relaxed font-semibold">
                            <p>Tally on Cloud hosts your TallyPrime software and data on a secure virtual machine setup (AWS/Azure/E2E). You can log in securely using a remote client app or web browser from anywhere in the world. Your data is protected by daily automated backups, end-to-end encryption, multi-factor authentication, and strict firewall configurations.</p>
                        </div>
                    </div>

                    <!-- Q4 -->
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden mb-4 transition-all duration-300">
                        <button @click="active = (active === 4 ? null : 4)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-extrabold text-lg text-slate-900 hover:text-primary transition-colors">
                            <span>Do we need a specific license variant to use Tally on Cloud?</span>
                            <i class="fas" :class="active === 4 ? 'fa-chevron-up text-primary' : 'fa-chevron-down text-slate-400'"></i>
                        </button>
                        <div x-show="active === 4" x-collapse class="px-6 pb-6 text-slate-700 leading-relaxed font-semibold">
                            <p>Yes, you need a valid TallyPrime Single User (Silver) or Multi User (Gold) license. The cloud hosting setup acts as the virtual environment. Depending on your number of active concurrent remote users, you will pay a per-user subscription fee for the cloud platform.</p>
                        </div>
                    </div>
                </div>

                <!-- Category: Technical Support & Integrations -->
                <div class="pb-4 pt-4">
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-3">
                        <i class="fas fa-tools text-primary text-xl"></i> Technical Support & Integration
                    </h2>

                    <!-- Q5 -->
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden mb-4 transition-all duration-300">
                        <button @click="active = (active === 5 ? null : 5)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-extrabold text-lg text-slate-900 hover:text-primary transition-colors">
                            <span>Can TallyPrime be integrated with our e-commerce site or custom ERP?</span>
                            <i class="fas" :class="active === 5 ? 'fa-chevron-up text-primary' : 'fa-chevron-down text-slate-400'"></i>
                        </button>
                        <div x-show="active === 5" x-collapse class="px-6 pb-6 text-slate-700 leading-relaxed font-semibold">
                            <p>Yes, we specialize in custom integrations. TallyPrime features robust XML/JSON API interfaces. We configure automatic sync tools or customize XML handlers to import sales orders, sync inventory, and push client updates from custom portals, WooCommerce, Shopify, or external CRM platforms directly into Tally.</p>
                        </div>
                    </div>

                    <!-- Q6 -->
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden mb-4 transition-all duration-300">
                        <button @click="active = (active === 6 ? null : 6)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-extrabold text-lg text-slate-900 hover:text-primary transition-colors">
                            <span>What support options do we have if we experience data corruption?</span>
                            <i class="fas" :class="active === 6 ? 'fa-chevron-up text-primary' : 'fa-chevron-down text-slate-400'"></i>
                        </button>
                        <div x-show="active === 6" x-collapse class="px-6 pb-6 text-slate-700 leading-relaxed font-semibold">
                            <p>If you experience data mismatch or corruption, contact our Support Desk immediately. Our certified engineers can run diagnostic data rewrites, rebuild indexes, and restore corrupted file structures. We also configure automated daily backups to ensure zero data loss scenarios.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
