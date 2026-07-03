<?php 
include 'includes/head.php'; 
include 'includes/header.php'; 
require_once 'includes/tally-scraper.php';

// Fetch tally update details via Option B caching strategy
$tally_data = get_tally_updates();
?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    <!-- Hero Header -->
    <section class="relative pt-20 md:pt-32 pb-16 md:pb-24 px-4 bg-slate-50 border-b border-slate-100">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.3]"></div>
        <div class="container mx-auto relative z-10 text-center">
            <div data-animate="fade-up" class="">
                <span class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-primary/5 border border-primary/10 text-primary font-bold text-xs tracking-widest mb-8">
                    What's New in TallyPrime
                </span>
                <h1 class="text-4xl md:text-7xl font-extrabold text-slate-900 leading-tight tracking-tight mb-6">
                    Latest <span class="text-primary normal-case"><?php echo htmlspecialchars($tally_data['version'] ?? 'TallyPrime'); ?></span> Updates
                </h1>
                <p class="text-slate-500 text-xl md:text-xl font-medium leading-relaxed max-w-3xl mx-auto">
                    Explore the cutting-edge features of the latest TallyPrime version. 
                    Empower your enterprise with smarter accounting, simplified backup, and robust banking integration.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Features Section -->
    <section class="py-24 px-6 md:px-12 lg:px-24 relative">
        <div class="container mx-auto">
            <?php if ($tally_data && !empty($tally_data['features'])): ?>

                <div class="space-y-32">
                    <?php foreach ($tally_data['features'] as $index => $feature): 
                        $is_even = ($index % 2 === 0);
                        // Convert title to a slug for ID anchoring
                        $anchor = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $feature['title']));
                    ?>
                        <div id="<?php echo $anchor; ?>" class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24 border-b border-slate-100 pb-24 last:border-0 last:pb-0">
                            <!-- Content Box -->
                            <div class="w-full lg:w-1/2 <?php echo $is_even ? 'lg:order-1' : 'lg:order-2'; ?> space-y-8">
                                <span class="text-primary font-black text-xs tracking-[0.25em] bg-primary/5 px-4 py-1.5 rounded-full border border-primary/10">FEATURE <?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></span>
                                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                    <?php echo htmlspecialchars($feature['title']); ?>
                                </h2>
                                <div class="text-slate-500 text-lg md:text-xl leading-relaxed font-medium space-y-5">
                                    <?php 
                                        $paragraphs = explode("\n\n", $feature['description']);
                                        foreach ($paragraphs as $paragraph) {
                                            if (trim($paragraph)) {
                                                echo '<p>' . nl2br(htmlspecialchars($paragraph)) . '</p>';
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="pt-4">
                                    <?php
                                        // Pull the cleaned version (e.g. "Release 7.1") from cached data
                                        $ver_text = isset($tally_data['version']) ? str_replace('TallyPrime ', '', $tally_data['version']) : 'Latest Release';
                                        $whatsapp_msg = "Hello, I want to know more about Tally " . $ver_text . " feature: " . $feature['title'];
                                        $whatsapp_url = "https://wa.me/919650531116?text=" . urlencode($whatsapp_msg);
                                    ?>
                                    <a href="<?php echo htmlspecialchars($whatsapp_url); ?>" 
                                       target="_blank"
                                       class="inline-flex items-center gap-2 bg-slate-900 text-white hover:bg-primary px-8 py-4 rounded-xl font-bold text-xs tracking-widest uppercase transition-all duration-300 shadow-xl shadow-slate-900/10 hover:shadow-primary/20 hover:-translate-y-0.5">
                                        Ask Our Experts
                                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Media Box -->
                            <div class="w-full lg:w-1/2 <?php echo $is_even ? 'lg:order-2' : 'lg:order-1'; ?>">
                                <?php if (!empty($feature['image'])): ?>
                                    <div class="relative group rounded-3xl overflow-hidden bg-slate-50 border border-slate-100 shadow-xl transition-all duration-500 hover:shadow-2xl hover:border-primary/20">
                                        <img src="<?php echo htmlspecialchars($feature['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($feature['title']); ?>" 
                                             class="w-full h-auto object-cover max-h-[460px] transition-transform duration-700 group-hover:scale-[1.01]" 
                                             loading="lazy" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/10 to-transparent pointer-events-none"></div>
                                    </div>
                                <?php else: ?>
                                    <!-- Fallback stylish graphic if image isn't available -->
                                    <div class="aspect-video rounded-3xl bg-gradient-to-br from-primary/5 to-slate-50 border border-slate-100 flex items-center justify-center p-12">
                                        <div class="text-center space-y-4">
                                            <div class="w-16 h-16 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mx-auto text-2xl font-black">TP</div>
                                            <p class="text-slate-400 font-bold text-sm tracking-wider">Visual Guide in Main Documentation</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <!-- Fallback/Loading State -->
                <div class="text-center py-20 max-w-md mx-auto space-y-6">
                    <div class="w-16 h-16 border-4 border-primary border-t-transparent rounded-full animate-spin mx-auto"></div>
                    <h3 class="text-2xl font-bold text-slate-800">Fetching Release Notes</h3>
                    <p class="text-slate-400 font-medium leading-relaxed">
                        We are currently pulling the latest TallyPrime details from TallySolutions. Please refresh the page in a moment.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="py-24 px-6 md:px-12 lg:px-24 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:30px_30px] opacity-[0.05]"></div>
        <div class="container mx-auto relative z-10 max-w-4xl text-center space-y-10">
            <span class="inline-block text-xs font-black tracking-[0.3em] text-primary">AUTHORIZED TALLY SOLUTIONS PARTNER</span>
            <h2 class="text-3xl md:text-6xl font-black tracking-tight leading-tight">
                Upgrade to the Latest TallyPrime Version
            </h2>
            <p class="text-slate-400 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed">
                Take advantage of automated backups, smart details searching, and direct connected banking built straight into your ERP.
            </p>
            <div class="flex flex-col sm:flex-row gap-5 justify-center pt-6 max-w-md mx-auto sm:max-w-none">
                <a href="/contact.php?type=demo" class="bg-primary text-white hover:bg-primary-dark px-10 py-5 rounded-xl font-bold text-xs tracking-widest uppercase transition-all duration-300 shadow-xl shadow-primary/20 hover:-translate-y-0.5">Book Free Demo</a>
                <a href="/contact.php?type=expert" class="bg-white/10 text-white border border-white/10 hover:bg-white hover:text-slate-900 px-10 py-5 rounded-xl font-bold text-xs tracking-widest uppercase transition-all duration-300 hover:-translate-y-0.5">Consult with Partner</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
