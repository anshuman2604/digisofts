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
          Supply Chain Intelligence
        </span>

        <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white leading-tight mb-8 tracking-tight">
          Distribution <span class="bg-gradient-to-r from-primary via-blue-400 to-indigo-400 bg-clip-text text-transparent">Excellence</span>
        </h1>
        <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
          Connect your entire network. We deploy TallyPrime supply chain ecosystems designed for multi-godown visibility, real-time stock-in-transit tracking, and automated fulfillment.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
          <a href="#challenge" class="bg-gradient-to-r from-primary to-blue-700 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:opacity-90 hover:scale-[1.02] transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Explore Challenge</a>
          <a href="/contact.php?solution=distribution" class="bg-white/5 border border-white/10 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:bg-white/10 transition-all flex items-center justify-center gap-3 active:scale-95 backdrop-blur-md">Request Free Demo</a>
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
            The Void of Transit Data
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            For large-scale distributors, the greatest challenge is the "Inventory Blind Spot." Stock that has left the factory but not yet reached the regional godown often exists in a data vacuum. Manual tracking of stock journals across multiple locations leads to overstocking in some zones and lost sales in others.
          </p>
          <div class="relative bg-white border-l-4 border-red-500 p-8 rounded-r-3xl shadow-sm">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Inaccurate reorder levels and failure to track batch-wise expiry (FEFO) can result in up to 15% inventory wastage annually for FMCG and Pharma distributors."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Managing complex logistics—including route-wise dispatch, transporter tracking, and multi-state GST compliance—requires more than basic accounting. It demands a unified supply chain core that can provide a real-time, consolidated view of global inventory at any given second.
          </p>
        </div>
        <div class="lg:col-span-5">
          <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-500/5 rounded-full blur-2xl"></div>
            <svg class="w-full h-64 text-red-500" viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="20" y="20" width="160" height="80" rx="12" fill="currentColor" fill-opacity="0.03" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
              <circle cx="40" cy="60" r="12" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5"/>
              <circle cx="160" cy="60" r="12" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.5" stroke-opacity="0.4"/>
              <rect x="85" y="48" width="30" height="18" rx="3" fill="#ef4444" fill-opacity="0.1" stroke="#ef4444" stroke-width="1.5"/>
              <path d="M52 60H85" stroke="#ef4444" stroke-width="1" stroke-dasharray="3 3"/>
              <path d="M115 60H148" stroke="#64748b" stroke-width="1" stroke-dasharray="3 3" stroke-opacity="0.4"/>
              <circle cx="100" cy="57" r="5" fill="#ef4444"/>
              <text x="100" y="61" fill="white" font-size="5" font-weight="bold" text-anchor="middle">?</text>
              <text x="40" y="85" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">HQ Warehouse</text>
              <text x="100" y="77" fill="#ef4444" font-size="6" font-weight="bold" text-anchor="middle">In-Transit Void</text>
              <text x="160" y="85" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle" fill-opacity="0.5">Regional Depot</text>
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
              <circle cx="100" cy="35" r="12" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1.5"/>
              <rect x="94" y="29" width="12" height="12" rx="2" fill="#004085"/>
              <circle cx="45" cy="85" r="10" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <circle cx="155" cy="85" r="10" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <path d="M89 42L55 77" stroke="#28a745" stroke-width="1.2" stroke-linecap="round"/>
              <path d="M111 42L145 77" stroke="#28a745" stroke-width="1.2" stroke-linecap="round"/>
              <rect x="80" y="75" width="40" height="18" rx="4" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1" stroke-dasharray="2 2"/>
              <text x="100" y="86" fill="#38bdf8" font-size="5" font-weight="bold" text-anchor="middle">Live Transit</text>
              <text x="100" y="58" fill="#94a3b8" font-size="6" font-weight="bold" text-anchor="middle">Central Control</text>
              <text x="45" y="105" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">Godown A</text>
              <text x="155" y="105" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">Godown B</text>
            </svg>
          </div>
        </div>
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-primary tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
            Our Solution
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            Unified Supply Core
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Digisoft transforms TallyPrime into a specialized supply chain engine. We implement advanced material transfer modules that track stock status (In-Transit, Received, Pending) across unlimited regional godowns, ensuring HQ always knows the exact location of every SKU.
          </p>
          <div class="relative bg-slate-50 border-l-4 border-primary p-8 rounded-r-3xl">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Our automated reorder intelligence uses historic consumption data to generate draft purchase orders, ensuring your warehouses are never under or over-stocked."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Our distribution solution includes FEFO-based inventory allocation (First Expired, First Out), route-wise sales tracking for delivery vehicles, and seamless multi-GSTIN reporting for inter-state operations. We provide the logistics MIS needed to optimize your transportation costs and accelerate your fulfillment cycles.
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
          'Multi-Godown Sync' => [
            'desc' => 'Real-time visibility into inventory held across factories, regional warehouses, and distributors.',
            'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/>'
          ],
          'Transit Tracking' => [
            'desc' => 'Automated monitoring of material dispatched from source but not yet received at the destination.',
            'icon' => '<path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" stroke="currentColor" stroke-width="2"/><path d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0 0h6l2-3V8a1 1 0 00-1-1h-7v9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'FEFO Expiry Logic' => [
            'desc' => 'Intelligent stock selection during invoicing to ensure items nearing expiry are sold first.',
            'icon' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
          ],
          'Auto-Reorder Engine' => [
            'desc' => 'Alerts and automated PO generation based on minimum stock and reorder point thresholds.',
            'icon' => '<path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Logistics & Route MIS' => [
            'desc' => 'Assign orders to specific transporters or routes for optimized delivery and cost tracking.',
            'icon' => '<path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Consolidated Group MIS' => [
            'desc' => 'Drill-down from a national Balance Sheet to a single voucher in a regional warehouse instantly.',
            'icon' => '<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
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
          <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block uppercase">Supply Chain ROI</span>
          <h2 class="text-3xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">Unify Your <span class="bg-gradient-to-r from-success to-emerald-400 bg-clip-text text-transparent">Enterprise</span></h2>
          <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
            In distribution, timing is everything. Our solutions ensure your stock moves at the right speed, from the right warehouse, to the right customer.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative z-10">
            <?php foreach(['Real-time Transit Tracking', 'Zero Stockout Risk', 'Automated Bulk Fulfillment', 'Route Optimization MIS'] as $point): ?>
            <div class="flex items-center gap-4 text-white font-bold text-base border-l-2 border-success pl-6">
              <?php echo $point; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
          <div class="bg-white/5 p-12 rounded-[2.5rem] border border-white/10 backdrop-blur-md relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
            <h4 class="text-white font-semibold text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 uppercase text-center">Efficiency Stats</h4>
            <div class="grid grid-cols-2 gap-8 relative z-10">
              <div class="text-center border-r border-white/5">
                <div class="text-4xl font-extrabold text-success mb-2">35%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Inventory Turnover</p>
              </div>
              <div class="text-center">
                <div class="text-4xl font-extrabold text-success mb-2">0%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Dead Stock Risk</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-50 text-center">
    <div class="container mx-auto max-w-4xl">
      <h2 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tight leading-tight">Streamline Your <span class="text-primary">Chain</span></h2>
      <p class="text-slate-500 text-xl md:text-xl font-medium mb-16 leading-relaxed max-w-2xl mx-auto">Transform your distribution model today.</p>
      <div class="flex justify-center">
        <a href="/contact.php?solution=distribution" class="bg-gradient-to-r from-primary to-blue-700 text-white px-12 py-6 rounded-2xl font-bold text-lg hover:opacity-95 transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Request Distribution Free Demo</a>
      </div>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>
