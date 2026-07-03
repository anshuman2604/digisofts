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
          Industrial Scale Intelligence
        </span>

        <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white leading-tight mb-8 tracking-tight">
          Manufacturing <span class="bg-gradient-to-r from-primary via-blue-400 to-indigo-400 bg-clip-text text-transparent">Excellence</span>
        </h1>
        <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
          Mastering the complexities of modern production requires more than just accounting. We deploy enterprise-grade TallyPrime ecosystems designed for precision engineering and industrial scale.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
          <a href="#challenge" class="bg-gradient-to-r from-primary to-blue-700 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:opacity-90 hover:scale-[1.02] transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Explore Challenge</a>
          <a href="/contact.php?solution=manufacturing" class="bg-white/5 border border-white/10 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:bg-white/10 transition-all flex items-center justify-center gap-3 active:scale-95 backdrop-blur-md">Request Free Demo</a>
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
            The Chaos of Manual WIP
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Most manufacturing units struggle with fragmented data. Inaccurate Bill of Materials (BOM) leads to over-procurement or sudden stock-outs, while manual tracking of Work-in-Progress (WIP) makes it impossible to know the exact stage of production for high-value orders.
          </p>
          <div class="relative bg-white border-l-4 border-red-500 p-8 rounded-r-3xl shadow-sm">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Without real-time job costing, manufacturers often discover their actual production costs only at the end of the financial year, leading to hidden losses on supposedly profitable orders."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Compliance also becomes a bottleneck. Managing batch-wise traceability for raw materials, tracking scrap-to-finished-good ratios, and ensuring GST-ready e-invoices for bulk dispatches requires a unified digital heartbeat that traditional spreadsheets simply cannot provide.
          </p>
        </div>
        <div class="lg:col-span-5">
          <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-500/5 rounded-full blur-2xl"></div>
            <svg class="w-full h-64 text-red-500" viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="20" y="20" width="160" height="80" rx="12" fill="currentColor" fill-opacity="0.03" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
              <rect x="35" y="45" width="30" height="20" rx="4" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5"/>
              <rect x="85" y="45" width="30" height="20" rx="4" fill="#ef4444" fill-opacity="0.1" stroke="#ef4444" stroke-width="1.5"/>
              <rect x="135" y="45" width="30" height="20" rx="4" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5" stroke-opacity="0.3"/>
              <path d="M65 55H85" stroke="#ef4444" stroke-width="1.5" stroke-dasharray="4 4"/>
              <path d="M115 55H135" stroke="#64748b" stroke-width="1.5" stroke-dasharray="4 4" stroke-opacity="0.3"/>
              <circle cx="85" cy="45" r="5" fill="#ef4444"/>
              <text x="85" y="49" fill="white" font-size="5" font-weight="bold" text-anchor="middle">!</text>
              <text x="50" y="78" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Raw Material</text>
              <text x="100" y="78" fill="#ef4444" font-size="6" font-weight="bold" text-anchor="middle">WIP Bottleneck</text>
              <text x="150" y="78" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle" fill-opacity="0.5">Finished Goods</text>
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
              <rect x="25" y="45" width="35" height="25" rx="6" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1.5"/>
              <rect x="82" y="45" width="35" height="25" rx="6" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <rect x="140" y="45" width="35" height="25" rx="6" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1.5"/>
              <path d="M60 57.5H82" stroke="#28a745" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M77 53.5L82 57.5L77 61.5" stroke="#28a745" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M117 57.5H140" stroke="#004085" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M135 53.5L140 57.5L135 61.5" stroke="#004085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <text x="42.5" y="83" fill="#94a3b8" font-size="6" font-weight="bold" text-anchor="middle">BOM Stage</text>
              <text x="100" y="83" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">Job Costing WIP</text>
              <text x="157.5" y="83" fill="#94a3b8" font-size="6" font-weight="bold" text-anchor="middle">Dispatch MIS</text>
              <text x="100" y="28" fill="#38bdf8" font-size="7" font-weight="bold" text-anchor="middle">TallyPrime MRP Core</text>
            </svg>
          </div>
        </div>
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-primary tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
            Our Solution
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            Unified Smart MRP
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Digisoft transforms TallyPrime into a specialized Manufacturing Resource Planning (MRP) engine. We implement multi-level BOMs that factor in scrap ratios, by-products, and co-products, ensuring your material requirement forecasting is 100% accurate.
          </p>
          <div class="relative bg-slate-50 border-l-4 border-primary p-8 rounded-r-3xl">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "By integrating production journals directly with financial accounts, we eliminate the gap between the shop floor and the back office, providing real-time P&L per production batch."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Our implementation includes advanced godown management for WIP tracking, automated reorder level alerts for critical components, and full batch-wise traceability. We don't just set up software; we build a scalable digital infrastructure that grows with your industrial ambitions.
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
          'Multi-Level BOM' => [
            'desc' => 'Define sub-assemblies and complex component structures with automated cost roll-ups for accurate pricing.',
            'icon' => '<path d="M12 4v16m8-8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
          ],
          'Production Forecasting' => [
            'desc' => 'Generate raw material requirement reports based on pending orders and minimum stock levels.',
            'icon' => '<path d="M9 17v-2m3 2v-4m3 4v-6m2 10H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Job Costing & MIS' => [
            'desc' => 'Track every rupee spent on labor, electricity, and materials per job card for total margin clarity.',
            'icon' => '<path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 11v-1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
          ],
          'Batch-wise Traceability' => [
            'desc' => 'Full forward and backward tracking from raw material receipt to final customer dispatch.',
            'icon' => '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'WIP Godown Management' => [
            'desc' => 'Real-time visibility into material held at different production stages across multiple locations.',
            'icon' => '<rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>'
          ],
          'Scrap & By-Product Logic' => [
            'desc' => 'Automated accounting for production losses and value-added by-products for accurate inventory.',
            'icon' => '<path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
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
          <h2 class="text-3xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">The Factory <span class="bg-gradient-to-r from-success to-emerald-400 bg-clip-text text-transparent">of Tomorrow</span></h2>
          <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
            Modern manufacturers don't just compete on product quality; they compete on data efficiency. Digisoft ensures your data is your greatest asset.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative z-10">
            <?php foreach(['Real-time WIP Tracking', 'Accurate Job Costing', 'Waste & Scrap Control', 'Automated MRP Cycles'] as $point): ?>
            <div class="flex items-center gap-4 text-white font-bold text-base border-l-2 border-success pl-6">
              <?php echo $point; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
          <div class="bg-white/5 p-12 rounded-[2.5rem] border border-white/10 backdrop-blur-md relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
            <h4 class="text-white font-semibold text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 uppercase text-center">Production Index</h4>
            <div class="grid grid-cols-2 gap-8 relative z-10">
              <div class="text-center border-r border-white/5">
                <div class="text-4xl font-extrabold text-success mb-2">100%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Material Traceability</p>
              </div>
              <div class="text-center">
                <div class="text-4xl font-extrabold text-success mb-2">15%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Avg. Cost Reduction</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-50 text-center">
    <div class="container mx-auto max-w-4xl">
      <h2 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tight leading-tight">Build Smarter <span class="text-primary">Factories</span></h2>
      <p class="text-slate-500 text-xl md:text-xl font-medium mb-16 leading-relaxed max-w-2xl mx-auto">Modernize your manufacturing workflow today.</p>
      <div class="flex justify-center">
        <a href="/contact.php?solution=manufacturing" class="bg-gradient-to-r from-primary to-blue-700 text-white px-12 py-6 rounded-2xl font-bold text-lg hover:opacity-95 transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Request Industrial Free Demo</a>
      </div>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>
