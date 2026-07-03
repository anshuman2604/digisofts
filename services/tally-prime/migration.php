<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Secure Data Transition
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Migration.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Professional migration services to move your business data from Tally.ERP 9 or legacy systems to the latest version of <span class="normal-case">TallyPrime</span> with 100% accuracy.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#migration-steps" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Migration Roadmap</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="migration-steps" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Execution Plan</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Safe & <span class="text-primary">Reliable.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    We ensure a zero-data-loss migration using official Tally protocols and rigorous post-migration verification for Masters, Vouchers, and Balances.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <div class="text-3xl mb-8 group-hover:scale-110 transition-transform">📦</div>
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4">Pre-Migration</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Full backup of existing Tally.ERP 9 data and verification of TSS validity. We also perform a 'Repair' on the old data to ensure a clean source.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <div class="text-3xl mb-8 group-hover:scale-110 transition-transform">🔄</div>
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4">Data Conversion</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Seamless conversion of 5-digit company folders to new 6-digit <span class="normal-case">TallyPrime</span> Release formats, handling any database schema upgrades automatically.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <div class="text-3xl mb-8 group-hover:scale-110 transition-transform">✅</div>
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4">Verification</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Detailed comparison of Trial Balance, Daybooks, and P&L accounts to ensure absolute consistency between the old and new systems.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Transition Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Migration <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Will I lose my old Tally.ERP 9 data after migrating to <span class="normal-case">TallyPrime</span>?' => 'No. Migration creates a new 6-digit company folder while leaving your original 5-digit Tally.ERP 9 folder untouched. Your old data remains safe and accessible.',
                    'How long does the migration process take?' => 'The conversion itself takes a few minutes per company, but the pre-migration cleanup and post-migration verification can take 2-4 hours depending on data volume.',
                    'Can I migrate directly from Tally 7.2 or 9.0?' => 'Direct migration to <span class="normal-case">TallyPrime</span> is supported from Tally.ERP 9. For older versions like 7.2, a two-step process is required. Our team handles this multi-stage transition for you.',
                    'What happens to my customized TDLs during migration?' => 'Most TDLs need to be re-compiled or updated for <span class="normal-case">TallyPrime</span> architecture. We review your existing customizations and provide compatibility fixes.',
                    'Is active TSS mandatory for migration?' => 'Yes, a valid Tally Software Services (TSS) subscription is required to upgrade your license and perform the official data migration to <span class="normal-case">TallyPrime</span>.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Technical Integrity</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Why Experts <br><span class="text-success text-left">Matter.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Migrating to newer releases (like 3.0 or 4.0) involves complex changes in GST logic and data structures.
                    </p>
                    <ul class="space-y-6">
                        <?php foreach(['Handling Uncertain GST Transactions', 'Multi-GST Registration Sync', 'Voucher Numbering Alignment', 'Master Data Sanitization'] as $point): ?>
                        <li class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $point; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 text-center">Compatibility Map</h4>
                        <div class="space-y-4 relative z-10">
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">From Tally.ERP 9</span>
                                <span class="text-success font-bold text-base">Direct Migration</span>
                            </div>
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">From Tally 7.2 / 9</span>
                                <span class="text-white font-bold text-base">Two-Step Required</span>
                            </div>
                            <div class="flex justify-between items-center p-4 border-b border-white/5">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Legacy Data</span>
                                <span class="text-white font-bold text-base">Professional Cleanup</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Upgrade <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Safely.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Ensure your data is migrated by certified <span class="normal-case">TallyPrime</span> engineers.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=migration" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Get Migration Quote</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


