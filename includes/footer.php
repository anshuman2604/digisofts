<footer class="bg-slate-950 text-slate-400 pt-32 pb-16 relative overflow-hidden border-t border-white/5">
    
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary/5 rounded-full blur-[150px] -mr-96 -mt-96 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-secondary/5 rounded-full blur-[120px] -ml-64 -mb-64 pointer-events-none"></div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-16 lg:gap-12 mb-24">
            
            
            <div class="lg:col-span-4 space-y-8">
                <a href="/" class="inline-block transition-opacity hover:opacity-80">
                    <img src="/assets/img/digi-logo-208x52.webp" alt="Digisoft Services" class="h-10 md:h-12 w-auto brightness-0 invert" width="208" height="52">
                </a>
                <div class="space-y-4 text-slate-400 text-base font-bold">
                    <p class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-primary shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <a href="https://maps.google.com/?q=<?php echo urlencode($contact['address']['street'] . ', ' . $contact['address']['locality'] . ' - ' . $contact['address']['postal_code']); ?>" target="_blank" class="hover:text-primary transition-colors"><?php echo $contact['address']['street']; ?>, <?php echo $contact['address']['locality']; ?> - <?php echo $contact['address']['postal_code']; ?></a>
                    </p>
                    <p class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="<?php echo $contact['phone_link']; ?>" class="hover:text-primary transition-colors"><?php echo $contact['phone']; ?></a>
                    </p>
                    <p class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:<?php echo $contact['email']; ?>" class="hover:text-primary transition-colors"><?php echo $contact['email']; ?></a>
                    </p>
                </div>
                <div class="flex gap-5">
                    <?php if(!empty($contact['socials']['facebook'])): ?>
                    <a href="<?php echo $contact['socials']['facebook']; ?>" target="_blank" aria-label="Follow us on Facebook" class="w-11 h-11 rounded-lg bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all duration-300">
                         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if(!empty($contact['socials']['linkedin'])): ?>
                    <a href="<?php echo $contact['socials']['linkedin']; ?>" target="_blank" aria-label="Follow us on LinkedIn" class="w-11 h-11 rounded-lg bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all duration-300">
                         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if(!empty($contact['socials']['instagram'])): ?>
                    <a href="<?php echo $contact['socials']['instagram']; ?>" target="_blank" aria-label="Follow us on Instagram" class="w-11 h-11 rounded-lg bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:bg-secondary hover:text-white transition-all duration-300">
                         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259 0 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if(!empty($contact['socials']['youtube'])): ?>
                    <a href="<?php echo $contact['socials']['youtube']; ?>" target="_blank" aria-label="Follow us on YouTube" class="w-11 h-11 rounded-lg bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:bg-red-600 hover:text-white transition-all duration-300">
                         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.107C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.387.511a3.002 3.002 0 0 0-2.11 2.107C0 8.051 0 12 0 12s0 3.949.503 5.837a3.002 3.002 0 0 0 2.11 2.107c1.882.511 9.387.511 9.387.511s7.505 0 9.388-.511a3.002 3.002 0 0 0 2.11-2.107C24 15.949 24 12 24 12s0-3.949-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <?php endif; ?>
                </div>
                
                <div class="pt-6 flex flex-col sm:flex-row gap-4 items-stretch sm:items-center w-full">
                    <?php if (!empty($tally_link)): ?>
                    <a href="<?php echo $tally_link; ?>" target="_blank" class="flex items-center gap-3.5 bg-gradient-to-br from-white/[0.07] to-white/[0.02] hover:from-primary/20 hover:to-primary/5 border border-white/10 hover:border-primary/50 px-5 py-3 rounded-2xl transition-all duration-300 group shadow-[0_4px_20px_rgba(0,0,0,0.2)] hover:shadow-primary/10 hover:-translate-y-0.5 shrink-0">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary group-hover:scale-110 transition-transform duration-300 shrink-0">
                            <span class="text-base leading-none">★</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-black text-white leading-none tracking-wider group-hover:text-primary transition-colors"><?php echo $tally_rating; ?></span>
                            <span class="text-[10px] font-bold text-slate-400 mt-1 tracking-wider">Tally Prime Partner</span>
                        </div>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($google_link)): ?>
                    <a href="<?php echo $google_link; ?>" target="_blank" class="flex items-center gap-3.5 bg-gradient-to-br from-white/[0.07] to-white/[0.02] hover:from-amber-500/20 hover:to-amber-500/5 border border-white/10 hover:border-amber-500/50 px-5 py-3 rounded-2xl transition-all duration-300 group shadow-[0_4px_20px_rgba(0,0,0,0.2)] hover:shadow-amber-500/10 hover:-translate-y-0.5 shrink-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform duration-300 shrink-0">
                            <span class="text-base leading-none">★</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-black text-white leading-none tracking-wider group-hover:text-amber-500 transition-colors">Google: <?php echo $google_rating; ?>/5</span>
                            <span class="text-[10px] font-bold text-slate-400 mt-1 tracking-wider">Verified Reviews</span>
                        </div>
                    </a>
                    <?php endif; ?>
                </div>
                <!-- <div class="pt-4 flex">
                    <a href="https://helpdesk.digisofts.com/login.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 hover:bg-primary/10 hover:border-primary/50 text-sm font-bold text-slate-300 hover:text-primary transition-all duration-300 shadow-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Customer Helpdesk Login
                    </a>
                </div> -->
            </div>

            
            <div class="lg:col-span-2 space-y-8">
                <h3 class="text-white text-xs font-black tracking-wider uppercase">Solutions</h3>
                <ul class="space-y-4 text-base font-bold">
                    <li><a href="/solutions/manufacturing.php" class="hover:text-primary transition-colors">Manufacturing</a></li>
                    <li><a href="/solutions/retail.php" class="hover:text-primary transition-colors">Retail Sector</a></li>
                    <li><a href="/solutions/trading.php" class="hover:text-primary transition-colors">Trading Operations</a></li>
                    <li><a href="/solutions/distribution.php" class="hover:text-primary transition-colors">Distribution</a></li>
                    <li><a href="/solutions/accounting-firms.php" class="hover:text-primary transition-colors">Audit & Tax Firms</a></li>
                </ul>
            </div>

            
            <div class="lg:col-span-3 space-y-8">
                <h3 class="text-white text-xs font-black tracking-wider uppercase">Technical Services</h3>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-base font-bold">
                    <li><a href="/services/tally-prime/implementation.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Implementation</a></li>
                    <li><a href="/services/tally-prime/installation.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-success rounded-full"></span> Installation</a></li>
                    <li><a href="/services/tally-prime/training.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Expert Training</a></li>
                    <li><a href="/services/tally-prime/support.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-success rounded-full"></span> Support Desk</a></li>
                    <li><a href="/services/tally-prime/amc.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> AMC Services</a></li>
                    <li><a href="/products/tallyprime-on-cloud-in-greater-noida.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-secondary rounded-full"></span> Cloud Hosting</a></li>
                    <li><a href="/services/tally-prime/migration.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Data Migration</a></li>
                    <li><a href="/services/tally-prime/sync.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-success rounded-full"></span> Data Sync</a></li>
                    <li><a href="/services/tally-prime/invoice-customization.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Custom Invoicing</a></li>
                    <li><a href="/services/tally-prime/integration.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-success rounded-full"></span> ERP Integration</a></li>
                    <li><a href="/services/tally-prime/api-integration.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> API Services</a></li>
                    <li><a href="/services/tally-prime/excel-import.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-success rounded-full"></span> Excel Import</a></li>
                    <li><a href="/services/tally-prime/ecommerce-integration.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> E-commerce</a></li>
                    <li><a href="/services/tally-prime/gst-solutions.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-success rounded-full"></span> GST Solutions</a></li>
                    <li><a href="/services/tally-prime/business-vertical-solutions.php" class="hover:text-white transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Industry Vertical</a></li>
                </ul>
            </div>

            
            <div class="lg:col-span-3 space-y-8">
                <h3 class="text-white text-xs font-black tracking-wider uppercase">Quick Links</h3>
                <ul class="space-y-4 text-base font-bold">
                    <li><a href="/about-us.php" class="hover:text-primary transition-colors">About Us</a></li>
                    <li><a href="/services/tally-prime/support.php" class="hover:text-primary transition-colors">Support</a></li>
                    <li><a href="/faq.php" class="hover:text-primary transition-colors">FAQ</a></li>
                    <li><a href="/privacy-policy.php" class="hover:text-primary transition-colors">Privacy Policy</a></li>
                    <li><a href="/terms.php" class="hover:text-primary transition-colors">Terms and Conditions</a></li>
                    <li><a href="/acceptable-use.php" class="hover:text-primary transition-colors">Acceptable Usage Policy</a></li>
                    <li><a href="/sla.php" class="hover:text-primary transition-colors">Service Level Agreement</a></li>
                </ul>
            </div>

        </div>

        
        <div class="pt-12 border-t border-white/5 flex flex-col lg:flex-row justify-between items-center gap-10">
            <div class="text-center lg:text-left">
                <p class="text-lg font-bold text-slate-400">
                    &copy; <?php echo date('Y'); ?> Digisoft Services. All Rights Reserved.
                </p>
                <div class="mt-3 flex items-center justify-center lg:justify-start gap-4">
                    <span class="text-xs font-black border border-emerald-400/30 bg-emerald-500/10 px-2 py-0.5 rounded shadow-[0_0_10px_rgba(52,211,153,0.15)]"><span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 via-emerald-300 to-emerald-400">Authorized Tally Partner</span></span>
                    <span class="text-xs font-black text-secondary border border-secondary/20 px-2 py-0.5 rounded">Cloud Provider</span>
                </div>
            </div>
            
            <div class="flex flex-wrap justify-center gap-x-10 gap-y-4 text-xs font-black tracking-wider">
                <a href="/about-us.php" class="text-slate-400 hover:text-white transition-colors">About Us</a>
                <a href="/contact.php" class="text-slate-400 hover:text-white transition-colors">Global Support</a>
            </div>
        </div>
    </div>
</footer>

<!-- Sticky floating Actions Container -->
<div class="fixed bottom-5 right-5 sm:bottom-8 sm:right-8 z-[150] flex flex-col gap-3 sm:gap-4 items-end" x-data="{ showScrollTop: false }" @scroll.window="showScrollTop = (window.pageYOffset > 500)">
    <!-- AI Chatbot Interface -->
    <div class="flex flex-col items-end" x-data="{ 
        open: localStorage.getItem('digisoft_chat_open') === 'true', 
        messages: [],
        userInput: '', 
        loading: false,
        suggestions: [],
        showClearConfirm: false,
        inputFocused: false,
        scrollPos: 0,
        userName: localStorage.getItem('digisoft_chat_name') || '',
        userPhone: localStorage.getItem('digisoft_chat_phone') || '',
        inactivityTimer: null,
        leadSaved: localStorage.getItem('digisoft_lead_saved') === 'true',
        init() {
            // Check 1-day inactivity (24 * 60 * 60 * 1000 = 86,400,000 ms)
            const lastActive = localStorage.getItem('digisoft_chat_last_active');
            const now = Date.now();
            let isExpired = false;
            
            if (lastActive) {
                const diff = now - parseInt(lastActive, 10);
                if (diff > 86400000) {
                    isExpired = true;
                }
            }

            // Initialize greeting message based on what details we already have
            const storedHistory = localStorage.getItem('digisoft_chat_history');
            if (storedHistory && !isExpired) {
                this.messages = JSON.parse(storedHistory);
            } else {
                let lastTopic = '';
                if (isExpired && storedHistory) {
                    try {
                        const oldMsgs = JSON.parse(storedHistory);
                        // Scan backwards to find standard Tally keywords in both user and bot messages
                        for (let i = oldMsgs.length - 1; i >= 0; i--) {
                            const text = (oldMsgs[i].text || '').toLowerCase();
                            if (text.includes('cloud') || text.includes('host') || text.includes('digicloud')) {
                                lastTopic = 'Tally on Cloud';
                                break;
                            }
                            if (text.includes('silver') || text.includes('gold') || text.includes('server')) {
                                lastTopic = 'TallyPrime Licensing';
                                break;
                            }
                            if (text.includes('tss') || text.includes('renew')) {
                                lastTopic = 'TSS Renewal';
                                break;
                            }
                            if (text.includes('support') || text.includes('help') || text.includes('ticket') || text.includes('helpdesk')) {
                                lastTopic = 'Technical Support';
                                break;
                            }
                            if (text.includes('integration') || text.includes('excel') || text.includes('custom') || text.includes('api')) {
                                lastTopic = 'Custom Development';
                                break;
                            }
                        }
                    } catch(e) {}
                }
                this.resetGreeting(lastTopic);
            }

            this.$watch('open', value => {
                localStorage.setItem('digisoft_chat_open', value);
                if (value) {
                    this.scrollPos = window.pageYOffset;
                    document.documentElement.classList.add('chatbot-open');
                    document.body.classList.add('chatbot-open');
                    document.body.style.top = '-' + this.scrollPos + 'px';
                } else {
                    document.documentElement.classList.remove('chatbot-open');
                    document.body.classList.remove('chatbot-open');
                    document.body.style.top = '';
                    window.scrollTo(0, this.scrollPos);
                    this.inputFocused = false;
                }
                this.$nextTick(() => this.scrollToBottom());
            });

            if (this.open) {
                this.scrollPos = window.pageYOffset;
                document.documentElement.classList.add('chatbot-open');
                document.body.classList.add('chatbot-open');
                document.body.style.top = '-' + this.scrollPos + 'px';
                this.$nextTick(() => this.scrollToBottom());
            }

            if (window.visualViewport) {
                window.visualViewport.addEventListener('resize', () => this.handleViewportResize());
            }
            
            this.updateSuggestions();
            localStorage.setItem('digisoft_chat_last_active', Date.now());
            
            // Watch userInput to reset inactivity timer
            this.$watch('userInput', () => this.resetInactivityTimer());
            this.resetInactivityTimer();
        },
        resetGreeting(lastTopic) {
            if (!this.userName) {
                this.messages = [
                    { sender: 'bot', text: 'Welcome to Digisoft Services! 👋 Before we start, may I please know your name?' }
                ];
            } else if (!this.userPhone) {
                this.messages = [
                    { sender: 'bot', text: 'Hi ' + this.userName + '! Please share your phone number so we can register your session and assist you better.' }
                ];
            } else {
                let text = 'Hi ' + this.userName + '! 👋 I\'m your Digisoft AI consultant. ';
                if (lastTopic) {
                    text += 'Welcome back! Last time we were discussing **' + lastTopic + '**. How can I help you proceed with that or anything else today?';
                } else {
                    text += 'I can help you find the right TallyPrime license, cloud hosting plan, or business solutions. What can I do for you today?';
                }
                this.messages = [{ sender: 'bot', text: text }];
            }
            this.saveMessages();
            this.updateSuggestions();
        },
        handleViewportResize() {
            if (!this.open) return;
            const chatWin = document.getElementById('digisoft-chatbot-window');
            if (!chatWin || window.innerWidth >= 640) return;
            if (window.visualViewport) {
                const vpH = window.visualViewport.height;
                const vpOffsetTop = window.visualViewport.offsetTop;
                chatWin.style.height = vpH + 'px';
                chatWin.style.top = vpOffsetTop + 'px';
                chatWin.style.bottom = 'auto';
            }
            this.$nextTick(() => this.scrollToBottom());
        },
        scrollToBottom() {
            const c = this.$refs.msgContainer;
            if (c) {
                requestAnimationFrame(() => { c.scrollTop = c.scrollHeight; });
            }
        },
        saveMessages() {
            if (this.messages.length > 20) {
                const greeting = this.messages[0];
                this.messages = [greeting, ...this.messages.slice(-19)];
            }
            localStorage.setItem('digisoft_chat_history', JSON.stringify(this.messages));
            localStorage.setItem('digisoft_chat_last_active', Date.now());
            this.resetInactivityTimer();
        },
        resetInactivityTimer() {
            if (this.inactivityTimer) {
                clearTimeout(this.inactivityTimer);
            }
            this.inactivityTimer = setTimeout(() => {
                this.triggerLeadSave();
            }, 60000);
        },
        async triggerLeadSave() {
            if (this.messages.length < 2 || this.leadSaved) return;
            var isLocal = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' || window.location.hostname.endsWith('.local');
            try {
                var res = await fetch('/chatbot-ai/save_lead.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        userName: this.userName,
                        userPhone: this.userPhone,
                        history: this.messages
                    })
                });
                var data = await res.json();
                if (data && data.success) {
                    if (data.fallback_required) {
                        await this.runFrontendLeadSaveFallback(data.api_key, data.google_script_url);
                    } else {
                        this.leadSaved = true;
                        localStorage.setItem('digisoft_lead_saved', 'true');
                    }
                }
            } catch (e) {
                // Silently handle
            }
        },
        async runFrontendLeadSaveFallback(apiKey, googleScriptUrl) {
            if (!googleScriptUrl || googleScriptUrl.indexOf('YOUR_GOOGLE_APPS_SCRIPT_') !== -1) {
                return;
            }
            var historyText = '';
            this.messages.forEach(function(msg) {
                var sender = msg.sender === 'user' ? 'User' : 'Assistant';
                historyText += sender + ': ' + (msg.text || '') + '\n';
            });
            var prompt = 'You are a professional sales lead analyst. Analyze this conversation. Extract and output ONLY a JSON object containing the keys: topic_of_interest, summary, lead_score, classification. CONVERSATION:\n' + historyText;
            var leadDetails = { topic_of_interest: 'General Inquiry', summary: 'Conversation analyzed.', lead_score: 50, classification: 'Warm' };
            try {
                var groqRes = await fetch('https://api.groq.com/openai/v1/chat/completions', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + apiKey,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        model: 'llama-3.1-8b-instant',
                        messages: [{ role: 'user', content: prompt }],
                        temperature: 0.1,
                        max_tokens: 200
                    })
                });
                var groqData = await groqRes.json();
                var reply = groqData.choices[0].message.content || '';
                var match = reply.match(/\{.*\}/s);
                if (match) {
                    var extracted = JSON.parse(match[0]);
                    if (extracted) {
                        leadDetails.topic_of_interest = extracted.topic_of_interest || leadDetails.topic_of_interest;
                        leadDetails.summary = extracted.summary || leadDetails.summary;
                        leadDetails.lead_score = extracted.lead_score || leadDetails.lead_score;
                        leadDetails.classification = extracted.classification || leadDetails.classification;
                    }
                }
            } catch (err) {
                // Ignore
            }
            var timestamp = new Date().toISOString().slice(0, 19).replace('T', ' ');
            try {
                var params = 'timestamp=' + encodeURIComponent(timestamp) +
                             '&userName=' + encodeURIComponent(this.userName) +
                             '&userPhone=' + encodeURIComponent(this.userPhone) +
                             '&topic=' + encodeURIComponent(leadDetails.topic_of_interest) +
                             '&summary=' + encodeURIComponent(leadDetails.summary) +
                             '&score=' + encodeURIComponent(leadDetails.lead_score) +
                             '&classification=' + encodeURIComponent(leadDetails.classification);
                
                await fetch(googleScriptUrl, {
                    method: 'POST',
                    mode: 'no-cors',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: params
                });
                this.leadSaved = true;
                localStorage.setItem('digisoft_lead_saved', 'true');
            } catch (err) {
                // Ignore
            }
        },
        updateSuggestions() {
            if (!this.userName) {
                this.suggestions = ['My name is '];
            } else if (!this.userPhone) {
                this.suggestions = ['My number is '];
            } else {
                this.suggestions = ['I need Tally for my business', 'Compare Silver vs Gold', 'Cloud hosting options', 'TSS renewal pricing'];
            }
        },
        clearHistory() {
            this.showClearConfirm = true;
        },
        confirmClearHistory() {
            this.userName = '';
            this.userPhone = '';
            this.leadSaved = false;
            localStorage.removeItem('digisoft_chat_name');
            localStorage.removeItem('digisoft_chat_phone');
            localStorage.removeItem('digisoft_lead_saved');
            if (this.inactivityTimer) {
                clearTimeout(this.inactivityTimer);
            }
            this.resetGreeting();
            this.showClearConfirm = false;
        },
        formatMessage(text, isUser) {
            return typeof formatChatMarkdown === 'function' ? formatChatMarkdown(text, isUser) : text;
        },
        async sendMessage(text) {
            const msg = text || this.userInput;
            if (!msg.trim() || this.loading) return;
            
            if (!text) this.userInput = '';
            
            // Phase 1: Capture Name
            if (!this.userName) {
                let cleanedName = msg.replace(/^(my name is|i am|i'm|this is|call me|name is)\s+/i, '').trim();
                // Strip punctuation
                cleanedName = cleanedName.replace(/[^\w\s]/g, '').trim();
                
                const lowerCleaned = cleanedName.toLowerCase();
                const rejectionWords = ['no', 'nay', 'never', 'not', 'no thanks', 'no thank you', 'dont want', 'dont', 'cant', 'cannot', 'skip', 'none', 'nothing', 'not sharing', 'private', 'why', 'who is this', 'hello', 'hi', 'hey', 'hii', 'hii there'];
                
                // Common words related to product queries that are clearly not names
                const queryKeywords = ['tally', 'prime', 'tallyprime', 'silver', 'gold', 'cloud', 'host', 'hosting', 'price', 'pricing', 'cost', 'renew', 'renewal', 'buy', 'purchase', 'license', 'licence', 'download', 'software', 'erp', 'server', 'support', 'help', 'service', 'demo', 'trial'];
                
                const words = cleanedName.split(/\s+/);
                const hasQueryWord = words.some(w => queryKeywords.includes(w.toLowerCase()));
                
                if (rejectionWords.includes(lowerCleaned) || cleanedName.length < 2 || cleanedName.length > 25 || words.length > 3 || /^[0-9]+$/.test(cleanedName) || hasQueryWord) {
                    this.messages.push({ sender: 'user', text: msg });
                    this.messages.push({ sender: 'bot', text: 'I understand you might have a question, but please tell me your name first so I can assist you better. May I know your name?' });
                    this.saveMessages();
                    this.$nextTick(() => this.scrollToBottom());
                    return;
                }
                
                // Capitalize the first letter of each word (Title Case)
                let formattedName = cleanedName.split(/\s+/).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
                
                this.userName = formattedName;
                localStorage.setItem('digisoft_chat_name', this.userName);
                
                this.messages.push({ sender: 'user', text: msg });
                this.messages.push({ sender: 'bot', text: 'Nice to meet you, ' + this.userName + '! Now, please share your mobile/phone number so we can reach out if needed.' });
                this.saveMessages();
                this.updateSuggestions();
                this.$nextTick(() => this.scrollToBottom());
                return;
            }
            
            // Phase 2: Capture Phone
            if (!this.userPhone) {
                let cleanedPhone = msg.replace(/^(my number is|number is|phone number is|phone is|mobile is|tel|whatsapp is)\s+/i, '').trim();
                
                const lowerCleaned = cleanedPhone.toLowerCase();
                const rejectionWords = ['no', 'nay', 'never', 'not', 'no thanks', 'no thank you', 'dont want', 'dont', 'cant', 'cannot', 'skip', 'none', 'nothing', 'not sharing', 'private', 'why'];
                if (rejectionWords.includes(lowerCleaned)) {
                    this.messages.push({ sender: 'user', text: msg });
                    this.messages.push({ sender: 'bot', text: 'To assist you with pricing, support, or license options, we need a contact number. Please share your phone number.' });
                    this.saveMessages();
                    this.$nextTick(() => this.scrollToBottom());
                    return;
                }

                const matched = cleanedPhone.match(/(?:\+?91[\s-]?)?[6-9]\d{4}[\s-]?\d{5}/);
                if (!matched) {
                    this.messages.push({ sender: 'user', text: msg });
                    this.messages.push({ sender: 'bot', text: 'Please provide a valid 10-digit mobile number starting with 6, 7, 8, or 9.' });
                    this.saveMessages();
                    this.$nextTick(() => this.scrollToBottom());
                    return;
                }
                
                this.userPhone = matched[0].replace(/[\s-]/g, '');
                localStorage.setItem('digisoft_chat_phone', this.userPhone);
                
                this.messages.push({ sender: 'user', text: msg });
                this.messages.push({ sender: 'bot', text: 'Thank you, ' + this.userName + '! How can I help you today with TallyPrime licensing, renewal, or cloud hosting?' });
                this.saveMessages();
                this.updateSuggestions();
                this.$nextTick(() => this.scrollToBottom());
                return;
            }
            
            // Phase 3: Regular Chat
            this.messages.push({ sender: 'user', text: msg });
            this.saveMessages();
            this.loading = true;
            this.$nextTick(() => this.scrollToBottom());
            
            try {
                const res = await fetch('/chatbot-ai/chat_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        message: msg,
                        history: this.messages.slice(0, -1),
                        userName: this.userName,
                        userPhone: this.userPhone
                    })
                });
                const data = await res.json();
                
                if (data.fallback) {
                    const fallbackMessages = data.messages || [
                        { role: 'system', content: data.system_prompt },
                        { role: 'user', content: data.user_message }
                    ];
                    const groqRes = await fetch('https://api.groq.com/openai/v1/chat/completions', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + data.api_key,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            model: 'llama-3.1-8b-instant',
                            messages: fallbackMessages,
                            temperature: 0.3,
                            max_tokens: 600
                        })
                    });
                    const groqData = await groqRes.json();
                    const reply = groqData.choices[0].message.content || 'Sorry, I am unable to process that request right now.';
                    this.messages.push({ sender: 'bot', text: reply });
                    this.extractLeadInfoFromBot(reply);
                } else if (data.reply) {
                    this.messages.push({ sender: 'bot', text: data.reply });
                    this.extractLeadInfoFromBot(data.reply);
                } else {
                    this.messages.push({ sender: 'bot', text: 'The bot is offline for a moment, try again after a moment.' });
                }
            } catch (e) {
                this.messages.push({ sender: 'bot', text: 'The bot is offline for a moment, try again after a moment.' });
            } finally {
                this.saveMessages();
                this.loading = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },
        extractLeadInfoFromBot(reply) {
            if (!reply) {
                this.updateSuggestions();
                return;
            }
            const lower = reply.toLowerCase();
            if (lower.includes('kind of business') || lower.includes('type of business') || lower.includes('company is yours') || lower.includes('your business') || lower.includes('what do you do') || lower.includes('nature of business') || lower.includes('industry')) {
                this.suggestions = ['Manufacturing', 'Retail/Trading', 'Service Provider', 'Chartered Accountant'];
            } else if (lower.includes('how many users') || lower.includes('number of users') || lower.includes('how many people')) {
                this.suggestions = ['Single User', 'Multi-User (2-10)', '10+ Users', 'Not sure yet'];
            } else if (lower.includes('interested in') || lower.includes('looking for') || lower.includes('which product')) {
                this.suggestions = ['TallyPrime Silver', 'TallyPrime Gold', 'Tally on Cloud', 'Tally TSS Renewal'];
            } else {
                this.updateSuggestions();
            }
        }
    }">
        <!-- Mobile Body Lock Styles -->
        <style>
            html.chatbot-open, body.chatbot-open {
                overflow: hidden !important;
            }
            @media (max-width: 639px) {
                html.chatbot-open, body.chatbot-open {
                    position: fixed !important;
                    width: 100% !important;
                    height: 100% !important;
                }
            }
            #digisoft-chatbot-window {
                display: flex;
                flex-direction: column;
            }
            #digisoft-msg-container {
                min-height: 0;
                flex: 1 1 0%;
            }
            .digi-suggestion-scroll::-webkit-scrollbar { display: none !important; }
            .digi-suggestion-scroll { scrollbar-width: none; -ms-overflow-style: none; }
        </style>

        <!-- Chat Window -->
        <div x-show="open" 
             id="digisoft-chatbot-window"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-10 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-10 scale-95"
             class="fixed inset-0 sm:inset-auto sm:bottom-28 sm:right-8 w-full sm:w-[480px] sm:h-[680px] sm:max-h-[calc(100vh-160px)] bg-white rounded-none sm:rounded-3xl border-0 sm:border sm:border-slate-200 shadow-none sm:shadow-[0_20px_50px_rgba(0,0,0,0.15)] z-[160]"
             style="display: none;">
            
            <!-- Header (fixed height, never shrinks) -->
            <div class="shrink-0 p-4 sm:p-5 bg-gradient-to-r from-violet-900 via-indigo-950 to-purple-900 border-b border-white/10 text-white flex items-center justify-between shadow-lg sm:rounded-t-3xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-tr from-amber-400 via-orange-500 to-red-500 flex items-center justify-center border border-white/10 shadow-[0_0_15px_rgba(249,115,22,0.4)] animate-pulse">
                        <i class="fas fa-robot text-lg sm:text-xl text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-base sm:text-lg tracking-wide text-white">Digisoft AI </h4>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="text-[9px] uppercase tracking-[0.15em] font-black px-2 py-0.5 rounded bg-purple-500/30 text-purple-200 border border-purple-400/30">AI POWERED BOT</span>
                            <span class="text-[9px] uppercase tracking-[0.15em] font-black px-2 py-0.5 rounded bg-white/5 text-slate-400 border border-white/5">24/7 ONLINE</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="clearHistory()" title="Clear History" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-400 hover:text-red-400 border border-white/5 transition-all duration-200">
                        <i class="fas fa-trash-alt text-sm"></i>
                    </button>
                    <button @click="open = false" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-400 hover:text-white border border-white/5 transition-all duration-200">
                        <i class="fas fa-times text-base"></i>
                    </button>
                </div>
            </div>

            <!-- Message List (scrollable, takes remaining space) -->
            <div x-ref="msgContainer" id="digisoft-msg-container" class="overflow-y-auto overscroll-contain p-4 sm:p-5 space-y-4 sm:space-y-5 bg-slate-50/50" style="touch-action: pan-y; -webkit-overflow-scrolling: touch;">
                <template x-for="(msg, idx) in messages" :key="idx">
                    <div class="flex" :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
                        <div class="max-w-[85%] min-w-0 rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-[15px] sm:text-[17px] font-semibold leading-relaxed shadow-sm break-words"
                             :class="msg.sender === 'user' 
                                ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-br-none' 
                                : 'bg-white text-slate-800 border border-slate-100 rounded-bl-none'">
                             <div class="whitespace-pre-wrap break-words" x-html="formatMessage(msg.text, msg.sender === 'user')"></div>
                        </div>
                    </div>
                </template>
                
                <!-- Loading Indicator -->
                <div x-show="loading" class="flex justify-start">
                    <div class="bg-white border border-slate-100 rounded-2xl rounded-bl-none px-4 py-3 shadow-sm flex items-center gap-1.5">
                        <span class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce"></span>
                        <span class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                        <span class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                    </div>
                </div>
                
                <!-- Scroll Anchor -->
                <div class="h-px w-full" style="overflow-anchor: auto;"></div>
            </div>

            <!-- Suggestion Chips (visible only when input focused + empty) -->
            <div x-show="inputFocused && userInput.trim() === ''"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="shrink-0 px-3 sm:px-4 py-2 flex sm:flex-wrap gap-2 overflow-x-auto sm:overflow-x-visible bg-white border-t border-slate-100 digi-suggestion-scroll"
                 style="display: none;">
                 <template x-for="chip in suggestions">
                    <button type="button" @click="sendMessage(chip)" 
                            class="whitespace-nowrap text-[13px] sm:text-sm font-bold text-slate-600 bg-slate-50 border border-slate-200 hover:border-violet-500 hover:text-violet-600 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-full transition-all duration-200 shrink-0">
                        <span x-text="chip"></span>
                    </button>
                </template>
            </div>

            <!-- Input Panel (sticky at bottom, never gets pushed off) -->
            <form @submit.prevent="sendMessage()" class="shrink-0 p-3 sm:p-4 bg-white border-t border-slate-100 flex gap-2 sm:gap-2.5 items-center" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom));">
                <input type="text" 
                       x-ref="chatInput"
                       x-model="userInput" 
                       autocomplete="off"
                       autocorrect="off"
                       autocapitalize="off"
                       @focus="inputFocused = true; $nextTick(() => scrollToBottom())"
                       @blur="setTimeout(() => { inputFocused = false }, 200)"
                       placeholder="Ask about Tally, Cloud, Prices..." 
                       class="flex-1 min-w-0 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-base font-semibold text-slate-800 focus:outline-none focus:border-violet-500/50 transition-colors" />
                <button type="submit" 
                        class="w-11 h-11 sm:w-12 sm:h-12 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl flex items-center justify-center hover:opacity-90 transition-opacity shrink-0 shadow-lg shadow-indigo-600/20">
                    <i class="fas fa-paper-plane text-sm sm:text-base"></i>
                </button>
            </form>
            
            <!-- Clear History Confirm Overlay -->
            <div x-show="showClearConfirm" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm z-[170] flex items-center justify-center p-6"
                 style="display: none;">
                <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl border border-slate-100 flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full bg-red-50 text-red-500 flex items-center justify-center mb-4">
                        <i class="fas fa-trash-alt text-lg"></i>
                    </div>
                    <h5 class="text-slate-900 font-extrabold text-[19px] leading-tight">Clear Chat History?</h5>
                    <p class="text-slate-500 font-medium text-sm mt-2 leading-relaxed">This will permanently delete all messages in this conversation.</p>
                    <div class="flex gap-3 w-full mt-6">
                        <button @click="showClearConfirm = false" class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold transition-colors text-sm">
                            Cancel
                        </button>
                        <button @click="confirmClearHistory()" class="flex-1 py-3 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold shadow-md shadow-red-600/10 transition-colors text-sm">
                            Clear Chat
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAB Toggle Button -->
        <button @click="open = !open" 
                class="relative group w-11 h-11 sm:w-14 sm:h-14 bg-gradient-to-tr from-amber-500 via-orange-500 to-red-500 text-white rounded-xl shadow-2xl flex items-center justify-center hover:-translate-y-1 transition-all duration-300">
            <div class="absolute inset-0 bg-orange-500 rounded-full blur-xl opacity-20 group-hover:opacity-40 transition-opacity animate-pulse"></div>
            <i class="fas text-base sm:text-xl" :class="open ? 'fa-times' : 'fa-robot'"></i>
        </button>
    </div>
    
    <!-- WhatsApp Chat -->
    <a href="https://api.whatsapp.com/send/?phone=919953003900&text=Hi%21+I+am+interested+in+your+Services.+Please+provide+more+details." target="_blank" aria-label="Chat with us on WhatsApp" class="relative group">
        <div class="absolute inset-0 bg-success rounded-full blur-xl opacity-20 group-hover:opacity-40 transition-opacity animate-pulse"></div>
        <div class="relative w-11 h-11 sm:w-14 sm:h-14 bg-success text-white rounded-xl shadow-2xl flex items-center justify-center hover:-translate-y-1 transition-all duration-300">
            <svg class="w-6 h-6 sm:w-8 sm:h-8" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                <path fill="#FFF" d="M783.302 243.246c-69.329-69.387-161.529-107.619-259.763-107.658-202.402 0-367.133 164.668-367.214 367.072-.026 64.699 16.883 127.854 49.017 183.522l-52.096 190.229 194.665-51.047c53.636 29.244 114.022 44.656 175.482 44.682h.151c202.382 0 367.128-164.688 367.21-367.094.039-98.087-38.121-190.319-107.452-259.706zM523.544 808.047h-.125c-54.767-.021-108.483-14.729-155.344-42.529l-11.146-6.612-115.517 30.293 30.834-112.592-7.259-11.544c-30.552-48.579-46.688-104.729-46.664-162.379.066-168.229 136.985-305.096 305.339-305.096 81.521.031 158.154 31.811 215.779 89.482s89.342 134.332 89.312 215.859c-.066 168.243-136.984 305.118-305.209 305.118zm167.415-228.515c-9.177-4.591-54.286-26.782-62.697-29.843-8.41-3.062-14.526-4.592-20.645 4.592-6.115 9.182-23.699 29.843-29.053 35.964-5.352 6.122-10.704 6.888-19.879 2.296-9.176-4.591-38.74-14.277-73.786-45.526-27.275-24.319-45.691-54.359-51.043-63.543-5.352-9.183-.569-14.146 4.024-18.72 4.127-4.109 9.175-10.713 13.763-16.069 4.587-5.355 6.117-9.183 9.175-15.304 3.059-6.122 1.529-11.479-.765-16.07-2.293-4.591-20.644-49.739-28.29-68.104-7.447-17.886-15.013-15.466-20.645-15.747-5.346-.266-11.469-.322-17.585-.322s-16.057 2.295-24.467 11.478-32.113 31.374-32.113 76.521c0 45.147 32.877 88.764 37.465 94.885 4.588 6.122 64.699 98.771 156.741 138.502 21.892 9.45 38.982 15.094 52.308 19.322 21.98 6.979 41.982 5.995 57.793 3.634 17.628-2.633 54.284-22.189 61.932-43.615 7.646-21.427 7.646-39.791 5.352-43.617-2.294-3.826-8.41-6.122-17.585-10.714z"/>
            </svg>
        </div>
    </a>

    <!-- Scroll to Top -->
    <button x-show="showScrollTop" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0"
            @click="window.scrollTo({top: 0, behavior: 'smooth'})" 
            class="w-11 h-11 sm:w-14 sm:h-14 bg-white text-slate-900 rounded-xl shadow-2xl flex items-center justify-center border border-slate-100 hover:bg-slate-50 hover:-translate-y-1 transition-all duration-300 focus-visible:ring-2 focus-visible:ring-primary/50 outline-none">
        <svg class="w-4.5 h-4.5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"></path></svg>
    </button>
</div>

<script>
function formatChatMarkdown(text, isUser = false) {
    if (!text) return '';
    if (isUser) {
        return text
            .split('\n')
            .map(line => {
                let escaped = line
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/'/g, '&#039;');
                return `<p class="my-1.5 leading-relaxed">${escaped}</p>`;
            })
            .join('\n');
    }
    let lines = text.split('\n');
    let processedLines = lines.map(line => {
        let trimmed = line.trim();
        if (!trimmed) {
            return '<div class="h-2"></div>';
        }
        let escaped = line
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/'/g, '&#039;');
        
        // 1. Check for bullet lists
        if (/^\s*[-*•]\s+(.*)/.test(escaped)) {
            let content = escaped.replace(/^\s*[-*•]\s+(.*)/, '$1');
            return `<div class="flex items-start gap-2.5 pl-2 pr-2 my-2.5"><span class="text-primary font-black select-none text-xl">•</span><span class="flex-1 text-slate-700 font-medium break-words">${content}</span></div>`;
        }
        
        // 2. Check for numbered lists
        if (/^\s*\d+[\.\)]\s+(.*)/.test(escaped)) {
            let num = escaped.match(/^\s*(\d+)[\.\)]/)[1];
            let content = escaped.replace(/^\s*\d+[\.\)]\s+(.*)/, '$1');
            return `<div class="flex items-start gap-2.5 pl-2 pr-2 my-2.5"><span class="text-primary font-black select-none text-lg min-w-[20px]">${num}.</span><span class="flex-1 text-slate-700 font-medium break-words">${content}</span></div>`;
        }
        
        // 3. Check for option-like lines (e.g. "1 Month:", "12 Months:", "Lifetime license:", "Silver:")
        if (/^\s*([\d\w\s_]+(?:Month|Year|License|Plan|Silver|Gold|Server)s?)\s*:\s*(.*)/i.test(escaped)) {
            let match = escaped.match(/^\s*([\d\w\s_]+(?:Month|Year|License|Plan|Silver|Gold|Server)s?)\s*:\s*(.*)/i);
            let label = match[1].replace(/_/g, ' ');
            let rest = match[2];
            return `<div class="flex flex-col sm:flex-row sm:items-baseline gap-1 sm:gap-2.5 pl-2 pr-2 my-3 pb-2 border-b border-slate-100"><span class="text-slate-900 font-extrabold text-[17px] uppercase tracking-wider shrink-0">${label}:</span><span class="flex-1 text-slate-700 font-semibold break-words">${rest}</span></div>`;
        }
        
        // 4. Default paragraphs
        return `<p class="my-3 leading-relaxed text-slate-700 font-medium">${escaped}</p>`;
    });
    let html = processedLines.join('\n');
    
    // 1. Dynamically replace digisofts.com with the current active host, but preserve helpdesk subdomain and email addresses
    let currentProtocol = window.location.protocol;
    let currentHost = window.location.host;
    const domainRegex = /(helpdesk\.digisofts\.com)|((https?:\/\/)?(www\.)?digisofts\.com)/gi;
    html = html.replace(domainRegex, (match, helpdesk, standard, protocol, www, offset, string) => {
        // If the match is preceded by '@', it's part of an email address, keep it unchanged
        if (offset > 0 && string[offset - 1] === '@') {
            return match;
        }
        if (helpdesk) return match; // Keep helpdesk.digisofts.com unchanged
        return `${currentProtocol}//${currentHost}`;
    });
    
    // 2. Convert Markdown links: [Link Title](URL)
    html = html.replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" class="text-secondary hover:underline font-extrabold">$1 →</a>');
    
    // 3. Temporarily extract all anchor tag blocks to protect them and their labels from regex matching
    let anchors = [];
    html = html.replace(/(<a\s+[^>]*>.*?<\/a>)/gi, (match) => {
        anchors.push(match);
        return `::ANCHORPK${anchors.length - 1}::`;
    });
    
    // 4. Convert plain-text emails to mailto links
    const emailRegex = /\b([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9._-]+)\b/g;
    html = html.replace(emailRegex, '<a href="mailto:$1" class="text-secondary hover:underline font-extrabold">$1</a>');
    
    // 5. Convert raw URLs (http:// or https://) without double-wrapping existing anchor tags
    const urlRegex = /(https?:\/\/[^\s<]+)/gi;
    html = html.replace(urlRegex, (match) => {
        let url = match;
        let punc = '';
        const trailingPunc = /[.,;:!)]+$/;
        if (trailingPunc.test(url)) {
            punc = url.match(trailingPunc)[0];
            url = url.replace(trailingPunc, '');
        }
        
        let shortText = url;
        try {
            const parsedUrl = new URL(url);
            if (parsedUrl.pathname && parsedUrl.pathname !== '/') {
                const parts = parsedUrl.pathname.split('/').filter(p => p.trim().length > 0);
                if (parts.length > 0) {
                    const lastPart = parts[parts.length - 1];
                    shortText = lastPart.replace(/\.php$/, '').replace(/[-_]/g, ' ');
                    shortText = shortText.replace(/\b\w/g, char => char.toUpperCase());
                } else {
                    shortText = parsedUrl.hostname;
                }
            } else {
                shortText = parsedUrl.hostname;
            }
        } catch (e) {
            shortText = 'Visit Link';
        }
        return `<a href="${url}" class="text-secondary hover:underline font-extrabold">${shortText} →</a>` + punc;
    });
    
    // 6. Temporarily extract all HTML tags to prevent markdown bold/italic parsing from clashing with HTML tag attributes
    let tags = [];
    html = html.replace(/(<[^>]+>)/g, (match) => {
        tags.push(match);
        return `::TAGPK${tags.length - 1}::`;
    });
    
    // 7. Convert bold tags
    html = html.replace(/\*\*(.*?)\*\*/g, '<strong class="font-extrabold text-slate-900">$1</strong>');
    html = html.replace(/__(.*?)__/g, '<strong class="font-extrabold text-slate-900">$1</strong>');
    
    // 8. Convert italic tags
    html = html.replace(/\*(.*?)\*/g, '<em class="italic text-slate-800">$1</em>');
    html = html.replace(/_(.*?)_/g, '<em class="italic text-slate-800">$1</em>');
    
    // 9. Highlight Rupee Prices with a bold premium text styling (no background box)
    html = html.replace(/(₹\s*[0-9,]+(?:\.[0-9]+)?)/g, '<span class="text-secondary font-black text-[20px] whitespace-nowrap">$1</span>');
    
    // 10. Restore HTML tags
    tags.forEach((tag, index) => {
        html = html.replace(`::TAGPK${index}::`, tag);
    });
    
    // 11. Restore Anchor tag blocks
    anchors.forEach((anchor, index) => {
        html = html.replace(`::ANCHORPK${index}::`, anchor);
    });
    
    return html;
}
</script>
<script src="/assets/js/main.js?v=3"></script>
</body>
</html>
