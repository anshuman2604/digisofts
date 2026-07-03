<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Real-Time Data Engine
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">Tally</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">API Services.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Connect any application to <span class="normal-case">TallyPrime</span> using native JSON/XML APIs. Build high-performance mobile apps, web portals, and CRM bridges with authorized Tally developer expertise.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#api-specs" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">View API Architecture</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="api-specs" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Developer Ecosystem</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Seamless <span class="text-primary">Data Flow.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    <span class="normal-case">TallyPrime</span>'s modernized API stack supports standard web technologies, enabling bidirectional synchronization without the traditional complexities of TDL.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php 
                $api_features = [
                    'Native JSON Support' => 'Push and pull data using standard JSON structures (Release 4.0+). No deep TDL knowledge required for web developers.',
                    'Event-Based Triggers' => 'Configure "Data Upload on Save" triggers to instantly push vouchers to your external server the moment they are created.',
                    'SDK for Mobile' => 'Utilize the Tally Authentication Library (SDK) to build secure Android/iOS apps with Tally.NET identity management.',
                    'Tally.NET Gateway' => 'A secure bridge for remote interaction, eliminating the need for static IPs or complex VPN setups for mobile devices.',
                    'Bi-directional Sync' => 'Supports both Push (POST) and Pull (GET) methods for real-time order posting and financial report fetching.',
                    'API Explorer' => 'Full access to debugging tools and schema validators for JSON/XML requests against live Tally instances.'
                ];
                foreach($api_features as $title => $desc): ?>
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4"><?php echo $title; ?></h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium"><?php echo $desc; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Integration Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">API <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Is the API available for cloud-based applications?' => 'Yes. <span class="normal-case">TallyPrime</span>\'s HTTP-based API can interact with any cloud-hosted application (SaaS, CRM, Web Portals) using standard REST-style requests.',
                    'Can we use the API to build a custom mobile app for sales?' => 'Absolutely. We provide the Tally Authentication Library (SDK) which allows mobile apps to securely connect to Tally data via the Tally.NET server.',
                    'Does the API support real-time stock updates?' => 'Yes, you can configure scheduled intervals (e.g., every 5 minutes) or use real-time triggers to keep your e-commerce or mobile app inventory in sync.',
                    'What security measures are in place for API access?' => 'Data is transferred via encrypted protocols. Access is strictly controlled through Tally.NET credentials and multi-layer authentication logic.',
                    'Do we need a separate server for the API?' => 'No, <span class="normal-case">TallyPrime</span> itself acts as the API server. For remote access, the Tally.NET Gateway provides a secure tunnel without extra infrastructure.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Modern Infrastructure</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Scalable <br><span class="text-success text-left">Connectivity.</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        Build a future-ready business ecosystem. Our API services ensure your accounting data is never siloed, acting as the heart of your entire tech stack.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Standard HTTP/HTTPS', 'JSON & XML Support', 'ODBC Data Mining', 'OAuth 2.0 Identity'] as $tech): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $tech; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10">Uptime & Reliability</h4>
                        <div class="space-y-8 relative z-10">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Protocol</span>
                                <span class="text-success font-bold text-base">REST / SOAP</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Data Speed</span>
                                <span class="text-white font-bold text-base">Sub-Second Sync</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-white/5 pb-4 gap-2 sm:gap-0">
                                <span class="text-slate-400 text-sm font-black tracking-widest">Encryption</span>
                                <span class="text-white font-bold text-base">AES-256 Bit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Open Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Data.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Connect your apps to the core of your accounting.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=api" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Get API Documentation</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


