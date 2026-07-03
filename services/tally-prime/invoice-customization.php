<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary font-black text-xs tracking-[0.4em] mb-10">
                    Modern Billing Experience
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-primary text-3xl sm:text-5xl md:text-9xl">Invoicing.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    Beyond standard billing. We customize <span class="normal-case">TallyPrime</span> invoices with dynamic QR codes, payment links, and native WhatsApp sharing for a faster, professional checkout.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#advanced-features" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Explore Smart Invoices</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="advanced-features" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Interactive Billing</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Smart <span class="text-primary">Customization.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    Leverage the latest <span class="normal-case">TallyPrime</span> Release 4.0/5.0 capabilities. Transform your invoice from a static document into a dynamic payment collection tool.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php 
                $features = [
                    'Dynamic QR Codes' => 'Generate UPI QR codes (GPay, PhonePe, Paytm) directly on your invoice for instant scan-and-pay convenience.',
                    'WhatsApp Sharing' => 'Send professional invoices directly to your customer\'s WhatsApp with the native Meta API integration.',
                    'Payment Gateway Links' => 'Embed Razorpay or PayU links in digital invoices, allowing customers to pay via Credit Cards or Net Banking.',
                    'Brand Alignment' => 'Complete layout redesign including high-res logos, custom fonts, and industry-specific header/footer structures.',
                    'Digital Signatures' => 'Ensure legal validity and tamper-proof security by attaching verified digital signatures directly to the PDF output.',
                    'Multi-Voucher Design' => 'Unique designs for Export Invoices (multi-currency), POS receipts, Delivery Challans, and Service Bills.'
                ];
                foreach($features as $title => $desc): ?>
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
                <h2 class="text-sm font-black text-primary tracking-[0.5em] mb-6">Customization Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Invoice <span class="text-primary">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'Can <span class="normal-case">TallyPrime</span> generate QR codes without extra modules?' => 'Yes, starting from <span class="normal-case">TallyPrime</span> 3.0, UPI QR code generation is a built-in feature. You just need to configure your merchant profile in the F11 settings.',
                    'How does the WhatsApp integration work?' => '<span class="normal-case">TallyPrime</span> 4.0 uses the official WhatsApp Business API. We help you set up your account with Meta partners so you can share invoices instantly from the software.',
                    'Can I print different terms and conditions for different customers?' => 'Absolutely. We use TDL (Tally Definition Language) to build logic that picks the correct T&C block based on the customer category or state.',
                    'Is it possible to add product images to the invoice?' => 'Yes, through advanced TDL customization, we can fetch product images and display them alongside stock items in the invoice layout.',
                    'Can we customize the E-Invoice and E-Way Bill print?' => 'Yes, while following government mandates, we can adjust the layout to include your branding and custom fields without affecting the IRN/QR code compliance.'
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
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Business Acceleration</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Collect Payments <br><span class="text-success text-left">Faster.</span></h2>
                    <p class="text-slate-400 text-xl font-medium leading-relaxed mb-12">
                        Professional customization reduces payment friction. By adding digital payment options directly to the invoice, businesses see a **30% reduction** in collection time.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Real-time UPI Verification', 'Automated Pay-Now Buttons', 'Instant WhatsApp Delivery', 'Legally Valid Signatures'] as $benefit): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $benefit; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10">Compliance Ready</h4>
                        <p class="text-slate-400 text-xl font-bold leading-relaxed relative z-10">Our customizations are designed to preserve 100% compliance with GST, E-Invoicing, and E-Way Bill requirements while enhancing your brand identity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Modernize Your <br><span class="text-primary text-3xl sm:text-5xl md:text-9xl">Checkout.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Get an invoice that works for your business.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=invoicing" class="bg-primary text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-primary-dark transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Request Custom Layout</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


