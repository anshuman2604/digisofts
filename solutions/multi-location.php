<?php include '../includes/head.php'; ?>
<?php include '../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
  
  <section class="relative pt-16 md:pt-24 pb-12 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,_var(--tw-gradient-stops))] from-primary/30 via-slate-950/90 to-slate-950 opacity-90"></div>
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff03_1px,transparent_1px),linear-gradient(to_bottom,#ffffff03_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary/20 rounded-full blur-[128px]"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-secondary/15 rounded-full blur-[128px]"></div>

    <div class="container mx-auto relative z-10 text-center">
      <div data-animate="fade-up" class="">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-slate-300 font-semibold text-sm tracking-[0.3em] uppercase mb-8 backdrop-blur-md">
          <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
          Unified Global Operations
        </span>

        <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white leading-tight mb-8 tracking-tight">
          Enterprise <span class="bg-gradient-to-r from-primary via-blue-400 to-indigo-400 bg-clip-text text-transparent">Unification</span>
        </h1>
        <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
          Eliminate the distance. We deploy centralized TallyPrime architectures that unify your branches, factories, and warehouses into a single, real-time digital heartbeat.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
          <a href="#challenge" class="bg-gradient-to-r from-primary to-blue-700 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:opacity-90 hover:scale-[1.02] transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Explore Challenge</a>
          <a href="/contact.php?solution=multibranch" class="bg-white/5 border border-white/10 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:bg-white/10 transition-all flex items-center justify-center gap-3 active:scale-95 backdrop-blur-md">Request Free Demo</a>
        </div>
      </div>
    </div>
  </section>

  <section id="challenge" class="py-12 md:py-20 px-4 bg-slate-50 relative overflow-hidden">
    <div class="container mx-auto max-w-7xl">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-red-500 tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-red-500"></span>
            The Problem
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            The Chaos of Data Silos
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            For multi-location enterprises, the "Data Silo" effect is the primary barrier to growth. When each branch maintains its own local database, the Head Office discovery of financial positions is always delayed by days or weeks. This lag leads to inefficient capital allocation, missed collection targets, and invisible inventory leakages.
          </p>
          <div class="relative bg-white border-l-4 border-red-500 p-8 rounded-r-3xl shadow-sm">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Manual data synchronization is a high-risk activity; one missed 'sync file' or a duplicate import can corrupt the entire consolidated group report."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Furthermore, managing different GST registrations across states and ensuring uniform ledger/item standards across all locations manually is a logistical nightmare. Enterprises need a centralized "Single Version of Truth" where every entry made at a remote factory is instantly visible at the boardroom dashboard.
          </p>
        </div>
        <div class="lg:col-span-5">
          <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-500/5 rounded-full blur-2xl"></div>
            <svg class="w-full h-64 text-red-500" viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="20" y="20" width="160" height="80" rx="12" fill="currentColor" fill-opacity="0.03" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
              <circle cx="40" cy="50" r="10" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5"/>
              <circle cx="100" cy="80" r="10" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5"/>
              <circle cx="160" cy="50" r="10" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5"/>
              <path d="M50 50L90 75" stroke="#ef4444" stroke-width="1.5" stroke-dasharray="3 3"/>
              <path d="M150 50L110 75" stroke="#ef4444" stroke-width="1.5" stroke-dasharray="3 3"/>
              <circle cx="70" cy="62" r="5" fill="#ef4444"/>
              <text x="70" y="66" fill="white" font-size="5" font-weight="bold" text-anchor="middle">!</text>
              <circle cx="130" cy="62" r="5" fill="#ef4444"/>
              <text x="130" y="66" fill="white" font-size="5" font-weight="bold" text-anchor="middle">!</text>
              <text x="40" y="72" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Branch A</text>
              <text x="160" y="72" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Branch B</text>
              <text x="100" y="99" fill="#ef4444" font-size="6" font-weight="bold" text-anchor="middle">Delayed HQ Sync</text>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-white relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary/[0.01] to-transparent pointer-events-none"></div>
    <div class="container mx-auto max-w-7xl relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
        <div class="lg:col-span-5 order-last lg:order-first">
          <div class="bg-slate-950 border border-white/5 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden group">
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-primary/10 rounded-full blur-2xl"></div>
            <svg class="w-full h-64 text-primary" viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="10" y="10" width="180" height="100" rx="16" fill="currentColor" fill-opacity="0.03" stroke="currentColor" stroke-width="1" stroke-opacity="0.1"/>
              <rect x="75" y="25" width="50" height="30" rx="8" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1.5"/>
              <circle cx="100" cy="40" r="6" fill="#004085" fill-opacity="0.3"/>
              <circle cx="40" cy="85" r="10" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <circle cx="100" cy="85" r="10" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <circle cx="160" cy="85" r="10" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <path d="M45 76L76 52" stroke="#28a745" stroke-width="1.2" stroke-linecap="round"/>
              <path d="M100 75V55" stroke="#28a745" stroke-width="1.2" stroke-linecap="round"/>
              <path d="M155 76L124 52" stroke="#28a745" stroke-width="1.2" stroke-linecap="round"/>
              <text x="100" y="18" fill="#38bdf8" font-size="6" font-weight="bold" text-anchor="middle">DigiCloud Live DB</text>
              <text x="40" y="105" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">Branch A</text>
              <text x="100" y="105" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">HQ Office</text>
              <text x="160" y="105" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">Warehouse</text>
            </svg>
          </div>
        </div>
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-primary tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
            Our Solution
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            Centralized Cloud Hub
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Digisoft transforms multi-location management using a "Cloud-First" approach. We host your TallyPrime on a centralized DigiCloud server, allowing every branch to work on the same live data file simultaneously. This eliminates the need for manual synchronization entirely.
          </p>
          <div class="relative bg-slate-50 border-l-4 border-primary p-8 rounded-r-3xl">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Our architecture ensures that consolidated Balance Sheets, P&L, and Multi-GST reports for the entire group are available in real-time, 24/7."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Our solution includes centralized security controls, standardized master management from HQ, and real-time inventory visibility across all regional warehouses. We provide the enterprise-grade infrastructure needed to run a national or global business with the same ease as a single-office operation, ensuring total data integrity and administrative control.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom,_var(--tw-gradient-stops))] from-primary/10 via-slate-950/90 to-slate-950 opacity-90"></div>
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff03_1px,transparent_1px),linear-gradient(to_bottom,#ffffff03_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>
    
    <div class="container mx-auto max-w-7xl relative z-10">
      <div class="text-center mb-20">
        <span class="text-sm font-semibold text-primary tracking-[0.4em] uppercase mb-4 block">Analytical Power</span>
        <h2 class="text-3xl md:text-6xl font-extrabold text-white tracking-tight">Core <span class="bg-gradient-to-r from-primary to-blue-400 bg-clip-text text-transparent">Capabilities</span></h2>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php 
        $capabilities = [
          'Live Data Unification' => [
            'desc' => 'Eliminate manual sync. All branches work on a single, centralized cloud data file in real-time.',
            'icon' => '<path d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Consolidated Group MIS' => [
            'desc' => 'One-click access to aggregated financial and inventory reports for the entire corporate group.',
            'icon' => '<path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Multi-GSTIN Management' => [
            'desc' => 'Handle multiple state registrations within a single company for streamlined statutory compliance.',
            'icon' => '<path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'HQ Master Control' => [
            'desc' => 'Standardize ledgers and items from the Head Office to ensure consistency across all branches.',
            'icon' => '<path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Regional Inventory View' => [
            'desc' => 'Real-time visibility into stock levels at any branch or warehouse for optimized procurement.',
            'icon' => '<path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke="currentColor" stroke-width="2"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Granular Security' => [
            'desc' => 'Define user-wise access levels. Ensure branch staff only see their relevant data while HQ sees everything.',
            'icon' => '<path d="M9 12a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H2zm18-8h2m-2-4h4m-4 8h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ]
        ];
        foreach($capabilities as $title => $data): ?>
        <div class="bg-slate-900/40 border border-slate-800/80 p-8 rounded-3xl hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 shadow-lg hover:shadow-primary/5 group">
          <div class="w-12 h-12 rounded-2xl bg-primary/10 border border-primary/20 text-primary flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-all">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <?php echo $data['icon']; ?>
            </svg>
          </div>
          <h4 class="text-xl font-bold text-white mb-4"><?php echo $title; ?></h4>
          <p class="text-slate-400 text-xl leading-relaxed font-medium"><?php echo $data['desc']; ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden border-t border-white/5">
    <div class="absolute inset-0 bg-primary/5 opacity-30"></div>
    <div class="container mx-auto max-w-7xl">
      <div class="flex flex-col lg:flex-row gap-24 items-center">
        <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
          <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block uppercase">Strategic ROI</span>
          <h2 class="text-3xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">Command Your <span class="bg-gradient-to-r from-success to-emerald-400 bg-clip-text text-transparent">Enterprise</span></h2>
          <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
            Distance is no longer a barrier to data accuracy. Unify your geographically dispersed business into a single digital heartbeat.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative z-10">
            <?php foreach(['Real-time Branch Sync', 'Consolidated Financials', 'Unified Inventory Core', 'Centralized HQ Control'] as $point): ?>
            <div class="flex items-center gap-4 text-white font-bold text-base border-l-2 border-success pl-6">
              <?php echo $point; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
          <div class="bg-white/5 p-12 rounded-[2.5rem] border border-white/10 backdrop-blur-md relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
            <h4 class="text-white font-semibold text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 uppercase text-center">Business Reach</h4>
            <div class="grid grid-cols-2 gap-8 relative z-10">
              <div class="text-center border-r border-white/5">
                <div class="text-4xl font-extrabold text-success mb-2">∞</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Branch Capacity</p>
              </div>
              <div class="text-center">
                <div class="text-4xl font-extrabold text-success mb-2">100%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Data Unification</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-50 text-center">
    <div class="container mx-auto max-w-4xl">
      <h2 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tight leading-tight">Unify Your <span class="text-primary">Footprint</span></h2>
      <p class="text-slate-500 text-xl md:text-xl font-medium mb-16 leading-relaxed max-w-2xl mx-auto">Connect your branches and start working in real-time.</p>
      <div class="flex justify-center">
        <a href="/contact.php?solution=multibranch" class="bg-gradient-to-r from-primary to-blue-700 text-white px-12 py-6 rounded-2xl font-bold text-lg hover:opacity-95 transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Request Enterprise Free Demo</a>
      </div>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>
