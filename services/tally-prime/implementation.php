<?php include '../../includes/head.php'; ?>
<?php include '../../includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-success/10">
    
    <section class="relative pt-12 md:pt-20 pb-10 md:pb-16 px-4 bg-slate-950 border-b border-white/5 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-success/20 via-transparent to-transparent opacity-40"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-block px-5 py-2 rounded-full bg-success/10 border border-success/20 text-success font-black text-xs tracking-[0.4em] mb-10">
                    Strategic ERP Transition
                </span>

                <h1 class="text-2xl sm:text-4xl md:text-8xl font-black text-white leading-tight mb-8 tracking-tighter">
                    <span class="normal-case">TallyPrime</span> <span class="text-success text-3xl sm:text-5xl md:text-9xl">Implementation.</span>
                </h1>
                <p class="text-slate-400 text-xl md:text-2xl font-medium leading-relaxed max-w-3xl mx-auto mb-16">
                    A structured, result-oriented approach to implementing <span class="normal-case">TallyPrime</span> in your organization. We align software capabilities with your unique business objectives.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#methodology" class="bg-success text-white px-12 py-6 rounded-2xl font-black text-base tracking-widest hover:bg-success/80 transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95">Our Methodology</a>
                </div>
            </div>
        </div>
    </section>

    
    <section id="methodology" class="py-12 md:py-20 px-4 bg-white">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-24">
                <h2 class="text-sm font-black text-success tracking-[0.5em] mb-6">10-Stage Framework</h2>
                <h3 class="text-2xl sm:text-3xl md:text-6xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tight text-center">Structured <span class="text-success">Success.</span></h3>
                <p class="text-slate-500 text-xl md:text-xl font-medium max-w-3xl mx-auto leading-relaxed">
                    We follow the official Tally implementation standards to ensure a seamless transition from legacy systems to <span class="normal-case">TallyPrime</span>, minimizing business disruption.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-24">
                <?php 
                $stages = [
                    '01' => ['Identify Objectives', 'Defining clear goals like GST compliance, inventory automation, or multi-departmental payroll streamlining.'],
                    '02' => ['Define Scope', 'Establishing project boundaries, timelines, required modules, and user-level security hierarchies.'],
                    '03' => ['System Study', 'Analyzing current manual or legacy software processes to identify pain points and data flow gaps.'],
                    '04' => ['Customization', 'Developing specific add-ons or TDL reports for industry-specific needs like manufacturing or pharma.'],
                    '05' => ['Data Migration', 'Securely moving masters and opening balances from Excel, Tally.ERP 9, or legacy systems with 100% accuracy.'],
                    '06' => ['End-User Training', 'Hands-on sessions for staff on recording transactions, managing statutory compliance, and generating reports.'],
                    '07' => ['Integration Testing', 'Verifying technical stability and interaction between different modules like Sales and Inventory.'],
                    '08' => ['Acceptance Testing', 'Final validation by key users using real-world business scenarios to ensure system readiness.'],
                    '09' => ['Go-Live', 'Transitioning to the live environment, final data sync, and officially starting daily operations.'],
                    '10' => ['Post Go-Live Support', 'Ongoing technical assistance, troubleshooting initial user queries, and periodic system health checks.']
                ];
                foreach($stages as $num => $data): ?>
                <div class="p-6 md:p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 group hover:bg-white hover:shadow-2xl transition-all duration-500 flex gap-8 items-start">
                    <div class="text-4xl font-black text-slate-200 group-hover:text-success transition-colors duration-500"><?php echo $num; ?></div>
                    <div class="space-y-2">
                        <h4 class="text-xl font-black text-slate-900 border-b border-success/20 pb-4"><?php echo $data[0]; ?></h4>
                        <p class="text-slate-500 text-xl font-medium leading-relaxed"><?php echo $data[1]; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-sm font-black text-success tracking-[0.5em] mb-6">Transition Queries</h2>
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Implementation <span class="text-success">FAQ.</span></h3>
            </div>
            
            <div class="space-y-4" x-data="{ active: 1 }">
                <?php 
                $faqs = [
                    'How long does a typical <span class="normal-case">TallyPrime</span> implementation take?' => 'For small businesses, implementation can be completed in 2-3 days. For medium to large enterprises with complex customizations, it typically takes 2-4 weeks.',
                    'Can you implement <span class="normal-case">TallyPrime</span> while we are still using our old system?' => 'Yes, we follow a parallel run strategy where both systems are maintained for a brief period to ensure data accuracy before a complete switch-over.',
                    'Is data migration included in the implementation service?' => 'Absolutely. We ensure your masters, opening balances, and historical data (if required) are migrated securely from your previous software.',
                    'Do you provide industry-specific implementation modules?' => 'Yes, we have specialized implementation roadmaps for Manufacturing, Retail, Distribution, E-commerce, and CA firms.',
                    'What happens if we face issues after go-live?' => 'The 10th stage of our methodology is dedicated to Post Go-Live support, where our team remains on standby to resolve any immediate queries.'
                ];
                $idx = 1;
                foreach($faqs as $q => $a): ?>
                <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-500 bg-white" :class="active === <?php echo $idx; ?> ? 'border-success/20 shadow-lg' : ''">
                    <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" class="w-full flex justify-between items-center p-6 sm:p-8 text-left outline-none group">
                        <span class="text-lg font-bold text-slate-900 group-hover:text-success transition-colors"><?php echo $idx . '. ' . $q; ?></span>
                        <span class="text-xl text-slate-300 transition-transform duration-500" :class="active === <?php echo $idx; ?> ? 'rotate-[225deg] text-success' : ''">+</span>
                    </button>
                    <div x-show="active === <?php echo $idx; ?>" x-collapse><div class="px-8 pb-8 text-slate-500 text-xl leading-relaxed font-medium border-l-4 border-success ml-8"><?php echo $a; ?></div></div>
                </div>
                <?php $idx++; endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-slate-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-success/5 opacity-30 pattern-grid-lg"></div>
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-24 items-center">
                <div class="lg:w-1/2" data-animate="fade-up" style="transition-duration: 1s;">
                    <span class="text-success font-black text-xs tracking-[0.5em] mb-6 block">Professional Excellence</span>
                    <h2 class="text-2xl sm:text-3xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-none">Why Choose <br><span class="text-success text-left">Professional?</span></h2>
                    <p class="text-slate-400 text-xl md:text-xl font-medium leading-relaxed mb-12">
                        A DIY approach can lead to data inconsistencies and inefficient workflows. Professional implementation guarantees:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach(['Accurate Data Mapping', 'Optimized System Performance', 'Reduced Downtime', 'Scalable Architecture'] as $item): ?>
                        <div class="flex items-center gap-4 text-white font-bold text-sm tracking-widest border-l-4 border-success pl-6">
                            <?php echo $item; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full" data-animate="fade-in" style="transition-duration: 1.5s; transition-delay: 400ms;">
                    <div class="bg-white/5 p-6 md:p-12 rounded-[3rem] border border-white/10 backdrop-blur-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-success/10 rounded-bl-full group-hover:scale-150 transition-transform"></div>
                        <h4 class="text-white font-black text-sm tracking-widest mb-10 pb-4 border-b border-white/5 relative z-10 text-center">Business Impact</h4>
                        <div class="grid grid-cols-2 gap-8 relative z-10">
                            <div class="text-center">
                                <div class="text-3xl font-black text-success mb-2">100%</div>
                                <p class="text-slate-400 text-xl font-black tracking-widest">Compliance Ready</p>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-black text-success mb-2">0%</div>
                                <p class="text-slate-400 text-xl font-black tracking-widest">Data Leakage</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-12 md:py-20 px-4 bg-white text-center">
        <div class="container mx-auto">
            <h2 data-animate="fade-in" class="text-2xl sm:text-4xl md:text-7xl font-extrabold text-slate-900 mb-10 tracking-tighter leading-none text-center">Plan Your <br><span class="text-success text-3xl sm:text-5xl md:text-9xl">Rollout.</span></h2>
            <p class="text-slate-500 text-xl md:text-2xl font-medium mb-16 max-w-3xl mx-auto leading-relaxed border-l-4 border-primary pl-6 mx-auto w-fit">Start your <span class="normal-case">TallyPrime</span> journey with a proven roadmap.</p>
            <div class="flex justify-center">
                <a href="/contact.php?service=implementation" class="bg-success text-white px-12 py-6 rounded-2xl font-black text-lg hover:bg-success/80 transition-all shadow-2xl flex items-center justify-center gap-3 active:scale-95 tracking-widest">Request Consultation</a>
            </div>
        </div>
    </section>
</main>

<?php include '../../includes/footer.php'; ?>


