<?php include '../includes/head.php'; ?>
<?php include '../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    <!-- Hero Section -->
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-animate="fade-up" class="">
                    <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                        Enterprise Cloud Infrastructure
                    </span>
                    <h1 class="text-4xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tighter">
                        DigiCloud Hosting
                    </h1>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Secure, scalable, and remote-access accounting solutions. Run TallyPrime remotely from a secure cloud server with maximum data protection and 24/7 performance.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-6">
                        <a href="https://wa.me/<?php echo $contact['whatsapp']; ?>" target="_blank" class="bg-primary text-white px-10 py-5 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 text-center">Contact for Free Demo</a>
                    </div>
                </div>
                <div data-animate="fade-in" class="relative flex justify-center">
                    <div class="relative w-full max-w-lg aspect-square bg-slate-900 rounded-[2.5rem] border border-slate-800 shadow-2xl overflow-hidden flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary/10 via-transparent to-primary/5 z-10 pointer-events-none"></div>
                        <img src="/assets/img/digicloud-hero.webp" alt="DigiCloud Server Hosting Overview" class="w-full h-full object-cover rounded-[2rem]" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Problems & Solutions Section -->
    <section class="py-12 md:py-20 px-4 bg-slate-50 border-y border-slate-100">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16">
                <span class="text-sm font-black text-primary tracking-[0.5em] block mb-4">Challenges & Solutions</span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Modernizing Your Accounting Setup</h2>
            </div>
            
            <!-- Alternating Layout -->
            <div class="mt-20 space-y-28">
                <!-- 1. The Challenges -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="space-y-8 order-last lg:order-first">
                        <div class="inline-flex items-center gap-3 px-4 py-2 bg-red-50 text-red-500 rounded-xl font-bold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Problems in Traditional Setup
                        </div>
                        <h3 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Why Local Accounting Servers Fail</h3>
                        <p class="text-slate-500 text-lg md:text-xl font-medium leading-relaxed">
                            Relying on physical computers inside a single office to run your Tally database creates risks, maintenance overheads, and limits employee mobility.
                        </p>
                        <ul class="space-y-4">
                            <li class="text-slate-600 font-medium flex items-start gap-3">
                                <span class="text-red-500 font-black text-lg mt-0.5">•</span>
                                <span><strong>High Hardware Expenses:</strong> Buying and managing office servers, configuring power backups, and handling local drive crashes.</span>
                            </li>
                            <li class="text-slate-600 font-medium flex items-start gap-3">
                                <span class="text-red-500 font-black text-lg mt-0.5">•</span>
                                <span><strong>No Remote Work Option:</strong> Sales reps and branch managers must travel to the main office to verify ledger records or input vouchers.</span>
                            </li>
                            <li class="text-slate-600 font-medium flex items-start gap-3">
                                <span class="text-red-500 font-black text-lg mt-0.5">•</span>
                                <span><strong>Data Security Risks:</strong> High vulnerability to office fires, theft, computer crashes, or ransomware attacks locking up your files.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="flex justify-center items-center">
                        <div class="relative w-full max-w-md aspect-[4/3] bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden p-2 bg-slate-50 hover:shadow-2xl transition-all duration-300">
                            <img src="/assets/img/digicloud-failed-server.webp" alt="Local physical server fails" class="w-full h-full object-cover rounded-2xl grayscale hover:grayscale-0 transition duration-500" />
                        </div>
                    </div>
                </div>

                <!-- 2. The Cloud Solution -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="flex justify-center items-center order-last lg:order-first">
                        <div class="relative w-full max-w-md aspect-[4/3] bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden p-2 bg-slate-50 hover:shadow-2xl transition-all duration-300">
                            <img src="/assets/img/digicloud-modern-server.webp" alt="DigiCloud modern database environment" class="w-full h-full object-cover rounded-2xl" />
                        </div>
                    </div>
                    <div class="space-y-8">
                        <div class="inline-flex items-center gap-3 px-4 py-2 bg-primary/10 text-primary rounded-xl font-bold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Solutions with Cloud Hosting
                        </div>
                        <h3 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Modern Business Setup with DigiCloud</h3>
                        <p class="text-slate-500 text-lg md:text-xl font-medium leading-relaxed">
                            Migrating to DigiCloud moves your core accounting systems to highly secure servers, allowing your entire team to log in from anywhere with automated backups.
                        </p>
                        <ul class="space-y-4">
                            <li class="text-slate-600 font-medium flex items-start gap-3">
                                <span class="text-primary font-black text-lg mt-0.5">•</span>
                                <span><strong>Instant Remote Connection:</strong> Log in securely from any device, including laptops, tablets, or smartphones, using a web browser.</span>
                            </li>
                            <li class="text-slate-600 font-medium flex items-start gap-3">
                                <span class="text-primary font-black text-lg mt-0.5">•</span>
                                <span><strong>Collaborative Multi-User Workspace:</strong> Multiple departments can view financial data, log sales bills, and run reports at the same time.</span>
                            </li>
                            <li class="text-slate-600 font-medium flex items-start gap-3">
                                <span class="text-primary font-black text-lg mt-0.5">•</span>
                                <span><strong>Automatic Offsite Backups:</strong> Nightly backup runs save and protect your database to secure cloud locations without human effort.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Advantages Section -->
    <section id="advantages" class="py-12 md:py-20 px-4 bg-white border-b border-slate-100">
        <div class="container mx-auto max-w-6xl space-y-32">
            
            <!-- 1. Tally on Cloud -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Tally on Cloud</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Accessible Anywhere & Everywhere</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        Access your vital accounting data anytime, without being bound to a single physical office location. Any device—whether it is a laptop, desktop, tablet, or smartphone—can securely access TallyPrime.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Login from anywhere using HTML5 web clients or RDP
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Run full desktop-version capabilities on mobile phone browsers
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Zero geographical boundaries for your sales or finance teams
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center items-center">
                    <div class="relative w-full max-w-md aspect-[4/3] bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden flex items-center justify-center p-2 bg-slate-50">
                        <img src="/assets/img/digicloud-anywhere.webp" alt="Accessible Anywhere Cloud Connection" class="w-full h-full object-cover rounded-2xl" />
                    </div>
                </div>
            </div>

            <!-- 2. Multi-User Setup -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="lg:order-2 space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Multi-User Setup</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Multi-User Setup for Remote Teams</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        Transition smoothly from offline legacy systems to modern virtual workspaces. Multiple authorized personnel can simultaneously login, modify accounts, input vouchers, and generate balance sheets on the same database.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Supports simultaneous user operations with zero performance bottleneck
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Collaborative tools designed for distributed remote or hybrid teams
                        </li>
                    </ul>
                </div>
                <div class="lg:order-1 flex justify-center items-center">
                    <div class="relative w-full max-w-md aspect-[4/3] bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden flex items-center justify-center p-2 bg-slate-50">
                        <img src="/assets/img/digicloud-collab.webp" alt="Multi-User Collaborative Remote Workspace" class="w-full h-full object-cover rounded-2xl" />
                    </div>
                </div>
            </div>

            <!-- 3. Security Guard -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Security Guard</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Guaranteed Data Security</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        Each enterprise client is assigned a separate virtual machine (VM) sandbox, protecting valuable records from cross-exposure. Secure login gateways prevent unauthorized access.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> AES-256 file encryption and strict user permissions
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Firewall protection with restricted port forwarding protocols
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center items-center">
                    <div class="relative w-full max-w-md aspect-[4/3] bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden flex items-center justify-center p-2 bg-slate-50">
                        <img src="/assets/img/digicloud-secure.webp" alt="High Security Data Shield" class="w-full h-full object-cover rounded-2xl" />
                    </div>
                </div>
            </div>

            <!-- 4. Migration Process -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="lg:order-2 space-y-8">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Migration Process</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">Seamless Cloud Migration</h2>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed">
                        Migrate your Tally software, voucher history, customizations (TCP files), and licensing settings from local machines to remote servers. Managed support executes migration with zero data loss or operational downtime.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Managed IT transitions handled by skilled cloud architects
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Seamless compatibility mapping for Mac, iPad, and Linux setups
                        </li>
                    </ul>
                </div>
                <div class="lg:order-1 flex justify-center items-center">
                    <div class="relative w-full max-w-md aspect-[4/3] bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden flex items-center justify-center p-2 bg-slate-50">
                        <img src="/assets/img/digicloud-migrate.webp" alt="Data Cloud Migration Progress" class="w-full h-full object-cover rounded-2xl" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Benefits Section -->
    <section class="py-12 md:py-20 px-4 bg-slate-950 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom,_var(--tw-gradient-stops))] from-primary/10 via-transparent to-transparent opacity-50"></div>
        <div class="container mx-auto max-w-6xl relative z-10">
            <div class="text-center mb-16">
                <span class="text-sm font-black text-primary tracking-[0.5em] block mb-4">Enterprise Value</span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight">Key Benefits of Cloud Hosting</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 bg-white/5 rounded-3xl border border-white/10 hover:border-primary/30 transition-all duration-300 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white">Bank-Grade Security</h4>
                    <p class="text-slate-400 font-medium">Enjoy separate VM isolation, restricted port-forwarding firewalls, and TLS 1.3 data transfer protocols.</p>
                </div>
                <div class="p-8 bg-white/5 rounded-3xl border border-white/10 hover:border-primary/30 transition-all duration-300 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white">99.99% Network Uptime</h4>
                    <p class="text-slate-400 font-medium">Fast loading multi-homed IP setups ensure your team never faces downtime or database speed lags.</p>
                </div>
                <div class="p-8 bg-white/5 rounded-3xl border border-white/10 hover:border-primary/30 transition-all duration-300 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white">Daily Snapshots & Backups</h4>
                    <p class="text-slate-400 font-medium">Automatic daily offsite vaults mirroring protects your account files from local disaster or accidental deletion.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Technical Specifications Section -->
    <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 opacity-30 pattern-grid-lg"></div>
        <div class="container mx-auto max-w-6xl">
            <div class="flex flex-col lg:flex-row gap-24 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Technical Specifications</span>
                    <h2 class="text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Powered by <br><span class="text-success">Oracle Cloud.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        DigiCloud Infrastructure runs on secure Oracle Cloud Infrastructure (OCI), delivering low-latency connections, absolute data privacy, and optimized hardware configurations.
                    </p>
                    <ul class="space-y-6">
                        <?php foreach(['Daily Automated Snapshots & Backups', 'Localized Server Clusters (India Region)', 'Complete Client Partition Isolation', 'Dedicated System Resource Allocation'] as $spec): ?>
                        <li class="flex items-center gap-4 text-white font-bold text-base tracking-widest border-l-4 border-success pl-6">
                            <?php echo $spec; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 sm:p-12 rounded-[2.5rem] sm:rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute inset-0 bg-success/10 translate-y-full group-hover:translate-y-0 transition-transform duration-1000"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10">System Architecture</h4>
                        <div class="space-y-6 sm:space-y-8 relative z-10">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-500 text-sm sm:text-xs font-black tracking-widest">Platform</span>
                                <span class="text-white font-bold text-sm sm:text-base">Oracle Cloud Infrastructure</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-500 text-sm sm:text-xs font-black tracking-widest">Storage</span>
                                <span class="text-white font-bold text-sm sm:text-base">NVMe SSD Enterprise</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-500 text-sm sm:text-xs font-black tracking-widest">Connectivity</span>
                                <span class="text-white font-bold text-sm sm:text-base">Low Latency Multi-Homed IP</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-500 text-sm sm:text-xs font-black tracking-widest">Security</span>
                                <span class="text-white font-bold text-sm sm:text-base">TLS 1.3 / AES-256 Encryption</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-4xl">
            <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-16 text-center tracking-tight">Cloud Infrastructure FAQ</h2>
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'How secure is TallyPrime on Cloud?' => 'Very secure. Each client runs in an isolated VM sandbox database, meaning there is no data crossover. In addition, we use TLS 1.3 data transfer encryption and strict firewalls to keep your database protected.',
                    'Can we migrate our existing Tally custom files (TCP)?' => 'Yes, all Tally customization TCP files, company transaction vouchers, and existing settings will be migrated seamlessly by our team during setup.',
                    'Is RDP or Web client better for connecting?' => 'Both work well. Web browsers are best for quick reports on mobile devices and tablet access, while RDP is best for continuous data entry tasks.',
                    'Do you provide IT maintenance for the cloud server?' => 'Yes, managed IT maintenance, daily backups, disaster recovery snapshots, and 24/7 server monitoring are provided at no extra cost.',
                    'Will my business experience downtime during migration?' => 'We coordinate migrations during off-market hours or weekends, ensuring transition runs with near-zero business downtime.',
                    'How long does the migration process take?' => 'Depending on the size of your Tally database directories, migrations are completed in 2 to 4 hours.',
                    'How are automated backups configured?' => 'We map automated, encrypted backup scripts to run daily, mirroring changes to separate offsite cloud vaults.'
                ];
                $idx = 1;
                foreach($faqs as $q => $a): ?>
                <div class="border border-slate-100 rounded-xl overflow-hidden transition-all duration-500 shadow-sm" :class="active === <?php echo $idx; ?> ? 'border-primary/20 bg-slate-50' : ''">
                    <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" class="w-full flex justify-between items-center p-8 text-left outline-none group">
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
