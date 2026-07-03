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
          Precision Practice Infrastructure
        </span>

        <h1 class="text-4xl sm:text-6xl md:text-8xl font-extrabold text-white leading-tight mb-8 tracking-tight">
          Accounting <span class="bg-gradient-to-r from-primary via-blue-400 to-indigo-400 bg-clip-text text-transparent">Evolution</span>
        </h1>
        <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
          Powering professional excellence. We deploy TallyPrime ecosystems designed for Chartered Accountants that bridge the gap between compliance mandates and paperless efficiency.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6">
          <a href="#challenge" class="bg-gradient-to-r from-primary to-blue-700 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:opacity-90 hover:scale-[1.02] transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Explore Challenge</a>
          <a href="/contact.php?solution=ca" class="bg-white/5 border border-white/10 text-white px-10 py-5 rounded-2xl font-bold text-base tracking-wider hover:bg-white/10 transition-all flex items-center justify-center gap-3 active:scale-95 backdrop-blur-md">Request Free Demo</a>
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
            The Burden of Manual Audit
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            For modern accounting firms, the traditional "Year-End Audit" is becoming a logistical bottleneck. Manually collecting backup files, discovering unauthorized data alterations months after they happened, and reconciling client errors under tight statutory deadlines leads to high staff burnout and potential compliance risks.
          </p>
          <div class="relative bg-white border-l-4 border-red-500 p-8 rounded-r-3xl shadow-sm">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "Failure to maintain a tamper-proof MCA Edit Log is no longer just a procedural lapse—it's a statutory violation that can lead to severe penalties for both companies and their auditors."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Furthermore, providing value-added services like "Continuous Advisory" is impossible when data is trapped in local client PCs. CA firms need a way to monitor client data in real-time, automate exception detection, and maintain digital working papers without constant physical visits or file transfers.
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
              <path d="M100 52L108 66H92L100 52Z" fill="#ef4444" fill-opacity="0.2" stroke="#ef4444" stroke-width="1"/>
              <text x="50" y="90" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle">Client Files</text>
              <text x="150" y="90" fill="#64748b" font-size="6" font-weight="bold" text-anchor="middle" fill-opacity="0.5">Tax Filing</text>
              <text x="100" y="42" fill="#ef4444" font-size="6" font-weight="bold" text-anchor="middle">ERRORS FOUND</text>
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
              <rect x="25" y="45" width="40" height="30" rx="6" fill="#004085" fill-opacity="0.1" stroke="#004085" stroke-width="1.5"/>
              <rect x="135" y="45" width="40" height="30" rx="6" fill="#28a745" fill-opacity="0.1" stroke="#28a745" stroke-width="1.5"/>
              <path d="M65 60H135" stroke="#28a745" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M103 54L109 60L103 66" stroke="#28a745" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <circle cx="100" cy="60" r="10" fill="#28a745" stroke="#28a745" stroke-width="1"/>
              <path d="M96 60L99 63L104 57" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <text x="45" y="87" fill="#94a3b8" font-size="6" font-weight="bold" text-anchor="middle">Client Data</text>
              <text x="155" y="87" fill="#28a745" font-size="6" font-weight="bold" text-anchor="middle">CA Audit Desk</text>
              <text x="100" y="32" fill="#38bdf8" font-size="6" font-weight="bold" text-anchor="middle">Edit Log Verified</text>
            </svg>
          </div>
        </div>
        <div class="lg:col-span-7 space-y-8">
          <div class="inline-flex items-center gap-2 text-sm font-black text-primary tracking-[0.3em] uppercase">
            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
            Our Solution
          </div>
          <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
            Continuous Compliance
          </h2>
          <p class="text-slate-600 text-xl leading-relaxed">
            Digisoft transforms TallyPrime into a professional audit workstation. We implement the "Analysis and Verification" module that allows your team to mark vouchers as verified, add audit remarks, and perform statistical sampling directly within the client's data environment.
          </p>
          <div class="relative bg-slate-50 border-l-4 border-primary p-8 rounded-r-3xl">
            <p class="text-slate-700 text-lg leading-relaxed font-medium">
              "By utilizing Tally.NET remote access and DigiCloud hosting, we enable CA firms to offer 24/7 real-time monitoring and paperless auditing from their own office."
            </p>
          </div>
          <p class="text-slate-600 text-xl leading-relaxed">
            Our solution includes 100% MCA-compliant Edit Log setups, automated exception reporting for negative cash or tax mismatches, and integrated GST portal validation. We empower accounting firms to move from reactive auditing to proactive financial advisory, increasing their service value and operational efficiency.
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
          'MCA Edit Log Compliance' => [
            'desc' => 'Permanent audit trails with user-wise timestamps for all alterations and deletions.',
            'icon' => '<path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Voucher Verification MIS' => [
            'desc' => 'Mark records as Verified or Observation with digital remarks for paperless working papers.',
            'icon' => '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Analytical Procedures' => [
            'desc' => 'Side-by-side comparison of data across financial years with automated variance detection.',
            'icon' => '<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Remote Auditor Login' => [
            'desc' => 'Secure, file-less access to client data via Tally.NET for real-time compliance checks.',
            'icon' => '<path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.906a1 1 0 00.95-.69l1.519-4.674z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Exception Logic Engine' => [
            'desc' => 'Automated alerts for high-risk entries like negative stock, cash, or suspicious journal entries.',
            'icon' => '<path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
          ],
          'Direct GST Portal Sync' => [
            'desc' => 'Validate client data against GSTR-2A/2B portal records instantly for tax reconciliation.',
            'icon' => '<path d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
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
          <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block uppercase">Professional ROI</span>
          <h2 class="text-3xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">The Future of <span class="bg-gradient-to-r from-success to-emerald-400 bg-clip-text text-transparent">Compliance</span></h2>
          <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
            Chartered Accountants don't just verify data; they ensure business integrity. Our solutions provide the digital infrastructure to make your practice future-proof.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 relative z-10">
            <?php foreach(['Tamper-Proof Audit Trails', 'Continuous Verification', 'Automated Exception Logic', 'Digital Verification Remarks'] as $point): ?>
            <div class="flex items-center gap-4 text-white font-bold text-base border-l-2 border-success pl-6">
              <?php echo $point; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
          <div class="bg-white/5 p-12 rounded-[2.5rem] border border-white/10 backdrop-blur-md relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
            <h4 class="text-white font-semibold text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 uppercase text-center">Audit Velocity</h4>
            <div class="grid grid-cols-2 gap-8 relative z-10">
              <div class="text-center border-r border-white/5">
                <div class="text-4xl font-extrabold text-success mb-2">50%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">Reduction in Data Collection</p>
              </div>
              <div class="text-center">
                <div class="text-4xl font-extrabold text-success mb-2">100%</div>
                <p class="text-slate-400 text-xl font-semibold tracking-widest uppercase">MCA 2023 Compliance</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12 md:py-20 px-4 bg-slate-50 text-center">
    <div class="container mx-auto max-w-4xl">
      <h2 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tight leading-tight">Modernize Your <span class="text-primary">Practice</span></h2>
      <p class="text-slate-500 text-xl md:text-xl font-medium mb-16 leading-relaxed max-w-2xl mx-auto">Join the revolution of paperless auditing today.</p>
      <div class="flex justify-center">
        <a href="/contact.php?solution=ca" class="bg-gradient-to-r from-primary to-blue-700 text-white px-12 py-6 rounded-2xl font-bold text-lg hover:opacity-95 transition-all shadow-2xl shadow-primary/30 flex items-center justify-center gap-3 active:scale-95">Request CA Audit Free Demo</a>
      </div>
    </div>
  </section>
</main>

<?php include '../includes/footer.php'; ?>
