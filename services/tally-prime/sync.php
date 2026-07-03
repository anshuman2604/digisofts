<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Multi-Branch Data Connectivity
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Synchronization.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Connect your head office, branches, and warehouses with seamless bidirectional data synchronization. Get real-time consolidated insights for your entire business.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#features" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Sync Capabilities</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="features" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Unified Operations</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Real-Time <span class="text-primary">Consolidation.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    <span class="normal-case">TallyPrime</span>'s synchronization technology allows you to exchange data between two or more locations effortlessly, ensuring your Head Office has the pulse of every branch.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <div class="text-3xl mb-8 group-hover:scale-110 transition-transform">🔃</div>
                    <h4 class="text-xl font-black text-slate-900 border-b border-primary/20 pb-4">Bidirectional Sync</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Flow transaction data from branches to Head Office for real-time consolidation and push centralized masters from HO to all branches for strict accounting uniformity.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:shadow-2xl transition-all duration-500">
                    <div class="text-3xl mb-8 group-hover:scale-110 transition-transform">🚀</div>
                    <h4 class="text-xl font-black text-slate-900 border-b border-primary/20 pb-4">Incremental Updates</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Only new or modified vouchers are transmitted, making the synchronization process lightning-fast and reliable even with limited or unstable internet bandwidth.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:shadow-2xl transition-all duration-500">
                    <div class="text-3xl mb-8 group-hover:scale-110 transition-transform">🏠</div>
                    <h4 class="text-xl font-black text-slate-900 border-b border-primary/20 pb-4">Centralized Masters</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Maintain a single global set of Ledgers, Stock Items, and Price Lists across all your branches to ensure standard financial reporting and inventory control.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Connectivity Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Synchronization <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'How frequent is the data synchronization in <span class="normal-case">TallyPrime</span>?' => 'Synchronization can be set to "On-Demand" or scheduled at specific intervals. Most businesses perform sync once or twice daily to keep Head Office reports updated.',
                    'Do I need a static IP for Tally synchronization?' => 'While a Static IP is recommended for a direct Client-Server setup, <span class="normal-case">TallyPrime</span> also supports "Tally.NET Sync" which works on standard dynamic IP internet connections securely.',
                    'What happens if the internet goes down during synchronization?' => '<span class="normal-case">TallyPrime</span> handles partial sync intelligently. If the connection breaks, the sync resumes from the last successfully transmitted packet once the internet is restored, ensuring no data loss.',
                    'Can I sync only specific types of data, like only Sales?' => 'Yes, <span class="normal-case">TallyPrime</span> allows for rule-based synchronization where you can filter the types of vouchers or masters that should be exchanged between locations.',
                    'Does synchronization increase my data size significantly?' => 'No, synchronization only exchanges the voucher data. The underlying Tally technology is highly optimized for incremental updates to keep data folders lean and fast.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Technical Connectivity</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Reliable Sync <br><span class="text-success text-left">Architecture.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        We configure the most suitable synchronization method based on your network infrastructure.
                    </p>
                    <ul class="space-y-6">
                        <?php foreach(['Tally.NET Secure Online Sync', 'On-Demand Asynchronous Sync', 'Private IP / Static IP Connection', 'Encrypted XML Data Transfer'] as $method): ?>
                        <li class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $method; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                         <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                         <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 text-center">Business Impact</h4>
                         <div class="space-y-6 relative z-10">
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full bg-success"></div>
                                <span class="text-slate-400 text-sm font-black">Consolidated Balance Sheets</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full bg-success"></div>
                                <span class="text-slate-400 text-sm font-black">Inter-Branch Stock Transfers</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full bg-success"></div>
                                <span class="text-slate-400 text-sm font-black">Branch-Wise Security Control</span>
                            </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Connect Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Branches.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Get real-time visibility into your multi-location operations.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=sync" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Setup Synchronization</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


