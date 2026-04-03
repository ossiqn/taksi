<?php
session_start();

if(isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

$login_err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_pass'])) {
    if($_POST['admin_pass'] === 'ossiqn123') {
        $_SESSION['admin_logged'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $login_err = 'Hatalı şifre girdiniz!';
    }
}

if(empty($_SESSION['admin_logged'])) {
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Girişi</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; background: #020617; color: #fff; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
.login-box { background: #0f172a; padding: 40px 30px; border-radius: 16px; border: 1px solid rgba(212,175,55,0.15); width: 100%; max-width: 380px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.6); }
.login-box i.crown { font-size: 46px; color: #d4af37; margin-bottom: 20px; filter: drop-shadow(0 0 10px rgba(212,175,55,0.3)); }
.login-box h2 { margin: 0 0 25px; font-weight: 800; font-size: 22px; letter-spacing: 1px; }
.form-control { width: 100%; padding: 14px 16px; margin-bottom: 20px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; color: #fff; outline: none; font-size: 15px; box-sizing: border-box; transition: all 0.3s; text-align: center; letter-spacing: 2px; }
.form-control:focus { border-color: #d4af37; background: rgba(212,175,55,0.05); }
.btn { width: 100%; padding: 14px; background: #d4af37; color: #000; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 15px; transition: all 0.3s; text-transform: uppercase; letter-spacing: 1px; }
.btn:hover { background: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(212,175,55,0.2); }
.err { color: #ef4444; font-size: 13px; margin-bottom: 15px; font-weight: 600; background: rgba(239,68,68,0.1); padding: 10px; border-radius: 8px; border: 1px solid rgba(239,68,68,0.2); }
</style>
</head>
<body>
<div class="login-box">
    <i class="fas fa-crown crown"></i>
    <h2>Yönetim Paneli</h2>
    <?php if($login_err): ?><div class="err"><i class="fas fa-exclamation-circle"></i> <?= $login_err ?></div><?php endif; ?>
    <form method="POST">
        <input type="password" name="admin_pass" class="form-control" placeholder="Şifrenizi Girin" required autofocus>
        <button type="submit" class="btn">Giriş Yap</button>
    </form>
</div>
</body>
</html>
<?php
    exit;
}

require_once 'config/db.php';

$msg  = '';
$type = '';
$page = $_GET['page'] ?? 'home';

$s = [];
foreach($pdo->query("SELECT key_name, value FROM settings") as $r) {
    $s[$r['key_name']] = $r['value'];
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_settings'])) {
    $stmt = $pdo->prepare("UPDATE settings SET value=? WHERE key_name=?");
    foreach($_POST as $k=>$v) {
        if($k==='save_settings') continue;
        $stmt->execute([trim($v), $k]);
    }
    foreach($pdo->query("SELECT key_name, value FROM settings") as $r) {
        $s[$r['key_name']] = $r['value'];
    }
    $msg='Ayarlar başarıyla kaydedildi!'; $type='success';
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['srv_action'])) {
    $a = $_POST['srv_action'];
    if($a==='add') {
        $pdo->prepare("INSERT INTO services (icon,title,description,price,sort_order,is_active) VALUES (?,?,?,?,?,1)")
            ->execute([
                trim($_POST['s_icon']),trim($_POST['s_title']),
                trim($_POST['s_desc']),trim($_POST['s_price'] ?? ''),(int)$_POST['s_sort']
            ]);
        $msg='Hizmet eklendi!'; $type='success';
    } elseif($a==='delete') {
        $pdo->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_POST['s_id']]);
        $msg='Hizmet silindi!'; $type='success';
    } elseif($a==='toggle') {
        $pdo->prepare("UPDATE services SET is_active=NOT is_active WHERE id=?")->execute([(int)$_POST['s_id']]);
        $msg='Durum değiştirildi!'; $type='success';
    } elseif($a==='edit') {
        $pdo->prepare("UPDATE services SET icon=?,title=?,description=?,price=?,sort_order=? WHERE id=?")
            ->execute([
                trim($_POST['s_icon']),trim($_POST['s_title']),
                trim($_POST['s_desc']),trim($_POST['s_price'] ?? ''),
                (int)$_POST['s_sort'],(int)$_POST['s_id']
            ]);
        $msg='Hizmet güncellendi!'; $type='success';
    }
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['veh_action'])) {
    $a = $_POST['veh_action'];
    if($a==='add') {
        $pdo->prepare("INSERT INTO vehicles (name,image_url,capacity,luggage,features,price_per_km,sort_order,is_active) VALUES (?,?,?,?,?,?,?,1)")
            ->execute([
                trim($_POST['v_name']),trim($_POST['v_img']),
                trim($_POST['v_cap']),trim($_POST['v_lug']),
                trim($_POST['v_feat'] ?? ''),trim($_POST['v_price']),(int)$_POST['v_sort']
            ]);
        $msg='Araç eklendi!'; $type='success';
    } elseif($a==='delete') {
        $pdo->prepare("DELETE FROM vehicles WHERE id=?")->execute([(int)$_POST['v_id']]);
        $msg='Araç silindi!'; $type='success';
    } elseif($a==='toggle') {
        $pdo->prepare("UPDATE vehicles SET is_active=NOT is_active WHERE id=?")->execute([(int)$_POST['v_id']]);
        $msg='Durum değiştirildi!'; $type='success';
    } elseif($a==='edit') {
        $pdo->prepare("UPDATE vehicles SET name=?,image_url=?,capacity=?,luggage=?,features=?,price_per_km=?,sort_order=? WHERE id=?")
            ->execute([
                trim($_POST['v_name']),trim($_POST['v_img']),
                trim($_POST['v_cap']),trim($_POST['v_lug']),
                trim($_POST['v_feat'] ?? ''),trim($_POST['v_price']),
                (int)$_POST['v_sort'],(int)$_POST['v_id']
            ]);
        $msg='Araç güncellendi!'; $type='success';
    }
}

$services = $pdo->query("SELECT * FROM services ORDER BY sort_order,id")->fetchAll();
$vehicles = $pdo->query("SELECT * FROM vehicles ORDER BY sort_order,id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Panel — <?= htmlspecialchars($s['site_name'] ?? 'VIP Transfer') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
:root{
    --gold: <?= htmlspecialchars($s['primary_color'] ?? '#d4af37') ?>;
    --gold-glow: rgba(212,175,55,0.3);
    --dark: #020617; --dark2: #0f172a; --dark3: #1e293b; --dark4: #334155;
    --border: rgba(212,175,55,0.15); --border2: rgba(255,255,255,0.06);
    --text: #f8fafc; --muted: #94a3b8;
    --green: #22c55e; --red: #ef4444;
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:var(--dark2);color:var(--text);display:flex;min-height:100vh}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-thumb{background:var(--gold)}

.sidebar{
    width:260px;flex-shrink:0;
    background:var(--dark);border-right:1px solid var(--border2);
    display:flex;flex-direction:column;
    position:fixed;top:0;left:0;bottom:0;overflow-y:auto;z-index:50;
}
.sb-logo{
    padding:28px 24px 20px;
    border-bottom:1px solid var(--border2);
    display:flex;align-items:center;gap:12px;
}
.sb-logo-icon{
    width:38px;height:38px;background:var(--gold);
    border-radius:9px;display:flex;align-items:center;justify-content:center;
    font-size:18px;color:#000;box-shadow:0 4px 12px var(--gold-glow);
}
.sb-logo-text{font-size:17px;font-weight:800;color:#fff}
.sb-logo-badge{
    font-size:9px;font-weight:700;
    background:rgba(212,175,55,0.15);
    border:1px solid rgba(212,175,55,0.25);
    color:var(--gold);padding:3px 7px;
    border-radius:100px;text-transform:uppercase;letter-spacing:1px;
    margin-left:auto;
}
.sb-section{padding:16px 12px 8px}
.sb-section-lbl{
    font-size:10px;font-weight:700;color:var(--muted);
    text-transform:uppercase;letter-spacing:2px;
    padding:0 12px;margin-bottom:6px;
}
.sb-nav{list-style:none;display:flex;flex-direction:column;gap:2px}
.sb-nav a{
    display:flex;align-items:center;gap:10px;
    padding:10px 12px;border-radius:10px;
    color:var(--muted);text-decoration:none;
    font-size:13px;font-weight:500;transition:all 0.2s;
}
.sb-nav a:hover{color:var(--text);background:rgba(255,255,255,0.04)}
.sb-nav a.active{
    color:#fff;background:rgba(212,175,55,0.12);
    border:1px solid rgba(212,175,55,0.18);
}
.sb-icon{width:20px;text-align:center;font-size:14px;color:var(--gold)}
.sb-bottom{
    margin-top:auto;padding:16px 12px;
    border-top:1px solid var(--border2);
}
.btn-site{
    display:flex;align-items:center;justify-content:center;gap:8px;
    width:100%;padding:10px;
    background:rgba(212,175,55,0.1);
    border:1px solid rgba(212,175,55,0.2);
    color:var(--gold);border-radius:10px;
    font-size:12px;font-weight:600;
    text-decoration:none;transition:all 0.2s;
}
.btn-site:hover{background:rgba(212,175,55,0.18);color:#fff;}
.btn-logout{
    display:flex;align-items:center;justify-content:center;gap:8px;
    width:100%;padding:10px;margin-top:8px;
    background:rgba(239,68,68,0.1);
    border:1px solid rgba(239,68,68,0.2);
    color:#ef4444;border-radius:10px;
    font-size:12px;font-weight:600;
    text-decoration:none;transition:all 0.2s;
}
.btn-logout:hover{background:rgba(239,68,68,0.2);color:#fff;}

.main{margin-left:260px;flex:1;display:flex;flex-direction:column}
.topbar{
    height:64px;
    background:rgba(2,6,23,0.8);
    backdrop-filter:blur(20px);
    border-bottom:1px solid var(--border2);
    padding:0 32px;
    display:flex;align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:40;
}
.topbar-title{font-size:16px;font-weight:700;color:#fff}
.topbar-right{display:flex;align-items:center;gap:10px}
.topbar-badge{
    padding:6px 14px;
    background:rgba(212,175,55,0.1);
    border:1px solid rgba(212,175,55,0.2);
    border-radius:8px;
    font-size:12px;color:var(--gold);font-weight:600;
}
.content{padding:32px;flex:1}

.cards-row{
    display:grid;grid-template-columns:repeat(3,1fr);
    gap:16px;margin-bottom:28px;
}
.dash-card{
    background:var(--dark3);border:1px solid var(--border2);
    border-radius:16px;padding:24px;
    position:relative;overflow:hidden;transition:border-color 0.3s;
}
.dash-card:hover{border-color:rgba(212,175,55,0.3)}
.dash-card::before{
    content:'';position:absolute;
    top:0;right:0;bottom:0;width:3px;
    background:var(--gold);border-radius:0 16px 16px 0;opacity:0.8;
}
.dc-icon{font-size:24px;margin-bottom:12px;color:var(--gold);}
.dc-num{font-size:28px;font-weight:800;letter-spacing:-1px;color:#fff}
.dc-lbl{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-top:4px}

.adm-sec{
    background:var(--dark3);border:1px solid var(--border2);
    border-radius:16px;overflow:hidden;margin-bottom:24px;
}
.adm-sec-hdr{
    padding:20px 24px;border-bottom:1px solid var(--border2);
    display:flex;align-items:center;justify-content:space-between;
}
.adm-sec-title{font-size:15px;font-weight:700;color:#fff;display:flex;align-items:center;gap:8px;}
.adm-sec-title i{color:var(--gold);}
.adm-sec-body{padding:24px}

.adm-table{width:100%;border-collapse:collapse}
.adm-table th{
    text-align:left;padding:12px 16px;
    font-size:11px;font-weight:700;color:var(--muted);
    text-transform:uppercase;letter-spacing:1px;
    border-bottom:1px solid var(--border2);
}
.adm-table td{
    padding:16px;border-bottom:1px solid rgba(255,255,255,0.03);
    font-size:13px;color:var(--text);vertical-align:middle;
}
.adm-table tr:last-child td{border-bottom:none}
.adm-table tr:hover td{background:rgba(255,255,255,0.02)}

.badge{display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:100px;font-size:11px;font-weight:600}
.badge-on {background:rgba(34,197,94,0.1);color:#22c55e;border:1px solid rgba(34,197,94,0.2)}
.badge-off{background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.2)}

.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-full{grid-column:1/-1}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1px}
.form-group input,
.form-group select,
.form-group textarea{
    padding:10px 14px;
    background:rgba(255,255,255,0.03);
    border:1px solid var(--border2);
    border-radius:8px;color:var(--text);
    font-size:13px;font-family:'Inter',sans-serif;
    transition:all 0.3s;outline:none;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    border-color:var(--gold);
    background:rgba(212,175,55,0.04);
}
.form-group select option{background:var(--dark2)}
.form-group textarea{resize:vertical;min-height:90px}

.color-row{display:flex;align-items:center;gap:10px}
.color-prev{width:36px;height:36px;border-radius:6px;border:1px solid var(--border2);flex-shrink:0}
input[type="color"]{width:40px;height:36px;padding:2px;cursor:pointer;border-radius:6px;background:none;border:none;}

.btn{
    display:inline-flex;align-items:center;gap:8px;
    padding:10px 20px;border-radius:8px;
    font-size:13px;font-weight:600;
    cursor:pointer;border:none;font-family:'Inter',sans-serif;transition:all 0.2s;text-decoration:none;
}
.btn-primary{background:var(--gold);color:#000}
.btn-primary:hover{background:#fff;color:#000;transform:translateY(-1px)}
.btn-ghost{background:rgba(255,255,255,0.05);color:var(--text);border:1px solid var(--border2)}
.btn-ghost:hover{background:rgba(255,255,255,0.1)}
.btn-danger{background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.2)}
.btn-danger:hover{background:rgba(239,68,68,0.2)}
.btn-sm{padding:7px 14px;font-size:12px;border-radius:6px}
.btn-xs{padding:5px 10px;font-size:11px;border-radius:5px}
.btn-group{display:flex;gap:6px}

.alert{
    padding:14px 18px;border-radius:10px;
    font-size:14px;margin-bottom:24px;font-weight:500;
    display:flex;align-items:center;gap:10px;
}
.alert-success{background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.2);color:#22c55e}
.alert-error  {background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:#ef4444}

.add-form-wrap{
    display:none;
    background:rgba(0,0,0,0.2);
    border-top:1px solid var(--border2);
    padding:24px;
}
.add-form-wrap.open{display:block}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="sb-logo">
        <div class="sb-logo-icon"><i class="fas fa-crown"></i></div>
        <div class="sb-logo-text"><?= htmlspecialchars($s['site_name'] ?? 'VIP Transfer') ?></div>
        <span class="sb-logo-badge">Admin</span>
    </div>

    <div class="sb-section">
        <div class="sb-section-lbl">Yönetim Paneli</div>
        <ul class="sb-nav">
            <li>
                <a href="?page=home" class="<?= $page==='home'?'active':'' ?>">
                    <i class="fas fa-home sb-icon"></i> Genel Bakış
                </a>
            </li>
            <li>
                <a href="?page=settings" class="<?= $page==='settings'?'active':'' ?>">
                    <i class="fas fa-cog sb-icon"></i> Site Ayarları
                </a>
            </li>
            <li>
                <a href="?page=services" class="<?= $page==='services'?'active':'' ?>">
                    <i class="fas fa-concierge-bell sb-icon"></i> Hizmetler
                </a>
            </li>
            <li>
                <a href="?page=vehicles" class="<?= $page==='vehicles'?'active':'' ?>">
                    <i class="fas fa-car-side sb-icon"></i> Araç Filosu
                </a>
            </li>
        </ul>
    </div>

    <div class="sb-bottom">
        <a href="index.php" target="_blank" class="btn-site"><i class="fas fa-external-link-alt"></i> Siteyi Görüntüle</a>
        <a href="?logout=1" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Güvenli Çıkış Yap</a>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div class="topbar-title">
            <?php
            $titles = [
                'home'     => 'Genel Bakış',
                'settings' => 'Site Ayarları (VIP Tema)',
                'services' => 'Hizmet Yönetimi',
                'vehicles' => 'Araç Filosu',
            ];
            echo $titles[$page] ?? 'Panel';
            ?>
        </div>
        <div class="topbar-right">
            <div class="topbar-badge"><i class="fas fa-star me-1"></i> Premium Tema Aktif</div>
        </div>
    </div>

    <div class="content">

    <?php if($msg): ?>
    <div class="alert alert-<?= $type === 'success' ? 'success' : 'error' ?>">
        <i class="fas <?= $type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i> <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <?php if($page === 'home'): ?>
    <div class="cards-row">
        <div class="dash-card">
            <div class="dc-icon"><i class="fas fa-concierge-bell"></i></div>
            <div class="dc-num"><?= count($services) ?></div>
            <div class="dc-lbl">Aktif Hizmet Sayısı</div>
        </div>
        <div class="dash-card">
            <div class="dc-icon"><i class="fas fa-car"></i></div>
            <div class="dc-num"><?= count($vehicles) ?></div>
            <div class="dc-lbl">Filodaki Araç Sayısı</div>
        </div>
        <div class="dash-card">
            <div class="dc-icon"><i class="fas fa-phone-volume"></i></div>
            <div class="dc-num" style="font-size:22px; line-height:33px;"><?= htmlspecialchars($s['site_phone'] ?? '-') ?></div>
            <div class="dc-lbl">Ana İletişim Numarası</div>
        </div>
    </div>

    <div class="adm-sec">
        <div class="adm-sec-hdr">
            <div class="adm-sec-title"><i class="fas fa-bolt"></i> Hızlı İşlemler</div>
        </div>
        <div class="adm-sec-body" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
            <a href="?page=settings" class="btn btn-ghost justify-content-center py-3"><i class="fas fa-cog"></i> Site Bilgilerini Düzenle</a>
            <a href="?page=services" class="btn btn-ghost justify-content-center py-3"><i class="fas fa-plus"></i> Yeni Hizmet Ekle</a>
            <a href="?page=vehicles" class="btn btn-ghost justify-content-center py-3"><i class="fas fa-car"></i> Filoya Araç Ekle</a>
        </div>
    </div>

    <?php elseif($page === 'settings'): ?>
    <form method="POST">
        <div class="adm-sec">
            <div class="adm-sec-hdr"><div class="adm-sec-title"><i class="fas fa-info-circle"></i> Genel & İletişim Bilgileri</div></div>
            <div class="adm-sec-body">
                <div class="form-grid">
                    <div class="form-group"><label>Site Marka Adı</label><input name="site_name" value="<?= htmlspecialchars($s['site_name'] ?? '') ?>"></div>
                    <div class="form-group"><label>Ana Telefon Numarası</label><input name="site_phone" value="<?= htmlspecialchars($s['site_phone'] ?? '') ?>"></div>
                    <div class="form-group"><label>WhatsApp Numarası (5321234567)</label><input name="whatsapp" value="<?= htmlspecialchars($s['whatsapp'] ?? '') ?>"></div>
                    <div class="form-group"><label>E-Posta Adresi</label><input name="site_email" type="email" value="<?= htmlspecialchars($s['site_email'] ?? '') ?>"></div>
                    <div class="form-group form-full"><label>Açık Adres</label><input name="site_address" value="<?= htmlspecialchars($s['site_address'] ?? '') ?>"></div>
                    <div class="form-group form-full"><label>Meta Description (Google SEO İçin)</label><input name="meta_desc" value="<?= htmlspecialchars($s['meta_desc'] ?? '') ?>"></div>
                </div>
            </div>
        </div>

        <div class="adm-sec">
            <div class="adm-sec-hdr"><div class="adm-sec-title"><i class="fas fa-image"></i> Ana Sayfa (Hero) Alanı</div></div>
            <div class="adm-sec-body">
                <div class="form-grid">
                    <div class="form-group"><label>Üst Başlık (Beyaz Renk)</label><input name="hero_title" value="<?= htmlspecialchars($s['hero_title'] ?? '') ?>"></div>
                    <div class="form-group"><label>Alt Başlık (Altın Renk - Vurgulu)</label><input name="hero_title2" value="<?= htmlspecialchars($s['hero_title2'] ?? '') ?>"></div>
                    <div class="form-group form-full"><label>Açıklama Metni</label><textarea name="hero_desc"><?= htmlspecialchars($s['hero_desc'] ?? '') ?></textarea></div>
                </div>
            </div>
        </div>

        <div class="adm-sec">
            <div class="adm-sec-hdr"><div class="adm-sec-title"><i class="fas fa-building"></i> Hakkımızda Alanı</div></div>
            <div class="adm-sec-body">
                <div class="form-grid">
                    <div class="form-group"><label>Bölüm Başlığı</label><input name="about_title" value="<?= htmlspecialchars($s['about_title'] ?? '') ?>"></div>
                    <div class="form-group"><label>Kutu İçi Sayı (Örn: 10)</label><input name="about_stat1_num" value="<?= htmlspecialchars($s['about_stat1_num'] ?? '') ?>"></div>
                    <div class="form-group form-full"><label>Kutu Altı Metin (Örn: Yıllık Tecrübe)</label><input name="about_stat1_label" value="<?= htmlspecialchars($s['about_stat1_label'] ?? '') ?>"></div>
                    <div class="form-group form-full"><label>Detaylı Kurumsal Açıklama</label><textarea name="about_desc"><?= htmlspecialchars($s['about_desc'] ?? '') ?></textarea></div>
                </div>
            </div>
        </div>

        <div class="adm-sec">
            <div class="adm-sec-hdr"><div class="adm-sec-title"><i class="fas fa-hashtag"></i> Sosyal Medya & Footer</div></div>
            <div class="adm-sec-body">
                <div class="form-grid">
                    <div class="form-group"><label>Instagram Linki</label><input name="instagram" value="<?= htmlspecialchars($s['instagram'] ?? '') ?>"></div>
                    <div class="form-group"><label>Facebook Linki</label><input name="facebook" value="<?= htmlspecialchars($s['facebook'] ?? '') ?>"></div>
                    <div class="form-group"><label>Twitter Linki</label><input name="twitter" value="<?= htmlspecialchars($s['twitter'] ?? '') ?>"></div>
                    <div class="form-group form-full"><label>Footer Kısa Hakkımızda Yazısı</label><input name="footer_desc" value="<?= htmlspecialchars($s['footer_desc'] ?? '') ?>"></div>
                </div>
            </div>
        </div>

        <div class="adm-sec">
            <div class="adm-sec-hdr"><div class="adm-sec-title"><i class="fas fa-palette"></i> Kurumsal Renkler</div></div>
            <div class="adm-sec-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Vurgu Rengi (Altın/Gold)</label>
                        <div class="color-row">
                            <input type="color" name="primary_color" value="<?= htmlspecialchars($s['primary_color'] ?? '#d4af37') ?>" oninput="document.getElementById('prev_pc').style.background=this.value">
                            <div class="color-prev" id="prev_pc" style="background:<?= htmlspecialchars($s['primary_color'] ?? '#d4af37') ?>"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Arkaplan Rengi (Koyu)</label>
                        <div class="color-row">
                            <input type="color" name="secondary_color" value="<?= htmlspecialchars($s['secondary_color'] ?? '#0f172a') ?>" oninput="document.getElementById('prev_sc').style.background=this.value">
                            <div class="color-prev" id="prev_sc" style="background:<?= htmlspecialchars($s['secondary_color'] ?? '#0f172a') ?>"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" name="save_settings" class="btn btn-primary px-5 py-3 fs-6"><i class="fas fa-save"></i> Tüm Değişiklikleri Kaydet</button>
    </form>

    <?php elseif($page === 'services'): ?>
    <div class="adm-sec">
        <div class="adm-sec-hdr">
            <div class="adm-sec-title"><i class="fas fa-list"></i> Hizmet Yönetimi (<?= count($services) ?>)</div>
            <button class="btn btn-primary btn-sm" onclick="document.getElementById('addSrvForm').classList.toggle('open')"><i class="fas fa-plus"></i> Yeni Ekle</button>
        </div>
        
        <div id="addSrvForm" class="add-form-wrap">
            <form method="POST">
                <input type="hidden" name="srv_action" value="add">
                <div class="form-grid" style="margin-bottom:14px">
                    <div class="form-group"><label>İkon Sınıfı (Örn: fa-solid fa-plane)</label><input name="s_icon" placeholder="fa-solid fa-star" required></div>
                    <div class="form-group"><label>Hizmet Adı</label><input name="s_title" placeholder="Havalimanı Transferi" required></div>
                    <div class="form-group"><label>Sıralama</label><input name="s_sort" type="number" value="<?= count($services)+1 ?>"></div>
                    <div class="form-group form-full"><label>Açıklama</label><textarea name="s_desc" placeholder="Hizmet detayları..."></textarea></div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i> Ekle</button>
            </form>
        </div>

        <table class="adm-table">
            <thead><tr><th>#</th><th>İkon</th><th>Başlık / Açıklama</th><th>Sıra</th><th>Durum</th><th style="width:200px">İşlem</th></tr></thead>
            <tbody>
            <?php foreach($services as $sv): ?>
            <tr>
                <td style="color:var(--muted)"><?= $sv['id'] ?></td>
                <td style="font-size:20px; color:var(--gold);"><i class="<?= htmlspecialchars($sv['icon']) ?>"></i></td>
                <td>
                    <strong class="d-block mb-1 text-white"><?= htmlspecialchars($sv['title']) ?></strong>
                    <div style="font-size:12px;color:var(--muted);"><?= htmlspecialchars(mb_substr($sv['description'],0,70)) ?>...</div>
                </td>
                <td><?= $sv['sort_order'] ?></td>
                <td><span class="badge <?= $sv['is_active'] ? 'badge-on' : 'badge-off' ?>"><?= $sv['is_active'] ? 'Yayında' : 'Gizli' ?></span></td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-ghost btn-xs" onclick="document.getElementById('editSrv<?= $sv['id'] ?>').classList.toggle('open')"><i class="fas fa-pen"></i></button>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="srv_action" value="toggle">
                            <input type="hidden" name="s_id" value="<?= $sv['id'] ?>">
                            <button type="submit" class="btn btn-ghost btn-xs" title="Durumu Değiştir"><i class="fas fa-eye<?= $sv['is_active'] ? '-slash' : '' ?>"></i></button>
                        </form>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Kalıcı olarak silinecek, emin misiniz?')">
                            <input type="hidden" name="srv_action" value="delete">
                            <input type="hidden" name="s_id" value="<?= $sv['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <tr style="background:transparent;"><td colspan="6" style="padding:0; border:none;">
                <div id="editSrv<?= $sv['id'] ?>" class="add-form-wrap">
                    <form method="POST">
                        <input type="hidden" name="srv_action" value="edit">
                        <input type="hidden" name="s_id" value="<?= $sv['id'] ?>">
                        <div class="form-grid" style="margin-bottom:12px">
                            <div class="form-group"><label>İkon Sınıfı</label><input name="s_icon" value="<?= htmlspecialchars($sv['icon']) ?>"></div>
                            <div class="form-group"><label>Hizmet Adı</label><input name="s_title" value="<?= htmlspecialchars($sv['title']) ?>"></div>
                            <div class="form-group"><label>Sıra</label><input name="s_sort" type="number" value="<?= $sv['sort_order'] ?>"></div>
                            <div class="form-group form-full"><label>Açıklama</label><textarea name="s_desc"><?= htmlspecialchars($sv['description']) ?></textarea></div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Değişiklikleri Kaydet</button>
                    </form>
                </div>
            </td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php elseif($page === 'vehicles'): ?>
    <div class="adm-sec">
        <div class="adm-sec-hdr">
            <div class="adm-sec-title"><i class="fas fa-car-side"></i> Araç Filosu (<?= count($vehicles) ?>)</div>
            <button class="btn btn-primary btn-sm" onclick="document.getElementById('addVehForm').classList.toggle('open')"><i class="fas fa-plus"></i> Araç Ekle</button>
        </div>
        
        <div id="addVehForm" class="add-form-wrap">
            <form method="POST">
                <input type="hidden" name="veh_action" value="add">
                <div class="form-grid" style="margin-bottom:14px">
                    <div class="form-group"><label>Araç / Model Adı</label><input name="v_name" placeholder="Mercedes Vito VIP" required></div>
                    <div class="form-group"><label>Araç Görseli (Link)</label><input name="v_img" placeholder="https://..."></div>
                    <div class="form-group"><label>Yolcu Kapasitesi</label><input name="v_cap" placeholder="Örn: 6"></div>
                    <div class="form-group"><label>Bagaj Kapasitesi</label><input name="v_lug" placeholder="Örn: 4"></div>
                    <div class="form-group"><label>Fiyat / Bilgi Etiketi</label><input name="v_price" placeholder="Örn: Fiyat Sorunuz" required></div>
                    <div class="form-group"><label>Sıralama</label><input name="v_sort" type="number" value="<?= count($vehicles)+1 ?>"></div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i> Ekle</button>
            </form>
        </div>

        <table class="adm-table">
            <thead><tr><th>Görsel</th><th>Araç Modeli</th><th>Kapasite</th><th>Etiket/Fiyat</th><th>Durum</th><th style="width:200px">İşlem</th></tr></thead>
            <tbody>
            <?php foreach($vehicles as $v): ?>
            <tr>
                <td>
                    <?php if(!empty($v['image_url'])): ?>
                    <img src="<?= htmlspecialchars($v['image_url']) ?>" style="width:80px; height:50px; object-fit:cover; border-radius:6px;">
                    <?php else: ?>
                    <div style="width:80px; height:50px; background:var(--dark); border-radius:6px; display:flex; align-items:center; justify-content:center; color:var(--muted);"><i class="fas fa-car"></i></div>
                    <?php endif; ?>
                </td>
                <td><strong class="text-white"><?= htmlspecialchars($v['name']) ?></strong></td>
                <td>
                    <div style="font-size:12px; color:var(--muted);"><i class="fas fa-users me-1"></i> <?= htmlspecialchars($v['capacity']) ?> &nbsp;|&nbsp; <i class="fas fa-suitcase me-1"></i> <?= htmlspecialchars($v['luggage']) ?></div>
                </td>
                <td style="color:var(--gold); font-weight:600;"><?= htmlspecialchars($v['price_per_km']) ?></td>
                <td><span class="badge <?= $v['is_active'] ? 'badge-on' : 'badge-off' ?>"><?= $v['is_active'] ? 'Yayında' : 'Gizli' ?></span></td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-ghost btn-xs" onclick="document.getElementById('editVeh<?= $v['id'] ?>').classList.toggle('open')"><i class="fas fa-pen"></i></button>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="veh_action" value="toggle">
                            <input type="hidden" name="v_id" value="<?= $v['id'] ?>">
                            <button type="submit" class="btn btn-ghost btn-xs" title="Durumu Değiştir"><i class="fas fa-eye<?= $v['is_active'] ? '-slash' : '' ?>"></i></button>
                        </form>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Kalıcı olarak silinecek, emin misiniz?')">
                            <input type="hidden" name="veh_action" value="delete">
                            <input type="hidden" name="v_id" value="<?= $v['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <tr style="background:transparent;"><td colspan="6" style="padding:0; border:none;">
                <div id="editVeh<?= $v['id'] ?>" class="add-form-wrap">
                    <form method="POST">
                        <input type="hidden" name="veh_action" value="edit">
                        <input type="hidden" name="v_id" value="<?= $v['id'] ?>">
                        <div class="form-grid" style="margin-bottom:12px">
                            <div class="form-group"><label>Araç / Model Adı</label><input name="v_name" value="<?= htmlspecialchars($v['name']) ?>"></div>
                            <div class="form-group"><label>Görsel URL</label><input name="v_img" value="<?= htmlspecialchars($v['image_url']) ?>"></div>
                            <div class="form-group"><label>Yolcu Kapasitesi</label><input name="v_cap" value="<?= htmlspecialchars($v['capacity']) ?>"></div>
                            <div class="form-group"><label>Bagaj Kapasitesi</label><input name="v_lug" value="<?= htmlspecialchars($v['luggage']) ?>"></div>
                            <div class="form-group"><label>Fiyat / Bilgi Etiketi</label><input name="v_price" value="<?= htmlspecialchars($v['price_per_km']) ?>"></div>
                            <div class="form-group"><label>Sıralama</label><input name="v_sort" type="number" value="<?= $v['sort_order'] ?>"></div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Değişiklikleri Kaydet</button>
                    </form>
                </div>
            </td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    </div>
</main>

</body>
</html>