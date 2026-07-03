<?php
error_reporting(0);
ini_set('display_errors', 0);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
session_start();

require_once dirname(__DIR__) . '/includes/secrets_store.php';
$admin_user = 'admin';
$admin_pass_hash = get_secret('admin_password_hash');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    sleep(1);
    if ($_POST['username'] === $admin_user && $admin_pass_hash && password_verify($_POST['password'], $admin_pass_hash)) {
        session_regenerate_id(true);
        $_SESSION['authenticated'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials. Access Denied.';
    }
}

$authenticated = isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;

$leads = [];
if ($authenticated) {
    $json_file = dirname(__DIR__) . '/forms/leads.json';
    if (file_exists($json_file)) {
        $leads = json_decode(file_get_contents($json_file), true) ?: [];
        foreach ($leads as &$lead) {
            if (!isset($lead['status'])) $lead['status'] = 'New';
            $lead['fe_id'] = md5($lead['timestamp'] . $lead['email']);
        }
        usort($leads, function($a, $b) {
            return strtotime($b['timestamp']) - strtotime($a['timestamp']);
        });
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lead Console | Digisoft Admin</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-900 min-h-screen font-sans selection:bg-primary/10">

    <?php if (!$authenticated): ?>
        <div class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:32px_32px] opacity-[0.4]"></div>
            <div class="max-w-md w-full relative z-10">
                <div class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-[2rem] bg-white border border-slate-200 shadow-xl mb-8 group overflow-hidden relative">
                        <div class="absolute inset-0 bg-primary/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <img src="/assets/img/favicon.ico" alt="Digisoft" class="w-10 h-10 relative z-10" width="208" height="52" loading="lazy">
                    </div>
                    <h1 class="text-3xl font-black tracking-tight text-slate-900">Secure <span class="text-primary">Vault.</span></h1>
                    <p class="text-slate-500 text-xl font-black uppercase tracking-[0.2em] mt-3">Administrative Access Only</p>
                </div>

                <div class="bg-white p-10 rounded-[3rem] border border-slate-200 shadow-[0_40px_100px_rgba(0,0,0,0.06)]">
                    <?php if ($error): ?>
                        <div class="mb-8 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-center gap-4 text-red-600 text-base font-black tracking-widest">
                            <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-base">!</span> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-8">
                        <input type="hidden" name="login" value="1">
                        <div class="space-y-3">
                            <label class="block text-lg font-black text-slate-500 tracking-[0.1em] uppercase ml-1">Command Identity</label>
                            <input type="text" name="username" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-5 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/10 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-400" placeholder="Enter ID">
                        </div>
                        <div class="space-y-3">
                            <label class="block text-lg font-black text-slate-500 tracking-[0.1em] uppercase ml-1">Access Protocol</label>
                            <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-5 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/10 outline-none transition-all font-bold text-slate-900 placeholder:text-slate-400" placeholder="••••••••">
                        </div>
                        <button type="submit" class="w-full bg-slate-900 text-white py-6 rounded-2xl font-black text-base tracking-[0.2em] hover:bg-primary transition-all shadow-2xl active:scale-[0.98] uppercase">Authorize & Initialize</button>
                    </form>
                </div>
                <p class="text-center text-slate-400 text-xl font-bold mt-12 tracking-widest">DIGISOFT SECURE CLOUD GATEWAY v2.1</p>
            </div>
        </div>
    <?php else: ?>
        <div x-data="{ 
            leads: <?php echo htmlspecialchars(json_encode($leads)); ?>,
            search: '',
            loading: false,
            async updateStatus(lead, newStatus) {
                this.loading = true;
                const leadId = lead.timestamp + lead.email;
                const formData = new FormData();
                formData.append('action', 'update_status');
                formData.append('id', leadId);
                formData.append('status', newStatus);
                formData.append('csrf_token', '<?php echo $_SESSION['csrf_token'] ?? ''; ?>');
                
                try {
                    const res = await fetch('/admin/api.php', { method: 'POST', body: formData });
                    const text = await res.text();
                    let data;
                    try {
                        data = JSON.parse(text);
                    } catch(e) {
                        console.error('Server returned non-JSON:', text);
                        throw new Error('Protocol Error: Check Console');
                    }

                    if(data.status === 'success') {
                        lead.status = newStatus;
                    } else {
                        alert(data.message || 'Update failed');
                    }
                } catch(e) { 
                    console.error(e);
                    alert(e.message || 'Communication failure'); 
                } finally { 
                    this.loading = false; 
                }
            },
            async deleteLead(lead) {
                if(!confirm('ERASE DATA: Permanently remove this entry from the vault?')) return;
                this.loading = true;
                const leadId = (lead.timestamp || '') + (lead.email || '');
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', leadId);
                formData.append('csrf_token', '<?php echo $_SESSION['csrf_token'] ?? ''; ?>');
                
                try {
                    const res = await fetch('/admin/api.php', { method: 'POST', body: formData });
                    const text = await res.text();
                    let data;
                    try {
                        data = JSON.parse(text);
                    } catch(e) {
                        console.error('Server returned non-JSON:', text);
                        throw new Error('Vault Error: Check Console');
                    }

                    if(data.status === 'success') {
                        this.leads = this.leads.filter(l => (l.timestamp + l.email) !== leadId);
                    } else {
                        alert(data.message || 'Deletion failed');
                    }
                } catch(e) { 
                    console.error(e);
                    alert(e.message || 'Vault link failure'); 
                } finally { 
                    this.loading = false; 
                }
            },
            get filteredLeads() {
                if (!this.search.trim()) return this.leads;
                const s = this.search.toLowerCase().trim();
                return this.leads.filter(l => {
                    const fullName = (l.first_name + ' ' + l.last_name).toLowerCase();
                    return fullName.includes(s) || 
                           l.email.toLowerCase().includes(s) || 
                           l.company.toLowerCase().includes(s) ||
                           l.phone.includes(s) ||
                           l.service.toLowerCase().includes(s);
                });
            }
        }" x-cloak class="flex flex-col h-screen">
            
            <nav class="bg-white border-b border-slate-200 shrink-0 relative z-50 shadow-sm">
                <div class="max-w-[1800px] mx-auto px-8 h-24 flex justify-between items-center">
                    <div class="flex items-center gap-8">
                        <div class="flex items-center gap-4">
                            <div class="h-8 w-px bg-slate-200"></div>
                            <div>
                                <h2 class="text-lg font-black tracking-tight text-slate-900">Command <span class="text-primary">Center.</span></h2>
                                <p class="text-lg font-black text-slate-500 uppercase tracking-widest mt-0.5">Authorized: Administrator</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-8">
                        <div x-show="loading" class="flex items-center gap-3 px-4 py-2 bg-primary/5 rounded-full border border-primary/10">
                            <svg class="animate-spin h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span class="text-sm font-black text-primary tracking-widest uppercase">Syncing Vault...</span>
                        </div>

                        <!-- Change Password -->
                        <div x-data="{ open:false, cur:'', nw:'', cf:'', busy:false, msg:'', ok:false,
                            async change() {
                                this.msg='';
                                if (this.nw.length < 6) { this.ok=false; this.msg='New password must be at least 6 characters.'; return; }
                                if (this.nw !== this.cf) { this.ok=false; this.msg='New password and confirmation do not match.'; return; }
                                this.busy=true;
                                const fd = new FormData();
                                fd.append('action','change_password');
                                fd.append('current_password', this.cur);
                                fd.append('new_password', this.nw);
                                fd.append('csrf_token','<?php echo $_SESSION['csrf_token'] ?? ''; ?>');
                                try {
                                    const res = await fetch('/admin/api.php', { method:'POST', body: fd });
                                    const data = await res.json();
                                    if (data.status === 'success') { this.ok=true; this.msg='Password changed successfully.'; this.cur=''; this.nw=''; this.cf=''; }
                                    else { this.ok=false; this.msg=data.message || 'Could not change password.'; }
                                } catch(e) { this.ok=false; this.msg='Network error. Please try again.'; }
                                finally { this.busy=false; }
                            }
                        }">
                            <button @click="open=true" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl text-sm font-black tracking-widest uppercase hover:bg-primary hover:text-white transition-all shadow-sm">Change Password</button>

                            <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-6">
                                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="open=false"></div>
                                <div class="relative bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md p-8">
                                    <h3 class="text-xl font-black text-slate-900 mb-1">Change Admin Password</h3>
                                    <p class="text-sm text-slate-500 font-semibold mb-6">Enter your current password to set a new one.</p>
                                    <form @submit.prevent="change()" class="space-y-4">
                                        <input type="password" x-model="cur" placeholder="Current password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-5 py-3.5 focus:bg-white focus:border-primary outline-none transition-all font-bold text-slate-900">
                                        <input type="password" x-model="nw" placeholder="New password (min 6 characters)" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-5 py-3.5 focus:bg-white focus:border-primary outline-none transition-all font-bold text-slate-900">
                                        <input type="password" x-model="cf" placeholder="Confirm new password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-5 py-3.5 focus:bg-white focus:border-primary outline-none transition-all font-bold text-slate-900">
                                        <p x-show="msg" x-text="msg" :class="ok ? 'text-green-600' : 'text-red-600'" class="text-sm font-bold"></p>
                                        <div class="flex gap-3 pt-2">
                                            <button type="button" @click="open=false" class="flex-1 py-3.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-black tracking-widest uppercase hover:bg-slate-200 transition-all">Cancel</button>
                                            <button type="submit" :disabled="busy" class="flex-1 py-3.5 bg-slate-900 text-white rounded-xl text-xs font-black tracking-widest uppercase hover:bg-primary transition-all disabled:opacity-50">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <a href="?logout=1" class="px-6 py-3 bg-red-50 text-red-600 rounded-xl text-sm font-black tracking-widest uppercase hover:bg-red-600 hover:text-white transition-all shadow-sm">Terminate Session</a>
                    </div>
                </div>
            </nav>

            <div class="flex-1 overflow-y-auto custom-scrollbar">
                <main class="max-w-[1800px] mx-auto p-8 lg:p-12">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-sm relative group overflow-hidden">
                            <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:scale-110 transition-transform duration-700">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                            </div>
                            <p class="text-lg font-black text-slate-500 tracking-[0.2em] uppercase mb-4">Vault Entries</p>
                            <p class="text-5xl font-black text-slate-900 tracking-tighter" x-text="leads.length"></p>
                        </div>
                        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-sm relative group overflow-hidden">
                            <div class="absolute top-0 right-0 p-6 text-primary opacity-5 group-hover:scale-110 transition-transform duration-700">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
                            </div>
                            <p class="text-lg font-black text-primary tracking-[0.2em] uppercase mb-4">Pending Signal</p>
                            <p class="text-5xl font-black text-primary tracking-tighter" x-text="leads.filter(l => l.status === 'New').length"></p>
                        </div>
                        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-sm relative group overflow-hidden">
                            <div class="absolute top-0 right-0 p-6 text-secondary opacity-5 group-hover:scale-110 transition-transform duration-700">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
                            </div>
                            <p class="text-lg font-black text-secondary tracking-[0.2em] uppercase mb-4">Active Protocol</p>
                            <p class="text-5xl font-black text-secondary tracking-tighter" x-text="leads.filter(l => l.status === 'Contacted').length"></p>
                        </div>
                        <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-2xl shadow-slate-300 relative group overflow-hidden">
                            <div class="absolute top-0 right-0 p-6 text-success opacity-20 group-hover:scale-110 transition-transform duration-700">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            </div>
                            <p class="text-lg font-black text-slate-400 tracking-[0.2em] uppercase mb-4">Secured Closure</p>
                            <p class="text-5xl font-black text-white tracking-tighter" x-text="leads.filter(l => l.status === 'Closed').length"></p>
                        </div>
                    </div>

                    <div class="mb-10 flex flex-col md:flex-row gap-6">
                        <div class="relative flex-1">
                            <input type="text" x-model="search" placeholder="Filter by name, company, email or interest..." class="w-full bg-white border border-slate-200 rounded-[2rem] pl-16 pr-8 py-6 focus:border-primary focus:ring-[12px] focus:ring-primary/10 transition-all font-bold text-lg text-slate-900 placeholder:text-slate-400 shadow-sm outline-none">
                            <div class="absolute left-6 top-1/2 -translate-y-1/2 w-8 h-8 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <template x-for="lead in filteredLeads" :key="lead.fe_id">
                            <div class="bg-white rounded-[2.5rem] border border-slate-200 p-8 md:p-10 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all group relative overflow-hidden">
                                
                                <div class="flex flex-col lg:flex-row justify-between gap-12 relative z-10">
                                    
                                    <div class="lg:w-1/3 flex gap-8">
                                        <div class="shrink-0 w-16 h-16 rounded-2xl bg-slate-50 flex items-center justify-center text-xl font-black text-slate-500 group-hover:bg-primary group-hover:text-white transition-all duration-500" x-text="(lead.first_name ? lead.first_name[0] : '') + (lead.last_name ? lead.last_name[0] : '')"></div>
                                        <div>
                                            <h4 class="text-xl font-black text-slate-900 tracking-tight mb-2 group-hover:text-primary transition-colors" x-text="lead.first_name + ' ' + lead.last_name"></h4>
                                            <div class="flex flex-col gap-2">
                                                <a :href="'mailto:' + lead.email" class="text-lg font-bold text-slate-500 hover:text-primary transition-colors flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                    <span x-text="lead.email"></span>
                                                </a>
                                                <a :href="'tel:' + lead.phone" class="text-lg font-bold text-slate-500 hover:text-secondary transition-colors flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                                    <span x-text="lead.phone"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="lg:w-1/3 grid grid-cols-2 gap-8 py-4 lg:py-0 border-y lg:border-y-0 lg:border-x border-slate-100 px-0 lg:px-12">
                                        <div class="space-y-1">
                                            <p class="text-lg font-black text-slate-400 uppercase tracking-widest">Organization</p>
                                            <p class="text-lg font-black text-slate-900 tracking-tight" x-text="lead.company"></p>
                                            <span class="inline-block px-2 py-1 bg-slate-50 text-sm font-black text-slate-500 rounded border border-slate-200 uppercase mt-2">Tally User: <span x-text="lead.is_tally_user"></span></span>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="text-lg font-black text-slate-400 uppercase tracking-widest">Interest Area</p>
                                            <p class="text-lg font-black text-primary tracking-tight" x-text="lead.service"></p>
                                            <span class="inline-block px-2 py-1 bg-primary/10 text-xs font-black text-primary/70 rounded border border-primary/20 uppercase mt-2">Signal Received</span>
                                        </div>
                                    </div>

                                    <div class="lg:w-1/4 flex flex-col justify-between items-end gap-6">
                                        <div class="flex items-center gap-6 w-full lg:w-auto">
                                            <div class="text-right hidden sm:block">
                                                <p class="text-lg font-black text-slate-900 uppercase tracking-tighter" x-text="new Date(lead.timestamp).toLocaleDateString('en-IN', {day:'numeric', month:'short', year:'numeric'})"></p>
                                                <p class="text-lg font-bold text-slate-500 uppercase" x-text="new Date(lead.timestamp).toLocaleTimeString('en-IN', {hour:'2-digit', minute:'2-digit'})"></p>
                                            </div>
                                            
                                            <select 
                                                @change="updateStatus(lead, $event.target.value)"
                                                :class="{
                                                    'text-primary border-primary/30 bg-primary/10': lead.status === 'New',
                                                    'text-secondary border-secondary/30 bg-secondary/10': lead.status === 'Contacted',
                                                    'text-success border-success/30 bg-success/10': lead.status === 'Closed'
                                                }"
                                                class="flex-1 lg:flex-none w-44 text-center py-4 rounded-2xl text-sm font-black tracking-widest uppercase border transition-all cursor-pointer appearance-none outline-none shadow-sm"
                                            >
                                                <option value="New" :selected="lead.status === 'New'">Pending Entry</option>
                                                <option value="Contacted" :selected="lead.status === 'Contacted'">Protocol Active</option>
                                                <option value="Closed" :selected="lead.status === 'Closed'">Entry Secured</option>
                                            </select>
                                        </div>

                                        <button @click="deleteLead(lead)" class="p-4 bg-slate-50 text-slate-400 rounded-2xl hover:bg-red-500 hover:text-white transition-all shadow-sm flex items-center gap-3 group/del">
                                            <span class="text-xs font-black uppercase tracking-widest opacity-0 group-hover/del:opacity-100 transition-opacity">Purge Record</span>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </div>

                                <div x-show="lead.message" class="mt-8 pt-8 border-t border-slate-100">
                                    <p class="text-lg font-black text-slate-400 uppercase tracking-widest mb-4">Transmission Message</p>
                                    <div class="p-6 bg-slate-50 rounded-2xl text-slate-700 text-lg font-medium leading-relaxed border-l-4 border-slate-300" x-text="lead.message"></div>
                                </div>

                            </div>
                        </template>

                        <template x-if="filteredLeads.length === 0">
                            <div class="py-40 text-center bg-white rounded-[3rem] border border-slate-200 shadow-sm">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 border border-slate-100">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Vault Query: <span class="text-primary">Zero Results.</span></h3>
                                <p class="text-slate-500 text-xl font-bold mt-2">No entries matching your filter criteria were detected.</p>
                            </div>
                        </template>
                    </div>
                </main>
            </div>
        </div>
    <?php endif; ?>

</body>
</html>