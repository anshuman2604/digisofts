<?php
// KCP Viewer v15.0 - Enhanced UI/UX
ini_set('display_errors', 0); error_reporting(E_ALL);

// --- 1. SETUP ---
$co_id = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['co'] ?? ''));
$id = strtolower(trim($_GET['id'] ?? ''));

if (empty($co_id)) die("<h1 style='text-align:center'>⚠️ Company ID Missing</h1>");
$base_dir = __DIR__ . "/data/$co_id";
if (!is_dir($base_dir)) die("<h1 style='text-align:center'>⚠️ Company Not Found</h1>");

$contacts = json_decode(file_get_contents($base_dir . '/contacts.json'), true) ?: [];
$company = json_decode(file_get_contents($base_dir . '/company.json'), true) ?: [];

$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$path_raw = dirname($_SERVER['PHP_SELF']);
$path_clean = str_replace('\\', '/', $path_raw);
$base_url = "$protocol://" . $_SERVER['HTTP_HOST'] . $path_clean;
$base_url = rtrim($base_url, '/');

function getImg($file, $dir, $web, $cid, $fb) {
    if (empty($file)) return "https://ui-avatars.com/api/?background=random&color=fff&size=400&name=" . urlencode($fb);
    if (file_exists("$dir/" . explode('?', $file)[0])) return "$web/data/$cid/$file";
    return "https://ui-avatars.com/api/?background=random&color=fff&size=400&name=" . urlencode($fb);
}
$logo_url = getImg($company['logo']??'', $base_dir, $base_url, $co_id, $company['name']??'CO');

// --- 2. ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save Lead
    if ($_POST['action'] == 'save_lead') {
        $leads_file = $base_dir . '/leads.json';
        $leads = file_exists($leads_file) ? json_decode(file_get_contents($leads_file), true) : [];
        $leads[] = ['date'=>date('Y-m-d H:i'), 'name'=>htmlspecialchars($_POST['name']), 'email'=>htmlspecialchars($_POST['email']), 'phone'=>htmlspecialchars($_POST['phone']), 'message'=>htmlspecialchars($_POST['message']), 'source'=>htmlspecialchars($_POST['source_slug'])];
        file_put_contents($leads_file, json_encode($leads));
        $to_email = ''; foreach($contacts as $ct) { if($ct['id'] == $_POST['source_slug']) { $to_email = $ct['email']; break; } }
        if ($to_email) {
            $msg = "New Lead:\nName: {$_POST['name']}\nPhone: {$_POST['phone']}\nMsg: {$_POST['message']}";
            @mail($to_email, "New Lead: " . $_POST['name'], $msg, "From: no-reply@" . $_SERVER['HTTP_HOST']);
        }
        echo json_encode(['status' => 'success']); exit;
    }
}

$key = ($id && $id !== 'all') ? array_search($id, array_map('strtolower', array_column($contacts, 'id'))) : false;

// --- 3. GRID VIEW ---
if ($id === 'all' || $key === false) {
    renderHeader($company['name'] ?? 'Team', "Directory", $logo_url, $base_url, $company['theme_color']??'#007aff');
    
    // Group contacts by department
    $departments = [];
    $dept_colors = [
        'leadership' => '#6366f1',
        'technology' => '#3b82f6', 
        'it' => '#3b82f6',
        'marketing' => '#ec4899',
        'finance' => '#10b981',
        'taxation' => '#10b981',
        'compliance' => '#10b981',
        'tally' => '#f59e0b',
        'consultant' => '#f59e0b',
        'support' => '#8b5cf6',
        'hr' => '#f97316',
        'sales' => '#14b8a6',
        'client' => '#06b6d4'
    ];
    
    foreach($contacts as $c) {
        $designation = strtolower($c['designation'] ?? 'Other');
        $dept = 'Other';
        
        // Categorize by keywords in designation
        if (preg_match('/ceo|founder|coo|cfo|chief|head/i', $designation)) $dept = 'Leadership';
        elseif (preg_match('/technology|it|technical/i', $designation)) $dept = 'Technology & IT';
        elseif (preg_match('/marketing|growth/i', $designation)) $dept = 'Marketing';
        elseif (preg_match('/tally|consultant/i', $designation)) $dept = 'Tally Consulting';
        elseif (preg_match('/finance|financial|taxation|compliance/i', $designation)) $dept = 'Finance & Compliance';
        elseif (preg_match('/support|client success/i', $designation)) $dept = 'Support';
        elseif (preg_match('/hr/i', $designation)) $dept = 'Human Resources';
        
        if (!isset($departments[$dept])) $departments[$dept] = [];
        $departments[$dept][] = $c;
    }
    
    // Sort departments - Leadership first
    $order = ['Leadership', 'Technology & IT', 'Marketing', 'Sales', 'Finance & Compliance', 'Tally Consulting', 'Support', 'Human Resources', 'Other'];
    $sorted_depts = [];
    foreach($order as $o) {
        if(isset($departments[$o])) $sorted_depts[$o] = $departments[$o];
    }
    foreach($departments as $k => $v) {
        if(!isset($sorted_depts[$k])) $sorted_depts[$k] = $v;
    }
    
    echo "<div class='directory-container'>";
    echo "<div class='grid-header'>";
    if ($logo_url && strpos($logo_url, 'ui-avatars') === false) echo "<img src='$logo_url' class='grid-logo'>";
    echo "<h1>".($company['name']??'Company')."</h1>";
    echo "<p class='subtitle'>Team Directory</p>";
    echo "</div>";
    
    // Search bar
    echo "<div class='search-container'>";
    echo "<i class='fas fa-search search-icon'></i>";
    echo "<input type='text' id='searchInput' class='search-input' placeholder='Search by name or role...'>";
    echo "</div>";
    
    // Department filters
    echo "<div class='filter-pills'>";
    echo "<button class='filter-pill active' data-dept='all'>All</button>";
    foreach($sorted_depts as $dept => $members) {
        $slug = strtolower(str_replace([' ', '&'], ['_', ''], $dept));
        echo "<button class='filter-pill' data-dept='$slug'>$dept <span class='count'>".count($members)."</span></button>";
    }
    echo "</div>";
    
    // Department sections
    foreach($sorted_depts as $dept => $members) {
        $slug = strtolower(str_replace([' ', '&'], ['_', ''], $dept));
        echo "<div class='department-section' data-dept='$slug'>";
        echo "<h2 class='dept-title'><i class='fas fa-users'></i> $dept</h2>";
        echo "<div class='grid-container'>";
        
        foreach($members as $c) {
            $thumb = getImg($c['photo']??'', $base_dir, $base_url, $co_id, $c['name']);
            $ind_url = "$base_url/kp.php?co=$co_id&id={$c['id']}";
            $share_msg = "Digital card for {$c['name']}: $ind_url";
            
            echo "<div class='card-mini' data-name='".strtolower($c['name'])."' data-role='".strtolower($c['designation'])."'>";
            echo "<a href='?co=$co_id&id={$c['id']}' class='card-link'>";
            echo "<div class='card-img-wrapper'><img src='$thumb' loading='lazy'></div>";
            echo "<div class='card-info'>";
            echo "<strong class='card-name'>{$c['name']}</strong>";
            echo "<span class='card-role'>{$c['designation']}</span>";
            if(!empty($c['email'])) echo "<span class='card-email'><i class='fas fa-envelope'></i> {$c['email']}</span>";
            if(!empty($c['mobile'])) echo "<span class='card-phone'><i class='fas fa-phone'></i> {$c['mobile']}</span>";
            echo "</div></a>";
            
            echo "<div class='card-actions'>";
            echo "<a href='?co=$co_id&id={$c['id']}' class='btn-action btn-view' title='View Profile'><i class='fas fa-eye'></i></a>";
            echo "<a href='tel:{$c['mobile']}' class='btn-action btn-call' title='Call'><i class='fas fa-phone'></i></a>";
            echo "<a href='https://wa.me/".preg_replace('/[^0-9]/', '', $c['mobile'])."' class='btn-action btn-whatsapp' title='WhatsApp' target='_blank'><i class='fab fa-whatsapp'></i></a>";
            echo "<a href='https://wa.me/?text=".urlencode($share_msg)."' class='btn-action btn-share' title='Share' target='_blank'><i class='fas fa-share-alt'></i></a>";
            echo "</div>";
            echo "</div>";
        }
        echo "</div></div>";
    }
    
    // Back to top button
    echo "<button id='backToTop' class='back-to-top' title='Back to top'><i class='fas fa-arrow-up'></i></button>";
    
    echo "</div>";
    
    // Search and filter JavaScript
    echo "<script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.card-mini');
    const deptSections = document.querySelectorAll('.department-section');
    
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        let hasVisibleCards = {};
        
        cards.forEach(card => {
            const name = card.dataset.name;
            const role = card.dataset.role;
            const matches = name.includes(query) || role.includes(query);
            card.style.display = matches ? 'flex' : 'none';
            
            const dept = card.closest('.department-section').dataset.dept;
            if(matches) hasVisibleCards[dept] = true;
        });
        
        deptSections.forEach(section => {
            const dept = section.dataset.dept;
            section.style.display = hasVisibleCards[dept] ? 'block' : 'none';
        });
    });
    
    // Filter pills
    const filterPills = document.querySelectorAll('.filter-pill');
    filterPills.forEach(pill => {
        pill.addEventListener('click', function() {
            filterPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            
            const dept = this.dataset.dept;
            searchInput.value = '';
            
            if(dept === 'all') {
                deptSections.forEach(s => s.style.display = 'block');
                cards.forEach(c => c.style.display = 'flex');
            } else {
                deptSections.forEach(s => {
                    s.style.display = s.dataset.dept === dept ? 'block' : 'none';
                });
                cards.forEach(c => c.style.display = 'flex');
            }
        });
    });
    
    // Back to top button
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        if(window.pageYOffset > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
    backToTop.addEventListener('click', () => {
        window.scrollTo({top: 0, behavior: 'smooth'});
    });
    </script>";
    
    echo "</body></html>"; 
    exit;
}

// --- 4. PROFILE VIEW ---
$c = $contacts[$key];
$profile_pic = getImg($c['photo']??'', $base_dir, $base_url, $co_id, $c['name']);
$page_url = "$base_url/kp.php?co=$co_id&id=".$c['id'];

if (isset($_GET['vcf'])) {
    header('Content-Type: text/vcard'); header('Content-Disposition: attachment; filename="'.$c['id'].'.vcf"');
    echo "BEGIN:VCARD\r\nVERSION:3.0\r\nFN:{$c['name']}\r\nORG:".($company['name']??'')."\r\nTITLE:{$c['designation']}\r\nTEL;TYPE=CELL:{$c['mobile']}\r\nEMAIL;TYPE=WORK:{$c['email']}\r\nURL:".($company['website']??'')."\r\n";
    if(!empty($company['address'])) echo "ADR;TYPE=WORK:;;".str_replace(["\r","\n"],", ",$company['address']).";;;;\r\n";
    if(!empty($company['linkedin'])) echo "X-SOCIALPROFILE;TYPE=linkedin:{$company['linkedin']}\r\n";
    $local_path = $base_dir . '/' . explode('?', $c['photo'])[0];
    if(!empty($c['photo']) && file_exists($local_path)) { $b64 = base64_encode(file_get_contents($local_path)); echo "PHOTO;ENCODING=b;TYPE=WEBP:".wordwrap($b64, 72, "\r\n ", true)."\r\n"; }
    echo "END:VCARD"; exit;
}

renderHeader($c['name'], $c['designation'], $profile_pic, $page_url, $company['theme_color']??'#007aff');
?>
<div class="glass-card">
    <div class="card-content">
        <div class="profile-img-container"><img src="<?php echo $profile_pic; ?>" class="profile-img"></div>
        <h1><?php echo $c['name']; ?></h1>
        <h2><?php echo $c['designation']; ?></h2>
        <?php if($logo_url && strpos($logo_url, 'ui-avatars') === false) echo "<div class='p-logo-mid'><img src='$logo_url'></div>"; ?>
        <div class="socials">
            <?php 
            if(!empty($company['linkedin'])) echo "<a href='{$company['linkedin']}' target='_blank'><i class='fab fa-linkedin'></i></a>";
            if(!empty($company['instagram'])) echo "<a href='{$company['instagram']}' target='_blank'><i class='fab fa-instagram'></i></a>";
            if(!empty($company['facebook'])) echo "<a href='{$company['facebook']}' target='_blank'><i class='fab fa-facebook'></i></a>";
            if(!empty($company['threads'])) echo "<a href='{$company['threads']}' target='_blank'><i class='fa-brands fa-threads'></i></a>";
            ?>
        </div>
        
        <div class="actions">
            <a href="tel:<?php echo $c['mobile']; ?>" class="btn-primary"><i class="fas fa-phone"></i> Call</a>
            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $c['mobile']); ?>" class="btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>

        <div class="emoji-links">
            <?php if(!empty($c['email'])) echo "<a href='mailto:{$c['email']}' class='emoji-btn' title='{$c['email']}'>✉️<span>Email</span></a>"; ?>
            <?php if(!empty($company['website'])) echo "<a href='{$company['website']}' target='_blank' class='emoji-btn' title='{$company['website']}'>🌐<span>Website</span></a>"; ?>
            <?php if(!empty($company['map_url'])) echo "<a href='{$company['map_url']}' target='_blank' class='emoji-btn' title='".($company['address']??'Location')."'>📍<span>Location</span></a>"; ?>
        </div>

        <div style="margin-top:16px;text-align:center;border-top:1px solid rgba(0,0,0,0.08);padding-top:14px;">
            <div id="publicQr" style="background:white;padding:8px;border-radius:10px;display:inline-block;"></div>
            <div style="font-size:0.65rem;color:#999;margin-top:4px;letter-spacing:1.5px;font-weight:700">SCAN ME</div>
        </div>

        <div class="bottom-actions">
            <a href="?co=<?php echo $co_id; ?>&id=<?php echo $c['id']; ?>&vcf=true" class="btn-save-contact">
                <i class="fas fa-download"></i> Save Contact
            </a>
            <button onclick="openLeadModal()" class="btn-exchange">
                <i class="fas fa-exchange-alt"></i> Exchange Contact
            </button>
            <button onclick="shareProfile()" class="btn-share-profile">
                <i class="fas fa-share-alt"></i> Share Profile
            </button>
        </div>
    </div>
</div>

<div id="leadModal" class="lead-modal">
    <div class="lead-content">
        <span class="close-lead" onclick="document.getElementById('leadModal').style.display='none'">×</span>
        <h3>Share Your Information</h3>
        <p class="modal-subtitle">Let's stay connected!</p>
        <form id="leadForm">
            <input type="hidden" name="action" value="save_lead">
            <input type="hidden" name="source_slug" value="<?php echo $c['id']; ?>">
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <i class="fas fa-phone"></i>
                <input type="text" name="phone" placeholder="Your Phone">
            </div>
            <div class="form-group">
                <i class="fas fa-comment"></i>
                <textarea name="message" placeholder="Your Message (Optional)"></textarea>
            </div>
            <button type="submit"><i class="fas fa-paper-plane"></i> Send</button>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById("publicQr"), { text: "<?php echo $page_url; ?>", width: 100, height: 100 });

function openLeadModal(){document.getElementById('leadModal').style.display='flex';}

function shareProfile() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo $c['name']; ?>',
            text: 'Check out <?php echo $c['name']; ?>\'s digital business card',
            url: '<?php echo $page_url; ?>'
        }).catch(err => console.log('Share cancelled'));
    } else {
        const url = '<?php echo $page_url; ?>';
        navigator.clipboard.writeText(url).then(() => {
            alert('Profile link copied to clipboard!');
        });
    }
}

document.getElementById('leadForm').onsubmit=function(e){
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    btn.disabled = true;
    
    fetch('kp.php?co=<?php echo $co_id; ?>',{
        method:'POST',
        body:new FormData(this)
    }).then(r=>r.json()).then(d=>{
        btn.innerHTML = '<i class="fas fa-check"></i> Sent!';
        setTimeout(() => {
            document.getElementById('leadModal').style.display='none';
            btn.innerHTML = originalText;
            btn.disabled = false;
            this.reset();
        }, 1500);
    }).catch(err => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        alert('Error sending. Please try again.');
    });
};
</script>

<?php
function renderHeader($t,$d,$img,$url,$color) {
    echo "<!DOCTYPE html><html><head><title>$t</title><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'>";
    echo "<meta property='og:title' content='$t'><meta property='og:image' content='$img'><meta property='og:description' content='$d'>";
    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">';
    echo "<style>
    :root{
        --primary:$color;
        --primary-hover:".adjustBrightness($color, -20).";
        --bg-gradient-1:#f5f7fa;
        --bg-gradient-2:#c3cfe2;
        --card-bg:rgba(255,255,255,0.85);
        --text-primary:#333;
        --text-secondary:#666;
        --border-color:rgba(0,0,0,0.1);
        --shadow-sm:0 2px 8px rgba(0,0,0,0.05);
        --shadow-md:0 4px 16px rgba(0,0,0,0.08);
        --shadow-lg:0 8px 32px rgba(31,38,135,0.1);
    }
    
    * { margin:0; padding:0; box-sizing:border-box; }
    
    body{
        margin:0;
        font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Oxygen,Ubuntu,Cantarell,sans-serif;
        background:linear-gradient(135deg,var(--bg-gradient-1),var(--bg-gradient-2));
        min-height:100vh;
        color:var(--text-primary);
        line-height:1.6;
    }
    
    a{text-decoration:none;color:inherit}
    
    /* === DIRECTORY STYLES === */
    .directory-container{
        max-width:1200px;
        margin:0 auto;
        padding:20px;
    }
    
    .grid-header{
        text-align:center;
        margin:40px 0 30px;
        animation:fadeInDown 0.6s ease;
    }
    
    @keyframes fadeInDown {
        from { opacity:0; transform:translateY(-20px); }
        to { opacity:1; transform:translateY(0); }
    }
    
    .grid-logo{
        max-height:80px;
        margin-bottom:15px;
        filter:drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }
    
    .grid-header h1{
        font-size:2.5rem;
        margin:10px 0;
        font-weight:700;
        background:linear-gradient(135deg, var(--primary), var(--primary-hover));
        -webkit-background-clip:text;
        -webkit-text-fill-color:transparent;
        background-clip:text;
    }
    
    .subtitle{
        color:var(--text-secondary);
        font-size:1.1rem;
    }
    
    /* Search Bar */
    .search-container{
        max-width:600px;
        margin:30px auto;
        position:relative;
        animation:fadeIn 0.8s ease;
    }
    
    @keyframes fadeIn {
        from { opacity:0; }
        to { opacity:1; }
    }
    
    .search-icon{
        position:absolute;
        left:20px;
        top:50%;
        transform:translateY(-50%);
        color:var(--text-secondary);
        font-size:1.1rem;
    }
    
    .search-input{
        width:100%;
        padding:16px 20px 16px 50px;
        border:2px solid transparent;
        border-radius:50px;
        background:white;
        font-size:1rem;
        transition:all 0.3s;
        box-shadow:var(--shadow-md);
    }
    
    .search-input:focus{
        outline:none;
        border-color:var(--primary);
        box-shadow:0 4px 20px rgba(0,0,0,0.12);
    }
    
    /* Filter Pills */
    .filter-pills{
        display:flex;
        flex-wrap:wrap;
        gap:10px;
        justify-content:center;
        margin:20px 0 40px;
        padding:0 10px;
    }
    
    .filter-pill{
        padding:10px 20px;
        border:2px solid #e5e7eb;
        border-radius:25px;
        background:white;
        cursor:pointer;
        font-weight:500;
        transition:all 0.3s;
        font-size:0.9rem;
        display:flex;
        align-items:center;
        gap:8px;
    }
    
    .filter-pill:hover{
        border-color:var(--primary);
        transform:translateY(-2px);
        box-shadow:var(--shadow-sm);
    }
    
    .filter-pill.active{
        background:var(--primary);
        color:white;
        border-color:var(--primary);
    }
    
    .filter-pill .count{
        background:rgba(0,0,0,0.1);
        padding:2px 8px;
        border-radius:12px;
        font-size:0.8rem;
        font-weight:600;
    }
    
    .filter-pill.active .count{
        background:rgba(255,255,255,0.2);
    }
    
    /* Department Sections */
    .department-section{
        margin-bottom:50px;
    }
    
    .dept-title{
        font-size:1.5rem;
        margin-bottom:20px;
        padding-left:10px;
        border-left:4px solid var(--primary);
        color:var(--text-primary);
        display:flex;
        align-items:center;
        gap:10px;
    }
    
    .dept-title i{
        color:var(--primary);
    }
    
    /* Grid Container */
    .grid-container{
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
        gap:20px;
        animation:fadeInUp 0.8s ease;
    }
    
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(20px); }
        to { opacity:1; transform:translateY(0); }
    }
    
    /* Card Styles */
    .card-mini{
        background:var(--card-bg);
        backdrop-filter:blur(10px);
        padding:20px;
        border-radius:16px;
        box-shadow:var(--shadow-sm);
        transition:all 0.3s;
        display:flex;
        flex-direction:column;
        border:1px solid rgba(255,255,255,0.5);
    }
    
    .card-mini:hover{
        transform:translateY(-5px);
        box-shadow:var(--shadow-md);
    }
    
    .card-link{
        flex:1;
        display:flex;
        flex-direction:column;
        align-items:center;
        text-align:center;
        margin-bottom:15px;
    }
    
    .card-img-wrapper{
        width:100px;
        height:100px;
        margin-bottom:15px;
        position:relative;
    }
    
    .card-img-wrapper img{
        width:100%;
        height:100%;
        border-radius:50%;
        object-fit:cover;
        border:3px solid white;
        box-shadow:var(--shadow-sm);
    }
    
    .card-info{
        display:flex;
        flex-direction:column;
        gap:5px;
        width:100%;
    }
    
    .card-name{
        font-size:1.1rem;
        font-weight:600;
        color:var(--text-primary);
    }
    
    .card-role{
        font-size:0.9rem;
        color:var(--primary);
        font-weight:500;
        margin-bottom:10px;
    }
    
    .card-email,.card-phone{
        font-size:0.8rem;
        color:var(--text-secondary);
        display:flex;
        align-items:center;
        gap:6px;
        justify-content:center;
    }
    
    .card-email i,.card-phone i{
        font-size:0.7rem;
    }
    
    /* Card Actions */
    .card-actions{
        display:flex;
        gap:8px;
        justify-content:space-between;
        padding-top:15px;
        border-top:1px solid var(--border-color);
    }
    
    .btn-action{
        flex:1;
        padding:10px;
        border-radius:10px;
        text-align:center;
        font-size:1rem;
        transition:all 0.3s;
        color:white;
        display:flex;
        align-items:center;
        justify-content:center;
    }
    
    .btn-view{ background:#6366f1; }
    .btn-call{ background:#10b981; }
    .btn-whatsapp{ background:#25D366; }
    .btn-share{ background:#f59e0b; }
    
    .btn-action:hover{
        transform:scale(1.05);
        box-shadow:var(--shadow-sm);
    }
    
    /* Back to Top Button */
    .back-to-top{
        position:fixed;
        bottom:30px;
        right:30px;
        width:50px;
        height:50px;
        border-radius:50%;
        background:var(--primary);
        color:white;
        border:none;
        cursor:pointer;
        box-shadow:var(--shadow-md);
        opacity:0;
        visibility:hidden;
        transition:all 0.3s;
        z-index:1000;
    }
    
    .back-to-top.show{
        opacity:1;
        visibility:visible;
    }
    
    .back-to-top:hover{
        transform:translateY(-5px);
        box-shadow:var(--shadow-lg);
    }
    
    /* === PROFILE STYLES === */
    .glass-card{
        background:rgba(255,255,255,0.75);
        backdrop-filter:blur(20px);
        -webkit-backdrop-filter:blur(20px);
        border-radius:20px;
        border:1px solid rgba(255,255,255,0.5);
        padding:22px 20px 18px;
        width:92%;
        max-width:360px;
        box-shadow:var(--shadow-lg);
        text-align:center;
        margin:14px auto;
    }
    
    .profile-img{
        width:110px;
        height:110px;
        border-radius:50%;
        object-fit:cover;
        box-shadow:0 4px 15px rgba(0,0,0,0.1);
        margin-bottom:10px;
        background:#fff;
        border:3px solid #fff;
    }
    
    h1{margin:3px 0;font-size:1.5rem;font-weight:700}
    h2{margin:0 0 8px;font-size:0.95rem;color:var(--primary);font-weight:600}
    .p-logo-mid{margin:8px 0}
    .p-logo-mid img{max-height:44px;width:auto}
    
    .actions{
        display:flex;
        gap:10px;
        justify-content:center;
        margin:14px 0;
    }
    
    .actions a{
        flex:1;
        padding:11px;
        border-radius:12px;
        color:#fff;
        font-weight:600;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        transition:all 0.3s;
    }
    
    .actions a:hover{
        transform:translateY(-2px);
        box-shadow:var(--shadow-sm);
    }
    
    .btn-primary{background:var(--primary)}
    .btn-whatsapp{background:#25D366}
    
    .socials{
        margin:6px 0 12px;
        display:flex;
        justify-content:center;
        gap:18px;
    }
    
    .socials a{
        font-size:1.45rem;
        color:#666;
        transition:all 0.3s;
    }
    
    .socials a:hover{
        color:var(--primary);
        transform:scale(1.2);
    }

    /* Emoji Links Row */
    .emoji-links{
        display:flex;
        justify-content:center;
        gap:10px;
        margin:12px 0;
    }

    .emoji-btn{
        display:flex;
        flex-direction:column;
        align-items:center;
        gap:3px;
        background:rgba(255,255,255,0.85);
        border:1px solid rgba(0,0,0,0.08);
        border-radius:12px;
        padding:9px 14px;
        text-decoration:none;
        color:#333;
        font-size:1.5rem;
        transition:all 0.2s;
        min-width:62px;
        box-shadow:0 1px 4px rgba(0,0,0,0.06);
    }

    .emoji-btn span{
        font-size:0.65rem;
        color:#777;
        text-transform:uppercase;
        letter-spacing:0.4px;
        font-weight:600;
    }

    .emoji-btn:hover{
        background:#fff;
        box-shadow:0 3px 12px rgba(0,0,0,0.12);
        transform:translateY(-2px);
    }
    
    .bottom-actions{
        margin-top:16px;
        display:flex;
        flex-direction:column;
        gap:9px;
    }
    
    .btn-save-contact,
    .btn-exchange,
    .btn-share-profile{
        display:flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        width:100%;
        padding:13px 0;
        border-radius:14px;
        font-weight:600;
        transition:all 0.3s;
        cursor:pointer;
        border:none;
        font-size:0.97rem;
    }
    
    .btn-save-contact{
        background:#222;
        color:#fff;
        box-shadow:var(--shadow-sm);
    }
    
    .btn-exchange{
        background:#fff;
        color:#222;
        border:2px solid #222;
    }
    
    .btn-share-profile{
        background:var(--primary);
        color:white;
    }
    
    .btn-save-contact:hover,
    .btn-exchange:hover,
    .btn-share-profile:hover{
        transform:translateY(-2px);
        box-shadow:var(--shadow-md);
    }
    
    .wallet-row{
        display:flex;
        gap:10px;
        margin:20px 0;
        justify-content:center;
    }
    
    .btn-wallet{
        padding:10px 20px;
        border-radius:8px;
        font-size:0.9rem;
        font-weight:600;
        display:flex;
        gap:5px;
        align-items:center;
        transition:all 0.3s;
    }
    
    .btn-wallet:hover{
        transform:translateY(-2px);
    }
    
    .btn-wallet.apple{background:#000;color:#fff}
    .btn-wallet.google{background:#fff;color:#444;border:1px solid #ddd}
    
    /* Modal Styles */
    .lead-modal{
        display:none;
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.6);
        backdrop-filter:blur(5px);
        z-index:2000;
        align-items:center;
        justify-content:center;
    }
    
    .lead-content{
        background:#fff;
        padding:35px 30px;
        border-radius:20px;
        width:90%;
        max-width:400px;
        position:relative;
        box-shadow:var(--shadow-lg);
        animation:modalSlideIn 0.3s ease;
    }
    
    @keyframes modalSlideIn {
        from { opacity:0; transform:translateY(-30px); }
        to { opacity:1; transform:translateY(0); }
    }
    
    .close-lead{
        position:absolute;
        top:15px;
        right:20px;
        font-size:28px;
        cursor:pointer;
        color:#999;
        transition:color 0.3s;
    }
    
    .close-lead:hover{
        color:#333;
    }
    
    .lead-content h3{
        margin-bottom:5px;
        font-size:1.6rem;
    }
    
    .modal-subtitle{
        color:var(--text-secondary);
        margin-bottom:25px;
        font-size:0.95rem;
    }
    
    .form-group{
        position:relative;
        margin-bottom:15px;
    }
    
    .form-group i{
        position:absolute;
        left:15px;
        top:50%;
        transform:translateY(-50%);
        color:var(--text-secondary);
    }
    
    .form-group textarea{
        padding-top:15px;
    }
    
    .form-group textarea + i{
        top:20px;
        transform:none;
    }
    
    .lead-content input,
    .lead-content textarea{
        width:100%;
        padding:14px 15px 14px 45px;
        border:2px solid #e5e7eb;
        border-radius:10px;
        font-size:1rem;
        transition:all 0.3s;
        font-family:inherit;
    }
    
    .lead-content input:focus,
    .lead-content textarea:focus{
        outline:none;
        border-color:var(--primary);
    }
    
    .lead-content textarea{
        min-height:100px;
        resize:vertical;
    }
    
    .lead-content button{
        width:100%;
        padding:14px;
        background:var(--primary);
        color:#fff;
        border:none;
        border-radius:10px;
        font-size:1rem;
        font-weight:600;
        cursor:pointer;
        transition:all 0.3s;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:8px;
    }
    
    .lead-content button:hover{
        background:var(--primary-hover);
        transform:translateY(-2px);
        box-shadow:var(--shadow-sm);
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .grid-header h1{font-size:2rem}
        .grid-container{grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:15px}
        .filter-pills{justify-content:flex-start;overflow-x:auto;flex-wrap:nowrap;padding-bottom:10px}
        .filter-pill{white-space:nowrap}
        .dept-title{font-size:1.3rem}
        .back-to-top{bottom:20px;right:20px;width:45px;height:45px}
    }
    
    @media (max-width: 480px) {
        .grid-container{grid-template-columns:1fr;gap:12px}
        .card-actions{flex-wrap:wrap}
        .btn-action{flex:1 1 calc(50% - 4px)}
        .actions{flex-direction:column}
        .actions a{width:100%}
    }
    </style></head><body>";
}

function adjustBrightness($hex, $percent) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    $r = max(0, min(255, $r + $percent));
    $g = max(0, min(255, $g + $percent));
    $b = max(0, min(255, $b + $percent));
    
    return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT) 
            . str_pad(dechex($g), 2, '0', STR_PAD_LEFT) 
            . str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
}
?>
