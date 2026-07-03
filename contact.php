<?php
$contact_json_path = __DIR__ . '/variables/contact.json';
$contact_vars = [];
if (file_exists($contact_json_path)) {
    $contact_vars = json_decode(file_get_contents($contact_json_path), true);
}
$phone_val = $contact_vars['phone'] ?? '+91 96505 31116';
$phone_link_val = $contact_vars['phone_link'] ?? 'tel:+919650531116';
$email_val = $contact_vars['email'] ?? 'connect@digisofts.com';
$street = $contact_vars['address']['street'] ?? 'C-712, KLJ, Noida One, Sector 62';
$locality = $contact_vars['address']['locality'] ?? 'Noida';
$postal = $contact_vars['address']['postal_code'] ?? '201309';
$address_full = $street . ', ' . $locality . ' - ' . $postal;
$fb_link = $contact_vars['socials']['facebook'] ?? 'https://www.facebook.com/TallyeInvoice';
$li_link = $contact_vars['socials']['linkedin'] ?? 'https://www.linkedin.com/company/digisoftservices/';
$ig_link = $contact_vars['socials']['instagram'] ?? 'https://www.instagram.com/digisoft_services/';
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10" x-data="{ 
    type: new URLSearchParams(window.location.search).get('type') || 'general',
    get title() {
        if(this.type === 'demo') return 'Book Your <span class=\'text-primary \'>Free Demo.</span>';
        if(this.type === 'expert') return 'Talk to our <span class=\'text-primary \'>Expert Team.</span>';
        return 'Ready to <span class=\'text-primary \'>Get Started?</span>';
    },
    get buttonText() {
        if(this.type === 'demo') return 'Book Free Demo';
        if(this.type === 'expert') return 'Talk to Expert';
        return 'Send Message';
    }
}">
    
    <section class="relative pt-20 md:pt-32 pb-16 md:pb-24 px-4 bg-slate-50 border-b border-slate-100">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.3]"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span x-cloak class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-primary/5 border border-primary/10 text-primary font-bold text-xs tracking-widest mb-8" x-text="type === 'demo' ? 'Schedule a Demo' : (type === 'expert' ? 'Consultation' : 'Get In Touch')"></span>
                <h1 x-cloak class="text-4xl md:text-7xl font-extrabold text-slate-900 leading-tight tracking-tight mb-6" x-html="title"></h1>
                <p x-cloak class="text-slate-500 text-xl md:text-xl font-medium leading-relaxed max-w-2xl mx-auto" x-html="type === 'demo' ? 'Experience the power of <span class=\'normal-case\'>TallyPrime</span> with a personalized walkthrough by our technical architects.' : (type === 'expert' ? 'Get direct answers to your technical questions from our authorized Tally solutions experts.' : 'Contact us for <span class=\'normal-case\'>TallyPrime</span> services, secure cloud hosting, and business automation solutions.')"></p>
            </div>
        </div>
    </section>

    
    <section class="py-24 px-4">
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                
                
                <div class="lg:w-2/5 space-y-12">
                    <div data-animate="fade-up" class="">
                        <h2 class="text-lg font-black text-slate-400 tracking-[0.5em] mb-10">Contact Details</h2>
                        
                        <div class="space-y-6">
                            
                            <a href="https://www.google.com/maps/search/?api=1&query=Digisoft+Services+Noida+One+Sector+62" target="_blank" class="flex gap-6 p-6 rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:border-primary/20 hover:-translate-y-1 transition-all duration-300 group">
                                <div class="shrink-0 w-14 h-14 rounded-xl bg-primary/5 border border-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-primary tracking-widest mb-1">Our Office</h4>
                                    <p class="text-slate-600 text-xl leading-relaxed font-bold">
                                        <?php echo htmlspecialchars($address_full); ?>
                                    </p>
                                </div>
                            </a>

                            
                            <a href="<?php echo htmlspecialchars($phone_link_val); ?>" class="flex gap-6 p-6 rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:border-secondary/20 hover:-translate-y-1 transition-all duration-300 group">
                                <div class="shrink-0 w-14 h-14 rounded-xl bg-secondary/5 border border-secondary/10 flex items-center justify-center text-secondary group-hover:bg-secondary group-hover:text-white transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-secondary tracking-widest mb-1">Call Us</h4>
                                    <p class="text-slate-600 text-xl leading-relaxed font-bold">
                                        <?php echo htmlspecialchars($phone_val); ?>
                                    </p>
                                </div>
                            </a>

                            <!-- Email Us -->
                            <a href="mailto:<?php echo htmlspecialchars($email_val); ?>" class="flex gap-6 p-6 rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:border-success/20 hover:-translate-y-1 transition-all duration-300 group">
                                <div class="shrink-0 w-14 h-14 rounded-xl bg-success/5 border border-success/10 flex items-center justify-center text-success group-hover:bg-success group-hover:text-white transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-success tracking-widest mb-1">Email Us</h4>
                                    <p class="text-slate-600 text-xl leading-relaxed font-bold">
                                        <?php echo htmlspecialchars($email_val); ?>
                                    </p>
                                </div>
                            </a>

                            <!-- Raise a Ticket -->
                            <a href="https://helpdesk.digisofts.com/login.php" target="_blank" class="flex gap-6 p-6 rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:border-primary/20 hover:-translate-y-1 transition-all duration-300 group">
                                <div class="shrink-0 w-14 h-14 rounded-xl bg-primary/5 border border-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-primary tracking-widest mb-1">Support Desk</h4>
                                    <p class="text-slate-600 text-xl leading-relaxed font-bold">
                                        Raise a Ticket
                                    </p>
                                </div>
                            </a>
                        </div>

                        
                        <div class="mt-12">
                            <h4 class="text-sm font-black text-slate-400 tracking-[0.3em] mb-6">Connect with us</h4>
                            <div class="flex gap-4">
                                <a href="<?php echo htmlspecialchars($fb_link); ?>" target="_blank" class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white hover:shadow-lg hover:shadow-primary/20 transition-all duration-300">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                                <a href="<?php echo htmlspecialchars($li_link); ?>" target="_blank" class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white hover:shadow-lg hover:shadow-primary/20 transition-all duration-300">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                </a>
                                <a href="<?php echo htmlspecialchars($ig_link); ?>" target="_blank" class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-secondary hover:text-white hover:shadow-lg hover:shadow-secondary/20 transition-all duration-300">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204 0.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    
                    <div data-animate="fade-in" class="rounded-3xl overflow-hidden border border-slate-200 shadow-2xl h-[350px]">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.553258548902!2d77.361955315082!3d28.613146982425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce56627063f9d%3A0x67375080c9e6583d!2sNoida%20One%2C%20Industrial%20Area%2C%20Sector%2062%2C%20Noida%2C%20Uttar%20Pradesh%20201309!5e0!3m2!1sen!2sin!4v1717050000000!5m2!1sen!2sin" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

                
                <div class="lg:w-3/5" data-animate="fade-up" data-delay="400">
                    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-[0_50px_100px_rgba(0,0,0,0.04)] p-8 md:p-12">
                        <h3 x-cloak class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-8 tracking-tight" x-text="type === 'demo' ? 'Request a Demo.' : (type === 'expert' ? 'Talk to an Expert.' : 'Send us a Message.')"></h3>
                        
                        <form x-data="{ 
                            loading: false, 
                            success: false, 
                            error: false,
                            async submitForm(e) {
                                this.loading = true;
                                this.success = false;
                                this.error = false;
                                const formData = new FormData(e.target);
                                try {
                                    const response = await fetch('forms/save_contact.php', {
                                        method: 'POST',
                                        body: formData
                                    });
                                    const result = await response.json();
                                    if(result.status === 'success') {
                                        this.success = true;
                                        e.target.reset();
                                    } else {
                                        this.error = true;
                                    }
                                } catch (err) {
                                    this.error = true;
                                } finally {
                                    this.loading = false;
                                }
                            }
                        }" @submit.prevent="submitForm">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">First Name *</label>
                                    <input type="text" name="first_name" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Last Name *</label>
                                    <input type="text" name="last_name" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Phone Number *</label>
                                    <input type="tel" name="phone" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Email Address *</label>
                                    <input type="email" name="email" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Company Name *</label>
                                <input type="text" name="company" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Services Interested In *</label>
                                    <select name="service" required class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 appearance-none cursor-pointer">
                                        <option value="">--- Select Choice ---</option>
                                        <option value="TallyPrime Services" :selected="type === 'demo'">TallyPrime Services</option>
                                        <option value="DigiCloud Hosting">DigiCloud Hosting</option>
                                        <option value="SharePro">SharePro</option>
                                        <option value="Custom Integration" :selected="type === 'expert'">Custom Integration</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Are you a Tally User?</label>
                                    <div class="flex gap-4">
                                        <label class="flex-1 cursor-pointer">
                                            <input type="radio" name="is_tally_user" value="Yes" class="hidden peer">
                                            <div class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 text-center font-bold text-slate-900 peer-checked:bg-primary peer-checked:text-white transition-all">Yes</div>
                                        </label>
                                        <label class="flex-1 cursor-pointer">
                                            <input type="radio" name="is_tally_user" value="No" class="hidden peer">
                                            <div class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 text-center font-bold text-slate-900 peer-checked:bg-primary peer-checked:text-white transition-all">No</div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-8">
                                <label class="block text-sm font-black text-slate-400 tracking-widest mb-2">Message (Optional)</label>
                                <textarea name="message" rows="4" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300"></textarea>
                            </div>

                            <button type="submit" :disabled="loading" class="w-full bg-primary text-white py-6 rounded-2xl font-black text-base tracking-widest hover:bg-primary-dark transition-all shadow-xl shadow-primary/20 flex items-center justify-center gap-4 relative overflow-hidden active:scale-95 disabled:opacity-70">
                                <span x-show="!loading" x-text="buttonText"></span>
                                <span x-show="loading" class="flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Sending...
                                </span>
                            </button>

                            
                            <div x-show="success" x-transition class="mt-6 p-5 bg-success/10 border border-success/20 rounded-2xl flex items-center gap-4">
                                <div class="w-10 h-10 bg-success rounded-full flex items-center justify-center text-white text-xl">✓</div>
                                <div>
                                    <p class="font-black text-success text-lg tracking-widest">Message Sent</p>
                                    <p class="text-slate-500 text-xl font-bold">Our team will contact you shortly.</p>
                                </div>
                            </div>
                            <div x-show="error" x-transition class="mt-6 p-5 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-4">
                                <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center text-white text-xl">!</div>
                                <div>
                                    <p class="font-black text-red-500 text-lg tracking-widest">Error Detected</p>
                                    <p class="text-slate-500 text-xl font-bold">Please try again or call us directly.</p>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

