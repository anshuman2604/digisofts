<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Official Service Deployment
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Installation.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Professional installation and configuration of <span class="normal-case">TallyPrime</span>. We ensure your business management software is set up correctly for maximum performance and security.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#process" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Get Started</a>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="flex flex-col lg:flex-row gap-20 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">System Requirements</h2>
                    <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight">Is Your PC <span class="text-primary">Ready?</span></h3>
                    <p class="text-slate-500 text-xl font-medium leading-relaxed mb-12">
                        Before we begin the installation, ensure your system meets the official technical specifications for a lag-free experience.
                    </p>
                    <div class="space-y-4">
                        <?php 
                        $specs = [
                            'Processor' => '64-bit processor (Core i3 or higher)',
                            'Operating System' => 'Windows 7 or later (64-bit)',
                            'Memory (RAM)' => 'Minimum 512 MB (4 GB recommended)',
                            'Hard Disk' => '512 MB available space for application'
                        ];
                        foreach($specs as $label => $val): ?>
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center p-6 sm:p-8 gap-4 sm:gap-0 bg-slate-50 rounded-[2rem] border border-slate-100 group hover:border-primary/20 transition-all">
                            <span class="text-sm font-black text-slate-400 tracking-widest"><?php echo $label; ?></span>
                            <span class="text-slate-900 font-bold text-lg"><?php echo $val; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-slate-950 rounded-[3rem] p-6 md:p-12 shadow-2xl relative overflow-hidden group border-t-8 border-primary">
                        <div class="absolute inset-0 bg-primary/5 opacity-40 pattern-grid-lg"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 text-center">Installation Checkpoint</h4>
                        <div class="space-y-8 relative z-10">
                            <div class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center text-primary font-bold">1</div>
                                <p class="text-slate-400 text-xl font-bold tracking-tight">Administrator rights are required to install and register <span class="normal-case">TallyPrime</span>.</p>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center text-primary font-bold">2</div>
                                <p class="text-slate-400 text-xl font-bold tracking-tight">Active internet connection is needed for license activation and renewal.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="process" class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Step-by-Step Guide</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Seamless <span class="text-primary">Setup.</span></h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="p-6 md:p-10 bg-white rounded-[2.5rem] border border-slate-100 group hover:shadow-2xl transition-all duration-500">
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-black mb-8">01</div>
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4">Download Setup</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Download the latest `setup.exe` from the official Tally Solutions portal. This ensures you have the latest features and statutory patches.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-white rounded-[2.5rem] border border-slate-100 group hover:shadow-2xl transition-all duration-500">
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-black mb-8">02</div>
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4">Run & Install</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Execute setup and follow the Install Manager to configure the application path, shortcuts, and startup preferences.</p>
                </div>
                
                <div class="p-6 md:p-10 bg-white rounded-[2.5rem] border border-slate-100 group hover:shadow-2xl transition-all duration-500">
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-black mb-8">03</div>
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4">License Sync</h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium">Activate a new license or reactivate an existing one using your Tally.NET ID. Ensure your firewall allows Tally connectivity.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-secondary/5 opacity-30 pattern-grid-lg"></div>
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-24 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-secondary font-black text-xs tracking-[0.5em] mb-6 block">Activation Protocols</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Activate Your <br><span class="text-secondary text-left">License.</span></h2>
                    <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
                        Setting up your license correctly is critical for data security and accessing connected services. We help you navigate the Tally.NET ecosystem with ease.
                    </p>
                    <div class="space-y-6">
                        <div class="p-6 sm:p-8 bg-white/5 rounded-2xl border border-white/10 group hover:border-secondary/30 transition-all">
                            <h5 class="text-secondary font-black text-xs tracking-widest mb-4">New License Activation</h5>
                            <p class="text-slate-400 text-xl font-bold leading-relaxed tracking-tight">Enter Serial Number and Activation Key to receive your Unlock Key via email. We ensure your admin email is correctly mapped for future recoveries.</p>
                        </div>
                        <div class="p-6 sm:p-8 bg-white/5 rounded-2xl border border-white/10 group hover:border-secondary/30 transition-all">
                            <h5 class="text-secondary font-black text-xs tracking-widest mb-4">Reactivation Service</h5>
                            <p class="text-slate-400 text-xl font-bold leading-relaxed tracking-tight">Moving to a new PC? Use your Tally.NET ID and Password to reactivate instantly. We assist in surrendering the old license to prevent conflicts.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 text-center border-t-8 border-secondary rounded-[3rem] relative overflow-hidden backdrop-blur-sm">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-secondary/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 relative z-10">Multi-User Setup</h4>
                        <p class="text-slate-400 text-xl font-bold leading-relaxed mb-10 tracking-tight relative z-10">Configuring Tally Gateway Server and setting up client-server architecture requires expert precision for optimal speed.</p>
                        <a href="/contact.php?service=installation" class="inline-block bg-secondary text-white px-10 py-5 rounded-xl font-black text-sm tracking-widest hover:bg-secondary/80 transition-all relative z-10">Request Installation Support</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Common Inquiries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Installation <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'What is the difference between <span class="normal-case">TallyPrime</span> and Tally.ERP 9?' => '<span class="normal-case">TallyPrime</span> is the successor to Tally.ERP 9, featuring a more intuitive interface, improved navigation, and advanced features like multitasking and e-invoicing.',
                    'Can I use my existing Tally.ERP 9 data in <span class="normal-case">TallyPrime</span>?' => 'Yes, your Tally.ERP 9 data is 100% compatible with <span class="normal-case">TallyPrime</span>. We provide assistance in the simple data migration process.',
                    'How long does the installation take?' => 'A standard installation and license activation usually take less than 30 minutes. Complex multi-user server setups may take longer.',
                    'Can I access <span class="normal-case">TallyPrime</span> on a Mac?' => 'While <span class="normal-case">TallyPrime</span> is a Windows application, you can access it on a Mac using our DigiCloud Hosting solutions.',
                    'What is the cost of installation?' => 'Installation support is free for new customers who purchase a <span class="normal-case">TallyPrime</span> license through us. For existing users, we offer affordable on-demand setup services.'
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

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Ready to <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Deploy?</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Ensure your <span class="normal-case">TallyPrime</span> installation is handled by experts.</p>
            <div class="flex justify-center">
                <a href="/contact.php" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Connect Now</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


