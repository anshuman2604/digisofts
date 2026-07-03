<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Marketplace Automation
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">E-commerce</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Integration.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Sync your Amazon, Flipkart, Shopify, and Magento sales directly with <span class="normal-case">TallyPrime</span>. Automate order processing, inventory updates, and payment reconciliation.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#marketplaces" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Connect Marketplace</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="marketplaces" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Omnichannel Control</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Sell Anywhere, <span class="text-primary">Sync Here.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Manage multiple online sales channels from a single <span class="normal-case">TallyPrime</span> instance. Achieve 100% accuracy in stock levels and financial reporting across all platforms.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php 
                $ecommerce_features = [
                    'Multi-Marketplace Sync' => 'Automate sales and return entries from Amazon, Flipkart, Myntra, and more directly into <span class="normal-case">TallyPrime</span>.',
                    'DTC Platform Connect' => 'Seamlessly integrate your Shopify, WooCommerce, or Magento store for real-time order and inventory management.',
                    'Payment Reconciliation' => 'Reconcile marketplace settlement reports with bank credits, tracking commissions, shipping fees, and deductions.',
                    'GST & Tax Compliance' => 'Automatically handle inter-state and intra-state GST, TCS, and TDS calculations for every online order.',
                    'Inventory Auto-Update' => 'Synchronize stock levels between your warehouse and all online storefronts to prevent overselling.',
                    'Bulk Order Import' => 'Process thousands of daily orders in minutes using our specialized e-commerce data import utilities.'
                ];
                foreach($ecommerce_features as $title => $desc): ?>
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500">
                    <h4 class="text-xl font-black text-slate-900 mb-4 border-b border-primary/20 pb-4"><?php echo $title; ?></h4>
                    <p class="text-slate-500 text-xl leading-relaxed font-medium"><?php echo $desc; ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center py-12 border-t border-slate-100">
                <div class="space-y-6">
                    <span class="text-sm font-black text-primary tracking-[0.5em] block">Data Sync</span>
                    <h3 class="text-3xl font-extrabold text-slate-900">Omnichannel Synchronization</h3>
                    <p class="text-slate-500 text-xl leading-relaxed">
                        Track online transactions seamlessly. The sync engine pools orders, checks for stock reductions, creates voucher files, and uploads records to your Tally company database.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-3 text-slate-700 text-lg font-bold">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> Automated shipping commission mapping tools
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center">
                    <div class="relative w-full max-w-md aspect-video bg-slate-950 rounded-3xl border border-slate-800 shadow-xl overflow-hidden flex items-center justify-center p-8">
                        <svg viewBox="0 0 240 135" class="w-full h-full text-primary" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="20" y="20" width="200" height="95" rx="10" stroke-width="3" fill="currentColor" class="fill-primary/5"/>
                            <rect x="50" y="45" width="45" height="45" rx="6" class="stroke-primary" fill="white" stroke-width="2"/>
                            <rect x="145" y="45" width="45" height="45" rx="6" class="stroke-primary" fill="white" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Ecommerce Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Integration <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Which marketplaces do you support?' => 'We support all major Indian and global marketplaces including Amazon, Flipkart, Myntra, Nykaa, and AJIO, as well as DTC platforms like Shopify and WooCommerce.',
                    'How do you handle returns and cancellations?' => 'Our integration automatically creates credit notes for returns and manages order cancellations, ensuring your stock and accounts are always accurate.',
                    'Can I manage multiple GSTINs for different warehouses?' => 'Yes, <span class="normal-case">TallyPrime</span>\'s multi-GSTIN capability allows you to manage sales from different state warehouses within a single company file.',
                    'Does it help with marketplace settlement reconciliation?' => 'Yes, one of the biggest benefits is the ability to map marketplace payment reports to your Tally entries to track exact payouts and deductions.',
                    'Do I need any third-party middleware?' => 'Depending on your volume and requirements, we can use direct API connectors or specialized middleware to ensure a robust and scalable integration.'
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
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Scale Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Online Store.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Automate your e-commerce accounting today.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=ecommerce" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Connect Your Store</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


