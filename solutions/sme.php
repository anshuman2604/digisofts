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
          Business Acceleration Core
        </span>

        <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white leading-tight mb-8 tracking-tight">
          SME <span class="bg-gradient-to-r from-primary via-blue-400 to-indigo-400 bg-clip-text text-transparent">Growth Engine</span>
        </h1>
        <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
          Focus on your vision, not your vouchers. We deploy simple, high-performance TallyPrime ecosystems that allow entrepreneurs to automate compliance and master their cash flow.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
          <a href="#challenge" class="bg-gradient-to-r from-primary to-blue-700 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:opacity-90 hover:scale-[1.02] transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Explore Challenge</a>
          <a href="/contact.php?solution=sme" class="bg-white/5 border border-white/10 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:bg-white/10 transition-all flex items-center justify-center gap-3 active:scale-95 backdrop-blur-md">Request Free Demo</a>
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
            The Trap of Daily Chaos
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            For Small and Medium Enterprises, growth often comes at the cost of operational control. As transaction volumes increase, manual accounting leads to "Black Hole" cash flows where business owners don't know who owes them money or which products are actually generating profit.
          </p>
          <div class="relative bg-white border-l-4 border-red-500 p-8 rounded-r-3xl shadow-sm">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "SME owners often discover their true financial position only when tax filing deadlines approach, leading to last-minute compliance panics and potential penalties."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Complexity is the second enemy. Most ERP systems are too rigid and require specialized staff. SMEs need a solution that is flexible enough to handle "business as it happens"—from adjusting a price mid-invoice to managing stock in multiple units—without needing an MBA to operate the software.
          </p>
        </div>
        <div class="lg:col-span-5">
          <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-500/5 rounded-full blur-2xl"></div>
            <svg class="w-full h-64 text-red-500" viewBox="0 0 200 120" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="20" y="20" width="160" height="80" rx="12" fill="currentColor" fill-opacity="0.03" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
              <circle cx="100" cy="60" r="24" fill="#ef4444" fill-opacity="0.1" stroke="#ef4444" stroke-width="1" stroke-dasharray="2 2"/>
              <path d="M70 40L90 50" stroke="#ef4444" stroke-width="1.2"/>
              <path d="M130 40L110 50" stroke="#ef4444" stroke-width="1.2"/>
              <path d="M80 85L95 70" stroke="#ef4444" stroke-width="1.2"/>
              <path d="M120 85L105 70" stroke="#ef4444" stroke-width="1.2"/>
              <text x="100" y="63" fill="#ef4444" font-size="7" font-weight="bold" text-anchor="middle">Cash Void</text>
              <text x="50" y="35" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Sales</text>
              <text x="150" y="35" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Tax</text>
              <text x="50" y="95" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Expenses</text>
              <text x="150" y="95" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Debts</text>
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
              <rect x="30" y="30" width="140" height="60" rx="8" fill="#020617" stroke="#004085" stroke-width="1.5"/>
              <path d="M40 75L70 55L100 65L130 45L160 50" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <circle cx="130" cy="45" r="3" fill="#28a745"/>
              <text x="130" y="38" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">PEAK</text>
              <text x="100" y="105" fill="#94a3b8" font-size="7" font-weight="bold" text-anchor="middle">TallyPrime SME Dashboard</text>
            </svg>
          </div>
        </div>
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-primary tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
            Our Solution
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            Simple Sophistication
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Digisoft transforms TallyPrime into a strategic growth tool for SMEs. We implement "Zero-Touch Compliance" workflows that automatically handle GST, E-invoicing, and E-Way bills during regular transaction entry, ensuring you are always audit-ready without extra effort.
          </p>
          <div class="relative bg-slate-50 border-l-4 border-primary p-8 rounded-r-3xl">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Our implementation focuses on real-time outstanding management and automated bank reconciliation, giving SME owners the cash-flow clarity needed for expansion."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            We utilize Tally's "Go To" intelligence and natural language reporting to ensure that business owners can access P&L, stock aging, and ratio analysis reports instantly. From single-user startups to multi-branch enterprises, we provide a scalable digital foundation that grows with your ambition, not your overheads.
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
          'Automated GST Core' => [
            'desc' => 'Built-in error detection for GSTR-1/3B and direct IRN generation for E-Invoicing.',
            'icon' => '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Cash-Flow Dashboards' => [
            'desc' => 'Instant visibility into receivables and payables with automated aging and follow-up alerts.',
            'icon' => '<path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 11v-1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
          ],
          'Auto Bank Reconciliation' => [
            'desc' => 'Direct sync with 145+ banks to eliminate manual entry and reconciliation errors.',
            'icon' => '<path d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Inventory Reorder Levels' => [
            'desc' => 'Smart alerts for low stock items based on consumption patterns to ensure zero sales loss.',
            'icon' => '<path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Multi-Branch Ready' => [
            'desc' => 'Scale from a single shop to a nationwide chain with seamless data synchronization.',
            'icon' => '<path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Security & Audit Trail' => [
            'desc' => 'Granular user-level access and tamper-proof logs for 100% data integrity and internal control.',
            'icon' => '<path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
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
          <h2 class="text-3xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">Power Your <span class="bg-gradient-to-r from-success to-emerald-400 bg-clip-text text-transparent">Ambition</span></h2>
          <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
            TallyPrime is the engine of SME success. By automating the mundane, it allows you to focus on strategy and market expansion.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative z-10">
            <?php foreach(['90% Faster GST Filing', 'Real-time Outstanding Mgmt', 'Zero-Manual Reconciliation', 'Professional Audit Readiness'] as $point): ?>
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
                <div class="text-4xl font-extrabold text-success mb-2">2M+</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Global SME Trust</p>
              </div>
              <div class="text-center">
                <div class="text-4xl font-extrabold text-success mb-2">100+</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Insightful Reports</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-50 text-center">
    <div class="container mx-auto max-w-4xl">
      <h2 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tight leading-tight">Fuel Your <span class="text-primary">Growth</span></h2>
      <p class="text-slate-500 text-xl md:text-xl font-medium mb-16 leading-relaxed max-w-2xl mx-auto">Start your TallyPrime journey today.</p>
      <div class="flex justify-center">
        <a href="/contact.php?solution=sme" class="bg-gradient-to-r from-primary to-blue-700 text-white px-12 py-6 rounded-2xl font-bold text-lg hover:opacity-95 transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Get SME Solution</a>
      </div>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>
