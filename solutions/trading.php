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
          Velocity Trade Systems
        </span>

        <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white leading-tight mb-8 tracking-tight">
          Trading <span class="bg-gradient-to-r from-primary via-blue-400 to-indigo-400 bg-clip-text text-transparent">Acceleration</span>
        </h1>
        <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
          Master your margins. We deploy high-precision TallyPrime ecosystems designed to manage high-volume turnover, complex pricing matrices, and global procurement cycles.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
          <a href="#challenge" class="bg-gradient-to-r from-primary to-blue-700 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:opacity-90 hover:scale-[1.02] transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Explore Challenge</a>
          <a href="/contact.php?solution=trading" class="bg-white/5 border border-white/10 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:bg-white/10 transition-all flex items-center justify-center gap-3 active:scale-95 backdrop-blur-md">Request Free Demo</a>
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
            The Friction of Bulk Turnover
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Wholesalers and traders operate in a high-velocity, low-margin environment where data lag is the primary enemy. Managing thousands of SKUs across multiple price lists (Retail, Wholesale, HNI) manually leads to frequent billing errors and significant margin leakage.
          </p>
          <div class="relative bg-white border-l-4 border-red-500 p-8 rounded-r-3xl shadow-sm">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Delayed outstanding reports and invisible credit risks are the silent killers of trading businesses, often leading to cash flow chokes during peak procurement seasons."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Furthermore, the lack of real-time stock aging analysis often results in capital being trapped in slow-moving items, while fast-moving stockouts lead to lost customer trust. Trading success requires a system that can handle complex order-to-collection cycles with sub-second accuracy.
          </p>
        </div>
        <div class="lg:col-span-5">
          <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-500/5 rounded-full blur-2xl"></div>
            <svg class="w-full h-64 text-red-500" viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="20" y="20" width="160" height="80" rx="12" fill="currentColor" fill-opacity="0.03" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
              <circle cx="50" cy="60" r="14" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5"/>
              <circle cx="150" cy="60" r="14" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5" stroke-opacity="0.4"/>
              <path d="M64 60H136" stroke="#ef4444" stroke-width="1.5" stroke-dasharray="3 3"/>
              <circle cx="100" cy="60" r="6" fill="#ef4444"/>
              <text x="50" y="90" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Order Intake</text>
              <text x="150" y="90" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle" fill-opacity="0.5">Fulfillment</text>
              <text x="100" y="42" fill="#ef4444" font-size="6" font-weight="bold" text-anchor="middle">MARGIN LOSS</text>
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
              <rect x="30" y="30" width="55" height="18" rx="4" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1"/>
              <rect x="30" y="52" width="55" height="18" rx="4" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1"/>
              <rect x="30" y="74" width="55" height="18" rx="4" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1"/>
              <path d="M95 60H135" stroke="#28a745" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M130 55L135 60L130 65" stroke="#28a745" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <rect x="140" y="45" width="40" height="30" rx="6" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <text x="57.5" y="41" fill="#94a3b8" font-size="5" font-weight="bold" text-anchor="middle">Tier A: Retail</text>
              <text x="57.5" y="63" fill="#94a3b8" font-size="5" font-weight="bold" text-anchor="middle">Tier B: Trade</text>
              <text x="57.5" y="85" fill="#94a3b8" font-size="5" font-weight="bold" text-anchor="middle">Tier C: Promo</text>
              <text x="160" y="62" fill="#28a745" font-size="5" font-weight="bold" text-anchor="middle">Auto Price</text>
              <text x="100" y="22" fill="#38bdf8" font-size="6" font-weight="bold" text-anchor="middle">Central Price Logic</text>
            </svg>
          </div>
        </div>
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-primary tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
            Our Solution
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            Dynamic Trade Flow
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Digisoft transforms TallyPrime into a dynamic trade engine. We implement automated price-level logic that ensures the correct discount is applied the moment a customer is selected, eliminating manual pricing errors across high-volume invoices.
          </p>
          <div class="relative bg-slate-50 border-l-4 border-primary p-8 rounded-r-3xl">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Our real-time credit management dashboards alert your sales team to over-limit accounts before the order is booked, drastically reducing bad debt risks."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Our trading solution includes advanced stock aging reports, automated reorder level alerts, and comprehensive outstanding management with multi-currency support. We streamline your entire order-to-collection cycle, ensuring that your cash rotates faster and your margins remain protected.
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
          'Price Matrix Automation' => [
            'desc' => 'Set unlimited price levels with volume-based discounts that trigger automatically during billing.',
            'icon' => '<path d="M4 6h16M4 10h16M4 14h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
          ],
          'Real-time Credit Control' => [
            'desc' => 'Hard-stop orders for accounts exceeding credit limits or having overdue bills beyond thresholds.',
            'icon' => '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Stock Aging Analysis' => [
            'desc' => 'Instant identification of slow-moving inventory to optimize capital allocation and liquidation.',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
          ],
          'Order-to-Cash Sync' => [
            'desc' => 'Seamlessly track sales orders, delivery challans, and invoices to ensure zero data leakage.',
            'icon' => '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Multi-Currency Core' => [
            'desc' => 'Automated forex gain/loss calculation for international trade with integrated bank rate sync.',
            'icon' => '<path d="M3 6l3 18h12l3-18H3z" stroke="currentColor" stroke-width="2"/><path d="M12 3a9 9 0 00-9 9h18a9 9 0 00-9-9z" stroke="currentColor" stroke-width="2"/>'
          ],
          'Batch & Expiry MIS' => [
            'desc' => 'Visual trackers for stock life cycles, essential for FMCG, Electronics, and Chemical trading.',
            'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/>'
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
          <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block uppercase">Trade ROI</span>
          <h2 class="text-3xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">Maximize Your <span class="bg-gradient-to-r from-success to-emerald-400 bg-clip-text text-transparent">Cash Cycle</span></h2>
          <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
            In trading, speed is profit. Our solutions provide the MIS insights needed to move stock faster and collect payments sooner.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative z-10">
            <?php foreach(['25% Faster Fulfillment', 'Zero Pricing Errors', 'Real-time Credit Alerts', 'Comprehensive Stock MIS'] as $point): ?>
            <div class="flex items-center gap-4 text-white font-bold text-base border-l-2 border-success pl-6">
              <?php echo $point; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
          <div class="bg-white/5 p-12 rounded-[2.5rem] border border-white/10 backdrop-blur-md relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
            <h4 class="text-white font-semibold text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 uppercase text-center">Trade Velocity</h4>
            <div class="grid grid-cols-2 gap-8 relative z-10">
              <div class="text-center border-r border-white/5">
                <div class="text-4xl font-extrabold text-success mb-2">30%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Faster Turnaround</p>
              </div>
              <div class="text-center">
                <div class="text-4xl font-extrabold text-success mb-2">0%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Bad Debt Risk</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-50 text-center">
    <div class="container mx-auto max-w-4xl">
      <h2 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tight leading-tight">Accelerate Your <span class="text-primary">Trade</span></h2>
      <p class="text-slate-500 text-xl md:text-xl font-medium mb-16 leading-relaxed max-w-2xl mx-auto">Transform your trading operations today.</p>
      <div class="flex justify-center">
        <a href="/contact.php?solution=trading" class="bg-gradient-to-r from-primary to-blue-700 text-white px-12 py-6 rounded-2xl font-bold text-lg hover:opacity-95 transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Get Trading Solution</a>
      </div>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>
