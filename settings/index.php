<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
session_start();
error_reporting(0);
ini_set('display_errors', 0);

require_once dirname(__DIR__) . '/includes/secrets_store.php';
$settings_pass_hash = get_secret('settings_password_hash');

if (empty($_SESSION['settings_csrf'])) {
    $_SESSION['settings_csrf'] = bin2hex(random_bytes(32));
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    sleep(1);
    if ($settings_pass_hash && password_verify($_POST['password'], $settings_pass_hash)) {
        session_regenerate_id(true);
        $_SESSION['settings_auth'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials. Access Denied.';
    }
}

$authenticated = isset($_SESSION['settings_auth']) && $_SESSION['settings_auth'] === true;

// Load config file values to populate forms
$variables_dir = dirname(__DIR__) . '/variables/';

$contact = [];
$contact_file = $variables_dir . 'contact.json';
if (file_exists($contact_file)) {
    $contact = json_decode(file_get_contents($contact_file), true) ?: [];
}

$experience = [];
$experience_file = $variables_dir . 'experience.json';
if (file_exists($experience_file)) {
    $experience = json_decode(file_get_contents($experience_file), true) ?: [];
}

// API keys / secret URL are read from the central secrets store.
$google_apps_script_url = get_secret('google_apps_script_url');
$serpapi_key = get_secret('serpapi_key');

// The (non-secret) reviews lock flag still lives in the JSON config.
$google_reviews = [];
$reviews_config_file = $variables_dir . 'google_reviews_config.json';
if (file_exists($reviews_config_file)) {
    $google_reviews = json_decode(file_get_contents($reviews_config_file), true) ?: [];
}

$reviews_cache = [];
$reviews_file = $variables_dir . 'reviews.json';
if (file_exists($reviews_file)) {
    $reviews_cache = json_decode(file_get_contents($reviews_file), true) ?: [];
}

$pricing = [];
$pricing_file = $variables_dir . 'pricing.json';
if (file_exists($pricing_file)) {
    $pricing = json_decode(file_get_contents($pricing_file), true) ?: [];
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables Panel | Digisoft Settings</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E40AF', // Deep blue
                        secondary: '#0D9488', // Teal
                        success: '#16A34A',
                        darkBg: '#0F172A',
                        darkCard: '#1E293B'
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, button {
            font-family: 'Outfit', sans-serif;
        }
        [x-cloak] { display: none !important; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen relative overflow-x-hidden selection:bg-primary/10">

    <!-- Decorative Gradients -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-primary/10 rounded-full filter blur-[100px] pointer-events-none -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-secondary/10 rounded-full filter blur-[100px] pointer-events-none translate-x-1/2 translate-y-1/2"></div>

    <?php if (!$authenticated): ?>
        <!-- LOGIN VIEW -->
        <div class="min-h-screen flex items-center justify-center p-6 relative z-10">
            <div class="max-w-md w-full">
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white border border-slate-200 shadow-lg mb-6 group overflow-hidden">
                        <span class="text-2xl font-black text-primary group-hover:scale-110 transition-transform">⚙️</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900">Variables <span class="text-primary">Console.</span></h1>
                    <p class="text-slate-500 font-bold uppercase tracking-wider text-xs mt-3">Non-Tech Settings Dashboard</p>
                </div>

                <div class="bg-white/80 p-8 rounded-3xl border border-slate-200/80 shadow-xl glass">
                    <?php if ($error): ?>
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-center gap-3 text-red-600 text-sm font-semibold">
                            <span>⚠️</span> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="login" value="1">
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">Access Passkey</label>
                            <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-5 py-4 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-300" placeholder="••••••••">
                        </div>
                        <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-xl font-bold text-sm tracking-widest hover:bg-primary transition-all shadow-lg active:scale-[0.98] uppercase">Unlock Configuration</button>
                    </form>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- DASHBOARD VIEW -->
        <div x-data="{ 
            activeTab: 'contact',
            loading: false,
            feedback: { show: false, status: 'success', message: '' },
            triggerFeedback(status, message) {
                this.feedback.show = true;
                this.feedback.status = status;
                this.feedback.message = message;
                setTimeout(() => { this.feedback.show = false; }, 4000);
            },
            async saveForm(e, actionName) {
                this.loading = true;
                const formData = new FormData(e.target);
                formData.append('action', actionName);
                formData.append('csrf_token', '<?php echo $_SESSION['settings_csrf']; ?>');

                try {
                    const res = await fetch('api.php', { method: 'POST', body: formData });
                    const data = await res.json();
                    if (data.status === 'success') {
                        this.triggerFeedback('success', 'Changes updated and saved successfully.');
                    } else {
                        this.triggerFeedback('error', data.message || 'Error occurred while saving.');
                    }
                } catch (err) {
                    this.triggerFeedback('error', 'Network communication failed.');
                } finally {
                    this.loading = false;
                }
            },
            async clearCache(type) {
                if (!confirm('Are you sure you want to clear this cache? Next visitor will experience a temporary delay while the cache is rebuilt.')) return;
                this.loading = true;
                const formData = new FormData();
                formData.append('action', 'clear_cache');
                formData.append('type', type);
                formData.append('csrf_token', '<?php echo $_SESSION['settings_csrf']; ?>');

                try {
                    const res = await fetch('api.php', { method: 'POST', body: formData });
                    const data = await res.json();
                    if (res.ok && data.status === 'success') {
                        this.triggerFeedback('success', 'Cache cleared successfully.');
                    } else {
                        this.triggerFeedback('error', data.message || 'Failed to clear cache.');
                    }
                } catch (err) {
                    this.triggerFeedback('error', 'Network communication failed.');
                } finally {
                    this.loading = false;
                }
            }
        }" x-cloak class="min-h-screen flex flex-col relative z-10">

            <!-- Navbar -->
            <nav class="bg-white border-b border-slate-200/80 shadow-sm shrink-0">
                <div class="max-w-[1400px] mx-auto px-6 h-20 flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <span class="text-xl">⚙️</span>
                        <div>
                            <h2 class="text-md font-extrabold text-slate-900 leading-none">Variables <span class="text-primary">Panel</span></h2>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Authorized Settings Panel</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-6">
                        <div x-show="loading" class="flex items-center gap-2 px-3 py-1.5 bg-primary/5 rounded-full border border-primary/10">
                            <svg class="animate-spin h-3.5 w-3.5 text-primary" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span class="text-[10px] font-bold text-primary tracking-wider uppercase">Syncing...</span>
                        </div>
                        <a href="?logout=1" class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-xs font-bold tracking-wider uppercase hover:bg-red-600 hover:text-white transition-all">Logout</a>
                    </div>
                </div>
            </nav>

            <!-- Floating Feedback Toast -->
            <div x-show="feedback.show" x-transition class="fixed bottom-6 right-6 z-50 max-w-sm rounded-2xl shadow-2xl p-5 border flex items-start gap-4 transition-all"
                 :class="feedback.status === 'success' ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800'">
                <div class="text-lg" x-text="feedback.status === 'success' ? '✅' : '⚠️'"></div>
                <div>
                    <h4 class="font-bold text-sm" x-text="feedback.status === 'success' ? 'Settings Saved' : 'Operation Failed'"></h4>
                    <p class="text-xs font-semibold opacity-90 mt-1" x-text="feedback.message"></p>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 max-w-[1400px] w-full mx-auto p-6 flex flex-col lg:flex-row gap-8">
                <!-- Navigation Tabs -->
                <div class="w-full lg:w-1/4 shrink-0 flex flex-col gap-2">
                    <button @click="activeTab = 'contact'" :class="activeTab === 'contact' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white hover:bg-slate-100 text-slate-600'" class="w-full text-left px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center gap-3">
                        <span>📞</span> Contact & Address
                    </button>
                    <button @click="activeTab = 'experience'" :class="activeTab === 'experience' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white hover:bg-slate-100 text-slate-600'" class="w-full text-left px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center gap-3">
                        <span>📊</span> Company Profile
                    </button>
                    <button @click="activeTab = 'api'" :class="activeTab === 'api' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white hover:bg-slate-100 text-slate-600'" class="w-full text-left px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center gap-3">
                        <span>🔑</span> APIs & Credentials
                    </button>
                    <button @click="activeTab = 'reviews'" :class="activeTab === 'reviews' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white hover:bg-slate-100 text-slate-600'" class="w-full text-left px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center gap-3">
                        <span>⭐️</span> Client Reviews
                    </button>
                    <button @click="activeTab = 'pricing'" :class="activeTab === 'pricing' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white hover:bg-slate-100 text-slate-600'" class="w-full text-left px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center gap-3">
                        <span>🏷️</span> Pricing & Licensing
                    </button>
                    <button @click="activeTab = 'cache'" :class="activeTab === 'cache' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white hover:bg-slate-100 text-slate-600'" class="w-full text-left px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center gap-3">
                        <span>🧹</span> Cache Management
                    </button>
                </div>

                <!-- Main Panels -->
                <div class="flex-1 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm relative">

                    <!-- CONTACT & ADDRESS TAB -->
                    <div x-show="activeTab === 'contact'" class="space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-xl font-black text-slate-800">Contact & Address Variables</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1">These settings populate site-wide headers, footers, phone link actions, and office locator scripts.</p>
                        </div>

                        <form @submit.prevent="saveForm($event, 'save_contact')" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Display Telephone</label>
                                    <input type="text" name="phone" value="<?php echo htmlspecialchars($contact['phone'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Dialer Link Value (tel:)</label>
                                    <input type="text" name="phone_link" value="<?php echo htmlspecialchars($contact['phone_link'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Contact Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($contact['email'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">WhatsApp Link Number</label>
                                    <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($contact['whatsapp'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                            </div>

                            <div class="border-t border-slate-100 pt-6">
                                <h4 class="text-sm font-bold text-slate-700 mb-4">Office Locator Coordinates & Address</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Street / Block</label>
                                        <input type="text" name="street" value="<?php echo htmlspecialchars($contact['address']['street'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">City / Locality</label>
                                        <input type="text" name="locality" value="<?php echo htmlspecialchars($contact['address']['locality'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Postal Zipcode</label>
                                        <input type="text" name="postal_code" value="<?php echo htmlspecialchars($contact['address']['postal_code'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Latitude Coordinate</label>
                                        <input type="text" name="latitude" value="<?php echo htmlspecialchars($contact['address']['latitude'] ?? ''); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Longitude Coordinate</label>
                                        <input type="text" name="longitude" value="<?php echo htmlspecialchars($contact['address']['longitude'] ?? ''); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-slate-100 pt-6">
                                <h4 class="text-sm font-bold text-slate-700 mb-4">Social Handles Links</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Facebook Page</label>
                                        <input type="text" name="facebook" value="<?php echo htmlspecialchars($contact['socials']['facebook'] ?? ''); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">LinkedIn Company</label>
                                        <input type="text" name="linkedin" value="<?php echo htmlspecialchars($contact['socials']['linkedin'] ?? ''); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1 mt-4">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Instagram Profile</label>
                                        <input type="text" name="instagram" value="<?php echo htmlspecialchars($contact['socials']['instagram'] ?? ''); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1 mt-4">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">YouTube Channel</label>
                                        <input type="text" name="youtube" value="<?php echo htmlspecialchars($contact['socials']['youtube'] ?? ''); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" :disabled="loading" class="w-full md:w-auto bg-slate-900 hover:bg-primary text-white font-bold text-xs tracking-widest uppercase px-10 py-4.5 rounded-xl transition-all shadow-md disabled:opacity-50">Save Contact Settings</button>
                        </form>
                    </div>

                    <!-- COMPANY PROFILE TAB -->
                    <div x-show="activeTab === 'experience'" class="space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-xl font-black text-slate-800">Company Profile & Ratings Variables</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1">Controls calculations of operational years, client ratings, and certificates links.</p>
                        </div>

                        <form @submit.prevent="saveForm($event, 'save_experience')" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Company Start Year (for dynamic calculations)</label>
                                    <input type="number" name="start_year" value="<?php echo htmlspecialchars($experience['start_year'] ?? 2010); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Successful Installations (Count Label)</label>
                                    <input type="text" name="installations" value="<?php echo htmlspecialchars($experience['installations'] ?? '2000+'); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Tally Certified Tier Label</label>
                                    <input type="text" name="tally_rating" value="<?php echo htmlspecialchars($experience['tally_rating'] ?? 'Tally 3-Star'); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Google Review Average Rating (e.g. 4.9)</label>
                                    <input type="text" name="google_rating" value="<?php echo htmlspecialchars($experience['google_rating'] ?? '4.9'); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Tally Official Partner Profile link</label>
                                <input type="url" name="tally_link" value="<?php echo htmlspecialchars($experience['tally_link'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Google Maps Business Review Profile Link</label>
                                <input type="url" name="google_link" value="<?php echo htmlspecialchars($experience['google_link'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                            </div>

                            <button type="submit" :disabled="loading" class="w-full md:w-auto bg-slate-900 hover:bg-primary text-white font-bold text-xs tracking-widest uppercase px-10 py-4.5 rounded-xl transition-all shadow-md disabled:opacity-50">Save Experience Settings</button>
                        </form>
                    </div>

                    <!-- APIs & CREDENTIALS TAB -->
                    <div x-show="activeTab === 'api'" class="space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-xl font-black text-slate-800">APIs & Integrations Configuration</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1">Contains access links and keys linking the AI chat dispatcher and the Reviews cache puller.</p>
                        </div>

                        <form @submit.prevent="saveForm($event, 'save_credentials')" class="space-y-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Google Sheets Script Web App URL</label>
                                <input type="url" name="google_apps_script_url" value="<?php echo htmlspecialchars($google_apps_script_url ?? ''); ?>" placeholder="https://script.google.com/macros/s/.../exec" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                <span class="block text-[10px] text-slate-400 leading-normal">The target script receiving AI leads parsed automatically from AlpineJS chatbot sessions. See <a href="/project details and contents/google_sheets_setup.md" class="text-primary hover:underline">Setup Guide</a>.</span>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">SerpApi Maps Authenticator Key</label>
                                <input type="text" name="serpapi_key" value="<?php echo htmlspecialchars($serpapi_key ?? ''); ?>" placeholder="Enter SerpApi Developer Token" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                <span class="block text-[10px] text-slate-400 leading-normal">Credential utilized by the daily reviews caching cron to download ratings from Google Maps.</span>
                            </div>

                            <button type="submit" :disabled="loading" class="w-full md:w-auto bg-slate-900 hover:bg-primary text-white font-bold text-xs tracking-widest uppercase px-10 py-4.5 rounded-xl transition-all shadow-md disabled:opacity-50">Save API Credentials</button>
                        </form>

                        <!-- Change Panel Password -->
                        <div x-data="{ cur:'', nw:'', cf:'', busy:false, msg:'', ok:false,
                            async change() {
                                this.msg='';
                                if (this.nw.length < 6) { this.ok=false; this.msg='New password must be at least 6 characters.'; return; }
                                if (this.nw !== this.cf) { this.ok=false; this.msg='New password and confirmation do not match.'; return; }
                                this.busy=true;
                                const fd = new FormData();
                                fd.append('action','change_password');
                                fd.append('current_password', this.cur);
                                fd.append('new_password', this.nw);
                                fd.append('csrf_token','<?php echo $_SESSION['settings_csrf']; ?>');
                                try {
                                    const res = await fetch('api.php', { method:'POST', body: fd });
                                    const data = await res.json();
                                    if (data.status === 'success') { this.ok=true; this.msg='Password changed successfully.'; this.cur=''; this.nw=''; this.cf=''; }
                                    else { this.ok=false; this.msg=data.message || 'Could not change password.'; }
                                } catch(e) { this.ok=false; this.msg='Network error. Please try again.'; }
                                finally { this.busy=false; }
                            }
                        }" class="border-t border-slate-100 pt-8 mt-8">
                            <h3 class="text-xl font-black text-slate-800">🔒 Change Panel Password</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1 mb-5">Update the password used to log in to this Settings panel. Your current password is required.</p>
                            <form @submit.prevent="change()" class="space-y-4 max-w-md">
                                <input type="password" x-model="cur" placeholder="Current password" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                <input type="password" x-model="nw" placeholder="New password (min 6 characters)" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                <input type="password" x-model="cf" placeholder="Confirm new password" required class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                <p x-show="msg" x-text="msg" :class="ok ? 'text-green-600' : 'text-red-600'" class="text-xs font-bold"></p>
                                <button type="submit" :disabled="busy" class="w-full md:w-auto bg-slate-900 hover:bg-primary text-white font-bold text-xs tracking-widest uppercase px-10 py-4.5 rounded-xl transition-all shadow-md disabled:opacity-50">Update Password</button>
                            </form>
                        </div>
                    </div>

                    <!-- CLIENT REVIEWS TAB -->
                    <div x-show="activeTab === 'reviews'" class="space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-xl font-black text-slate-800">Client Testimonials Editor</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1">Directly edit the 3 client reviews displayed on the homepage. Check the lock option below if you do not want your changes to be overwritten by Google reviews sync.</p>
                        </div>

                        <form @submit.prevent="saveForm($event, 'save_reviews')" class="space-y-8">
                            <div class="flex items-center gap-3 py-2 bg-slate-50 border border-slate-200 rounded-2xl p-6">
                                <input type="checkbox" name="reviews_locked" value="1" id="reviews_locked" <?php echo (isset($google_reviews['reviews_locked']) && $google_reviews['reviews_locked'] === true) ? 'checked' : ''; ?> class="w-4 h-4 text-primary border-slate-300 rounded focus:ring-primary">
                                <label for="reviews_locked" class="text-xs font-bold text-slate-700 uppercase tracking-wider cursor-pointer">Lock Testimonials (Disable Auto Google Sync)</label>
                            </div>

                            <?php for ($i = 0; $i < 3; $i++): 
                                $rev = $reviews_cache[$i] ?? [];
                            ?>
                                <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                                    <h4 class="text-sm font-bold text-primary uppercase tracking-wider">Testimonial #<?php echo $i + 1; ?></h4>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Author Name</label>
                                            <input type="text" name="author_<?php echo $i; ?>" value="<?php echo htmlspecialchars($rev['author_name'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                        </div>
                                        <div class="space-y-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Company / Designation</label>
                                            <input type="text" name="company_<?php echo $i; ?>" value="<?php echo htmlspecialchars($rev['company'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Rating (1-5 Stars)</label>
                                            <select name="rating_<?php echo $i; ?>" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                                <option value="5" <?php echo ($rev['rating'] ?? 5) == 5 ? 'selected' : ''; ?>>5 Stars</option>
                                                <option value="4" <?php echo ($rev['rating'] ?? 5) == 4 ? 'selected' : ''; ?>>4 Stars</option>
                                                <option value="3" <?php echo ($rev['rating'] ?? 5) == 3 ? 'selected' : ''; ?>>3 Stars</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Relative Date Description</label>
                                            <input type="text" name="relative_time_<?php echo $i; ?>" value="<?php echo htmlspecialchars($rev['relative_time'] ?? 'Recent'); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                        </div>
                                    </div>

                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Review Content / Testimonial Text</label>
                                        <textarea name="text_<?php echo $i; ?>" rows="3" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-950 leading-relaxed"><?php echo htmlspecialchars($rev['text'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            <?php endfor; ?>

                            <button type="submit" :disabled="loading" class="w-full md:w-auto bg-slate-900 hover:bg-primary text-white font-bold text-xs tracking-widest uppercase px-10 py-4.5 rounded-xl transition-all shadow-md disabled:opacity-50">Save Testimonials</button>
                        </form>
                    </div>

                    <!-- PRICING & LICENSING TAB -->
                    <div x-show="activeTab === 'pricing'" class="space-y-6 animate-fade-in">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-xl font-black text-slate-800">Pricing & Licensing Configurations</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1">Manage single-user, multi-user, server, and TSS renewal subscription costs across the entire website and AI chatbot knowledge base.</p>
                        </div>

                        <form @submit.prevent="saveForm($event, 'save_pricing')" class="space-y-8">
                            <!-- Silver Pricing -->
                            <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                                <h4 class="text-sm font-bold text-primary uppercase tracking-wider">TallyPrime Silver (Single User) Costs</h4>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">1 Month Price (₹)</label>
                                        <input type="text" name="silver_1m" value="<?php echo htmlspecialchars($pricing['silver']['1_month'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">3 Month Price (₹)</label>
                                        <input type="text" name="silver_3m" value="<?php echo htmlspecialchars($pricing['silver']['3_month'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">12 Month Price (₹)</label>
                                        <input type="text" name="silver_12m" value="<?php echo htmlspecialchars($pricing['silver']['12_month'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Lifetime License Price (₹)</label>
                                        <input type="text" name="silver_lt" value="<?php echo htmlspecialchars($pricing['silver']['lifetime'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <!-- Gold Pricing -->
                            <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                                <h4 class="text-sm font-bold text-secondary uppercase tracking-wider">TallyPrime Gold (Multi-User) Costs</h4>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">1 Month Price (₹)</label>
                                        <input type="text" name="gold_1m" value="<?php echo htmlspecialchars($pricing['gold']['1_month'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">3 Month Price (₹)</label>
                                        <input type="text" name="gold_3m" value="<?php echo htmlspecialchars($pricing['gold']['3_month'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">12 Month Price (₹)</label>
                                        <input type="text" name="gold_12m" value="<?php echo htmlspecialchars($pricing['gold']['12_month'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Lifetime License Price (₹)</label>
                                        <input type="text" name="gold_lt" value="<?php echo htmlspecialchars($pricing['gold']['lifetime'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <!-- Server Pricing -->
                            <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                                <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">TallyPrime Server Cost</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Server Lifetime License Price (₹)</label>
                                        <input type="text" name="server_lt" value="<?php echo htmlspecialchars($pricing['server']['lifetime'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <!-- TSS 1-Year Renewals -->
                            <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                                <h4 class="text-sm font-bold text-primary uppercase tracking-wider">TSS 1-Year Renewal Costs</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Silver Single User (₹)</label>
                                        <input type="text" name="tss_1y_silver" value="<?php echo htmlspecialchars($pricing['tss_1year']['silver'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Auditor Edition (₹)</label>
                                        <input type="text" name="tss_1y_auditor" value="<?php echo htmlspecialchars($pricing['tss_1year']['auditor'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Gold Multi-User (₹)</label>
                                        <input type="text" name="tss_1y_gold" value="<?php echo htmlspecialchars($pricing['tss_1year']['gold'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <!-- TSS 2-Year Renewals -->
                            <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                                <h4 class="text-sm font-bold text-secondary uppercase tracking-wider">TSS 2-Year Renewal Costs</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Silver Single User (₹)</label>
                                        <input type="text" name="tss_2y_silver" value="<?php echo htmlspecialchars($pricing['tss_2year']['silver'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Auditor Edition (₹)</label>
                                        <input type="text" name="tss_2y_auditor" value="<?php echo htmlspecialchars($pricing['tss_2year']['auditor'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Gold Multi-User (₹)</label>
                                        <input type="text" name="tss_2y_gold" value="<?php echo htmlspecialchars($pricing['tss_2year']['gold'] ?? ''); ?>" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 bg-white focus:border-primary outline-none transition-all font-semibold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" :disabled="loading" class="w-full md:w-auto bg-slate-900 hover:bg-primary text-white font-bold text-xs tracking-widest uppercase px-10 py-4.5 rounded-xl transition-all shadow-md disabled:opacity-50">Save Pricing Settings</button>
                        </form>
                    </div>

                    <!-- CACHE MANAGEMENT TAB -->
                    <div x-show="activeTab === 'cache'" class="space-y-8">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-xl font-black text-slate-800">Cache Flushing & Clearing</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1">Manually force clear locally cached files to sync updates immediately without waiting 24 hours.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Google Reviews Cache -->
                            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">⭐️</span>
                                        <h4 class="text-md font-bold text-slate-800">Google Reviews Cache</h4>
                                    </div>
                                    <p class="text-xs text-slate-400 leading-relaxed mt-2 font-medium">Deletes the local cache `reviews.json`. Next visitor load will pull fresh ratings from SerpApi and filter them through the Groq AI model.</p>
                                </div>
                                <button @click="clearCache('reviews')" :disabled="loading" class="mt-6 w-full py-3 bg-slate-900 text-white font-bold text-xs uppercase tracking-wider rounded-xl hover:bg-red-600 transition-all disabled:opacity-50">Force Flush Reviews</button>
                            </div>

                            <!-- Tally Release Notes Cache -->
                            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">📦</span>
                                        <h4 class="text-md font-bold text-slate-800">Tally Release Notes</h4>
                                    </div>
                                    <p class="text-xs text-slate-400 leading-relaxed mt-2 font-medium">Deletes the cached scraper database `tally-updates.json`. Instantly forces updates page to scrape TallySolutions for version additions.</p>
                                </div>
                                <button @click="clearCache('updates')" :disabled="loading" class="mt-6 w-full py-3 bg-slate-900 text-white font-bold text-xs uppercase tracking-wider rounded-xl hover:bg-red-600 transition-all disabled:opacity-50">Force Flush Scraper Cache</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    <?php endif; ?>

</body>
</html>
