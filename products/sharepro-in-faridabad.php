<?php include '../includes/head.php'; ?>
<?php include '../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-success/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="max-w-4xl mx-auto">
                <span class="inline-block px-5 py-2 rounded-full bg-success/10 border border-success/20 text-success font-black text-xs tracking-[0.4em] mb-10">
                    Enterprise Solutions
                </span>
                <h1 class="text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    SharePro
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed mb-12 max-w-3xl mx-auto">
                    Comprehensive back office management system for Stockbrokers, Commodity Brokers, Depository Participants (DP), and Portfolio Managers (PMS). Fully integrated with CDSL, NSDL, and major Indian stock exchanges.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="https://wa.me/<?php echo $contact['whatsapp']; ?>" target="_blank" class="bg-success text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-success-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 text-center">Contact for Free Demo</a>
                    <a href="/products/sharepro-on-cloud-in-delhi-NCR.php" class="bg-white/5 text-white border border-white/10 px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-white hover:text-slate-900 transition-all backdrop-blur-sm active:scale-95 text-center">Explore SharePro on Cloud</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-28 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center max-w-3xl mx-auto mb-24">
                <span class="text-success font-black text-xs tracking-[0.5em] mb-4 block">Targeted Modules</span>
                <h2 class="text-3xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-none">
                    Solutions by Business Model
                </h2>
                <p class="text-slate-500 text-lg md:text-xl font-medium mt-6">
                    Discover how SharePro optimizes operations for different financial business models on a single database.
                </p>
            </div>

            <div class="space-y-32">
                <!-- 1. Retail Brokers -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 xl:gap-20 items-center">
                    <div class="space-y-8">
                        <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Retail Brokers</h3>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            Mass retail broking demands high performance and compliance automation. SharePro handles the entire client lifecycle smoothly, reducing your manual back office burden. The system is designed to support custom brokerage structures, prepaid schemes, and franchise payouts.
                        </p>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            Franchise arrangements are vastly configurable, allowing you to withhold franchise payouts until client dues are collected, or withhold daily calculated interest when making client payments.
                        </p>
                        <ul class="space-y-3.5 text-slate-700 text-base font-bold">
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Quarterly settlements based on regulatory formulas and broker risk coverage.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>KRA client registrations, PMLA profiling, CKYC updates, and tracking of banned entities.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Limits and holdings file generation for CTCL trading systems including T plus 1 holdings.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Daily routines like early payins of funds and securities, auto cheques, and auction shortage settlements.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3] bg-slate-950 group">
                        <img src="/assets/img/sharepro_retail_dashboard.webp" alt="Retail Broker Back office Dashboard" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <!-- 2. Proprietary Trading -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 xl:gap-20 items-center">
                    <div class="order-last xl:order-first relative rounded-[2rem] overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3] bg-slate-950 group">
                        <img src="/assets/img/sharepro_prop_arbitrage.webp" alt="Proprietary Jobbing Arbitrage Platform" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="space-y-8">
                        <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Proprietary Trading</h3>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            For professional trading groups and jobbing desks, SharePro segregates intraday trading profits from long term investments automatically. Brokers can maintain these operations as a stand alone isolated system to keep arbitrage desks separate from retail operations.
                        </p>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            The system Segregates intraday profits, short term gains, long term gains, and investment positions, providing specific accounting treatments that post directly to your balance sheet.
                        </p>
                        <ul class="space-y-3.5 text-slate-700 text-base font-bold">
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Zero brokerage setups and crossed delivery netting across multiple jobbers.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Intraday, short term, and long term gain calculations along with valuation of F&O open positions.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Support for family accounts under exchange Alpha memberships, with automated contract note distributions.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Monthly jobber wise profit/loss statement analytics including STT, stamp duties, and daily fund utilization interest.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- 3. PMS & Fund Managers -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 xl:gap-20 items-center">
                    <div class="space-y-8">
                        <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">PMS & Fund Managers</h3>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            SEBI registered portfolio managers and advisories gain a robust platform to manage client allocations, charges, and SEBI compliance reports. No external accounting systems are needed to handle the ledger processing of your portfolio management activities.
                        </p>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            Set up complex fees based on your business terms, calculating loads, management fees, and performance fees dynamically with High Water Mark validation protocols.
                        </p>
                        <ul class="space-y-3.5 text-slate-700 text-base font-bold">
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>SEBI compliance and regulatory reporting for Discretionary and Non discretionary accounts.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Full support for Custodial obligation handling where clients settle through external custodians.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Automated delivery of portfolio reports and bot based WhatsApp notifications for investors.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3] bg-slate-950 group">
                        <img src="/assets/img/sharepro_pms_allocation.webp" alt="PMS Portfolio Allocation Management UI" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <!-- 4. Personal Wealth Managers -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 xl:gap-20 items-center">
                    <div class="order-last xl:order-first relative rounded-[2rem] overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3] bg-slate-950 group">
                        <img src="/assets/img/sharepro_wealth_consolidated.webp" alt="Consolidated Wealth Management Dashboard" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="space-y-8">
                        <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Personal Wealth Managers</h3>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            Organize multiple HNI portfolios from a single screen. Pull trading data and reconcile holdings dynamically by parsing contract notes.
                        </p>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            The module reads and digests structural contract formats from a vast range of Indian brokers and back office systems, eliminating manual trade entry work completely.
                        </p>
                        <ul class="space-y-3.5 text-slate-700 text-base font-bold">
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Stakes monitoring across NSE and BSE Equities, Derivatives, Currency, and MCX/NCDEX Commodities.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Support for PDF and HTML contract imports from all major broker networks.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Consolidated capital gains tracking and corporate action updates like stock splits and dividends.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- 5. Institutional Brokers -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 xl:gap-20 items-center">
                    <div class="space-y-8">
                        <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Institutional Brokers</h3>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            Satisfy the intense security and reporting requirements of domestic and foreign institutional fund systems. Institutional operations differ greatly from retail as they rely heavily on custodial confirmations and specific data formatting constraints rather than standard credit risk.
                        </p>
                        <p class="text-slate-500 text-lg font-semibold leading-relaxed">
                            The system is designed to automate institutional reporting cycles, outputting predefined data structures to match custodian formats with minimal manual back office interaction.
                        </p>
                        <ul class="space-y-3.5 text-slate-700 text-base font-bold">
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Automated OTR file generations and custodial confirmations before market closure.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Automated delivery shortage resolution and depository updates aligned with CDSL and NSDL exchange guidelines.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-success shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Zero error post trade settlement sheets and automated predefined Excel or CSV file exports for fund managers.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3] bg-slate-950 group">
                        <img src="/assets/img/sharepro_institutional_clearing.webp" alt="Institutional Clearing and OTR Terminal UI" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
