<?php
require_once 'config/db.php';

$s = [];
foreach($pdo->query("SELECT key_name, value FROM settings") as $r) {
    $s[$r['key_name']] = $r['value'];
}
$services = $pdo->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
$vehicles = $pdo->query("SELECT * FROM vehicles WHERE is_active=1 ORDER BY sort_order")->fetchAll();

$pc = $s['primary_color']   ?? '#d4af37';
$sc = $s['secondary_color'] ?? '#0f172a';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($s['site_name'] ?? 'VIP Transfer') ?></title>
<meta name="description" content="<?= htmlspecialchars($s['meta_desc'] ?? '') ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<style>
:root {
    --gold: <?= htmlspecialchars($pc) ?>;
    --dark: <?= htmlspecialchars($sc) ?>;
    --darker: #020617;
    --text: #ffffff;
    --muted: #cbd5e1;
    --font-heading: 'Outfit', sans-serif;
    --font-body: 'Plus Jakarta Sans', sans-serif;
}
body {
    font-family: var(--font-body);
    background-color: var(--darker);
    color: var(--text);
    overflow-x: hidden;
}
h1, h2, h3, h4, h5, h6, .brand-font {
    font-family: var(--font-heading);
}
a { text-decoration: none; transition: all 0.3s; }

.navbar {
    padding: 20px 0;
    transition: all 0.4s ease;
    background: transparent;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.navbar.scrolled {
    padding: 12px 0;
    background: rgba(2, 6, 23, 0.98);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
}
.navbar-brand {
    font-size: 26px;
    font-weight: 800;
    color: #ffffff !important;
    letter-spacing: 1px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}
.navbar-brand span { color: var(--gold); }
.nav-link {
    color: #f8fafc !important;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 10px 20px !important;
    text-shadow: 0 2px 4px rgba(0,0,0,0.8);
}
.nav-link:hover, .nav-link.active {
    color: var(--gold) !important;
}
.btn-book {
    background: var(--gold);
    color: #000000;
    font-weight: 800;
    font-size: 14px;
    padding: 12px 28px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
    border: none;
}
.btn-book:hover {
    background: #ffffff;
    color: #000000;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 255, 255, 0.4);
}

.hero-slider { height: 100vh; width: 100%; position: relative; }
.hero-slide {
    position: relative;
    width: 100%; height: 100%;
    display: flex; align-items: center;
    background-size: cover; background-position: center;
}
.hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to right, rgba(2,6,23,0.95) 0%, rgba(2,6,23,0.6) 50%, rgba(2,6,23,0.85) 100%);
}
.hero-content {
    position: relative; z-index: 10;
}
.hero-tag {
    display: inline-block;
    padding: 8px 18px;
    background: rgba(2, 6, 23, 0.7);
    border-left: 3px solid var(--gold);
    color: var(--gold);
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 20px;
    font-size: 12px;
    border-radius: 0 4px 4px 0;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
.hero-title {
    font-size: clamp(40px, 6vw, 76px);
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 25px;
    color: #ffffff;
    text-shadow: 0 4px 20px rgba(0,0,0,0.8);
}
.hero-desc {
    font-size: 19px; color: #e2e8f0;
    max-width: 650px; line-height: 1.8;
    margin-bottom: 40px; font-weight: 500;
    text-shadow: 0 2px 10px rgba(0,0,0,0.9);
}
.hero-btns { display: flex; gap: 20px; flex-wrap: wrap; }
.btn-outline-light {
    border: 2px solid #ffffff;
    color: #ffffff;
    padding: 12px 28px;
    font-weight: 700;
    border-radius: 6px;
    background: rgba(0,0,0,0.3);
    text-shadow: 0 2px 5px rgba(0,0,0,0.5);
    backdrop-filter: blur(5px);
}
.btn-outline-light:hover {
    background: #ffffff; color: #000000; border-color: #ffffff; text-shadow: none;
}

.section-padding { padding: 110px 0; }
.sec-title-box { margin-bottom: 60px; text-align: center; }
.sec-subtitle {
    color: var(--gold); font-weight: 800;
    text-transform: uppercase; letter-spacing: 2px;
    font-size: 14px; display: block; margin-bottom: 12px;
}
.sec-title {
    font-size: 42px; font-weight: 800; color: #ffffff;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.service-card {
    background: #0f172a;
    padding: 40px 30px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.08);
    transition: all 0.3s;
    height: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}
.service-card:hover {
    transform: translateY(-10px);
    background: #1e293b;
    border-color: var(--gold);
    box-shadow: 0 15px 40px rgba(212, 175, 55, 0.15);
}
.srv-icon {
    width: 65px; height: 65px;
    background: rgba(2, 6, 23, 0.6);
    color: var(--gold);
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; border-radius: 12px;
    margin-bottom: 25px; transition: all 0.3s;
    border: 1px solid rgba(212, 175, 55, 0.2);
}
.service-card:hover .srv-icon {
    background: var(--gold); color: #000;
}
.srv-title { font-size: 24px; font-weight: 800; margin-bottom: 15px; color: #ffffff; }
.srv-desc { color: var(--muted); font-size: 16px; line-height: 1.7; font-weight: 400; }

.fleet-card {
    background: #0f172a;
    border-radius: 12px; overflow: hidden;
    border: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}
.fleet-img-box {
    height: 260px; overflow: hidden; position: relative;
    background: #020617;
}
.fleet-img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform 0.5s;
    opacity: 0.9;
}
.fleet-card:hover .fleet-img { transform: scale(1.08); opacity: 1; }
.fleet-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, #0f172a 0%, transparent 60%);
}
.fleet-price-tag {
    position: absolute; top: 20px; right: 20px;
    background: var(--gold); color: #000000;
    padding: 10px 20px; border-radius: 6px;
    font-weight: 800; font-size: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.5);
}
.fleet-body { padding: 30px; position: relative; z-index: 2; }
.fleet-name { font-size: 26px; font-weight: 800; color: #ffffff; margin-bottom: 20px; }
.fleet-specs {
    display: flex; gap: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);
    padding-bottom: 20px; margin-bottom: 20px;
}
.f-spec { color: #e2e8f0; font-size: 15px; display: flex; align-items: center; gap: 8px; font-weight: 500; }
.f-spec i { color: var(--gold); font-size: 18px; }

.about-img-box { position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
.about-img { width: 100%; display: block; opacity: 0.9; }
.about-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(45deg, rgba(2,6,23,0.8) 0%, transparent 100%);
}
.about-exp {
    position: absolute; bottom: 0; right: 0;
    background: var(--gold); padding: 35px 45px; border-radius: 12px 0 0 0;
    text-align: center; color: #000000; box-shadow: -5px -5px 20px rgba(0,0,0,0.3);
}
.exp-num { font-size: 52px; font-weight: 800; line-height: 1; font-family: var(--font-heading); margin-bottom: 5px; }
.exp-txt { font-weight: 800; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; }

.cta-section {
    position: relative;
    background-image: url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?q=80&w=2070&auto=format&fit=crop');
    background-position: center; background-size: cover; background-attachment: fixed;
    padding: 130px 0; text-align: center;
}
.cta-overlay {
    position: absolute; inset: 0;
    background: rgba(2, 6, 23, 0.85);
}
.cta-content { position: relative; z-index: 2; }

.footer {
    background: #020617; padding: 90px 0 40px;
    border-top: 1px solid rgba(255,255,255,0.05);
}
.f-brand { font-size: 30px; font-weight: 800; color: #ffffff; margin-bottom: 25px; display: block; }
.f-brand span { color: var(--gold); }
.f-text { color: var(--muted); font-size: 16px; line-height: 1.8; margin-bottom: 30px; font-weight: 400; }
.social-icons a {
    display: inline-flex; align-items: center; justify-content: center;
    width: 45px; height: 45px; border-radius: 8px;
    background: rgba(255,255,255,0.05); color: #ffffff;
    margin-right: 12px; transition: all 0.3s; font-size: 18px;
}
.social-icons a:hover { background: var(--gold); color: #000000; transform: translateY(-4px); }
.f-title { color: #ffffff; font-size: 20px; font-weight: 800; margin-bottom: 25px; }
.f-links { list-style: none; padding: 0; }
.f-links li { margin-bottom: 15px; }
.f-links a { color: var(--muted); transition: all 0.3s; display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 500; }
.f-links a::before { content: '\f105'; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: var(--gold); }
.f-links a:hover { color: #ffffff; padding-left: 8px; }
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 30px; margin-top: 60px;
    display: flex; justify-content: space-between; align-items: center;
    color: var(--muted); font-size: 15px; font-weight: 500;
}

.wa-btn {
    position: fixed; bottom: 30px; right: 30px; z-index: 999;
    background: #25D366; color: #ffffff; width: 65px; height: 65px;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 34px; box-shadow: 0 4px 20px rgba(37,211,102,0.4); transition: all 0.3s;
}
.wa-btn:hover { transform: scale(1.1); color: #ffffff; box-shadow: 0 6px 25px rgba(37,211,102,0.6); }

@media(max-width: 991px) {
    .hero-title { font-size: 44px; }
    .about-exp { bottom: 0; right: 0; padding: 25px; border-radius: 12px 0 12px 0; }
    .footer-bottom { flex-direction: column; gap: 20px; text-align: center; }
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand brand-font" href="#"><span>VİP</span><?= htmlspecialchars($s['site_name'] ?? 'Transfer') ?></a>
        <button class="navbar-toggler border-0 shadow-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fas fa-bars fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#home">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="#hakkimizda">Kurumsal</a></li>
                <li class="nav-item"><a class="nav-link" href="#hizmetler">Hizmetler</a></li>
                <li class="nav-item"><a class="nav-link" href="#filomuz">Filomuz</a></li>
                <li class="nav-item"><a class="nav-link" href="#iletisim">İletişim</a></li>
            </ul>
            <a href="tel:<?= htmlspecialchars($s['site_phone'] ?? '') ?>" class="btn-book">
                <i class="fas fa-phone-alt me-2"></i> Rezervasyon
            </a>
        </div>
    </div>
</nav>

<section id="home">
    <div class="swiper hero-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1626668893632-6f3a4466d22f?q=80&w=2072&auto=format&fit=crop');">
                    <div class="hero-overlay"></div>
                    <div class="container hero-content">
                        <div class="row">
                            <div class="col-lg-8" data-aos="fade-up" data-aos-duration="1000">
                                <span class="hero-tag">Özel Şoförlü Araç Kiralama</span>
                                <h1 class="hero-title"><?= htmlspecialchars($s['hero_title'] ?? 'Konforlu ve Güvenli') ?><br><span style="color:var(--gold)"><?= htmlspecialchars($s['hero_title2'] ?? 'VIP Yolculuk') ?></span></h1>
                                <p class="hero-desc"><?= htmlspecialchars($s['hero_desc'] ?? 'Havalimanı transferleri, şehir içi ve şehirler arası yolculuklarınızda son model araçlarımızla hizmetinizdeyiz.') ?></p>
                                <div class="hero-btns">
                                    <a href="tel:<?= htmlspecialchars($s['site_phone'] ?? '') ?>" class="btn-book"><i class="fas fa-calendar-check me-2"></i> Hemen Yerini Ayırt</a>
                                    <?php if(!empty($s['whatsapp'])): ?>
                                    <a href="https://wa.me/<?= htmlspecialchars($s['whatsapp']) ?>" class="btn-outline-light"><i class="fab fa-whatsapp me-2"></i> WhatsApp</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=2070&auto=format&fit=crop');">
                    <div class="hero-overlay"></div>
                    <div class="container hero-content">
                        <div class="row">
                            <div class="col-lg-8">
                                <span class="hero-tag">7/24 Havalimanı Transferi</span>
                                <h1 class="hero-title">Uçuşunuzu Kaçırmayın<br><span style="color:var(--gold)">Tam Zamanında</span></h1>
                                <p class="hero-desc">Uçuş saatlerinizi takip ediyor, valizlerinizi taşıyor ve sizi gitmek istediğiniz noktaya lüks ve güven içinde ulaştırıyoruz.</p>
                                <div class="hero-btns">
                                    <a href="tel:<?= htmlspecialchars($s['site_phone'] ?? '') ?>" class="btn-book"><i class="fas fa-phone-volume me-2"></i> Bizi Arayın</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="section-padding" id="hakkimizda">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-img-box">
                    <img src="https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=2115&auto=format&fit=crop" class="about-img" alt="Hakkımızda">
                    <div class="about-overlay"></div>
                    <div class="about-exp">
                        <div class="exp-num"><?= htmlspecialchars($s['about_stat1_num'] ?? '10') ?></div>
                        <div class="exp-txt"><?= htmlspecialchars($s['about_stat1_label'] ?? 'Yıllık Tecrübe') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="sec-subtitle"><?= htmlspecialchars($s['about_title'] ?? 'Hakkımızda') ?></span>
                <h2 class="sec-title mb-4">Sadece Bir Yolculuk Değil, <span style="color:var(--gold)">Ayrıcalık</span> Sunuyoruz.</h2>
                <p class="mb-4" style="color: var(--muted); line-height: 1.8; font-size: 17px;">
                    <?= htmlspecialchars($s['about_desc'] ?? 'Müşteri memnuniyetini en üst düzeyde tutmayı hedefleyen firmamız, lüks araç segmenti ve profesyonel şoför kadrosuyla sektörde öncü konumdadır. Şehir içi, şehirler arası ve havalimanı transferlerinde kaliteyi standart haline getirdik.') ?>
                </p>
                <div class="row g-4 mt-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 bg-dark p-3 rounded" style="border: 1px solid rgba(255,255,255,0.05);">
                            <div style="color:var(--gold); font-size:28px;"><i class="fas fa-shield-alt"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold text-white fs-6">Güvenli Seyahat</h5>
                                <span class="text-muted small fw-medium">Tam kaskolu araçlar</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 bg-dark p-3 rounded" style="border: 1px solid rgba(255,255,255,0.05);">
                            <div style="color:var(--gold); font-size:28px;"><i class="fas fa-user-tie"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold text-white fs-6">Özel Şoförler</h5>
                                <span class="text-muted small fw-medium">Eğitimli ve profesyonel</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background-color: #0b1120;" id="hizmetler">
    <div class="container">
        <div class="sec-title-box" data-aos="fade-up">
            <span class="sec-subtitle">Hizmetlerimiz</span>
            <h2 class="sec-title">Size Nasıl Yardımcı Olabiliriz?</h2>
        </div>
        <div class="row g-4">
            <?php foreach($services as $i => $sv): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="service-card">
                    <div class="srv-icon">
                        <?php 
                            $icon = trim($sv['icon']);
                            if(preg_match('/^[a-zA-Z0-9\s-]+$/', $icon)) echo '<i class="fas fa-star"></i>'; 
                            else echo htmlspecialchars($icon); 
                        ?>
                    </div>
                    <h3 class="srv-title"><?= htmlspecialchars($sv['title']) ?></h3>
                    <p class="srv-desc"><?= htmlspecialchars($sv['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-padding" id="filomuz">
    <div class="container">
        <div class="sec-title-box" data-aos="fade-up">
            <span class="sec-subtitle">Araç Filomuz</span>
            <h2 class="sec-title">Konforunuz İçin Tasarlandı</h2>
        </div>
        <div class="row g-4">
            <?php foreach($vehicles as $i => $v): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="fleet-card">
                    <div class="fleet-img-box">
                        <?php if(!empty($v['image_url'])): ?>
                        <img src="<?= htmlspecialchars($v['image_url']) ?>" alt="<?= htmlspecialchars($v['name']) ?>" class="fleet-img" onerror="this.src='https://placehold.co/600x400/020617/ffffff?text=Arac+Gorseli'">
                        <?php else: ?>
                        <img src="https://placehold.co/600x400/020617/ffffff?text=Arac+Gorseli" class="fleet-img">
                        <?php endif; ?>
                        <div class="fleet-img-overlay"></div>
                        <div class="fleet-price-tag"><?= htmlspecialchars($v['price_per_km']) ?></div>
                    </div>
                    <div class="fleet-body">
                        <h3 class="fleet-name"><?= htmlspecialchars($v['name']) ?></h3>
                        <div class="fleet-specs">
                            <?php if(!empty($v['capacity'])): ?><div class="f-spec"><i class="fas fa-users"></i> <?= htmlspecialchars($v['capacity']) ?> Yolcu</div><?php endif; ?>
                            <?php if(!empty($v['luggage'])): ?><div class="f-spec"><i class="fas fa-suitcase"></i> <?= htmlspecialchars($v['luggage']) ?> Bagaj</div><?php endif; ?>
                        </div>
                        <a href="tel:<?= htmlspecialchars($s['site_phone'] ?? '') ?>" class="btn-outline-light w-100 text-center d-block" style="font-size:15px; padding:12px;">Hemen Kirala</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section" id="iletisim">
    <div class="cta-overlay"></div>
    <div class="container cta-content" data-aos="zoom-in">
        <h2 class="sec-title mb-4" style="font-size: 48px;">Yolculuğunuzu Şansa Bırakmayın</h2>
        <p class="text-white mb-5 fs-5" style="opacity:0.9; max-width:700px; margin: 0 auto; line-height:1.8;">Hemen bizimle iletişime geçin, seyahatiniz için en uygun VIP aracı ve rotayı kusursuzca planlayalım.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="tel:<?= htmlspecialchars($s['site_phone'] ?? '') ?>" class="btn-book fs-5 py-3 px-5"><i class="fas fa-phone-volume me-2"></i> <?= htmlspecialchars($s['site_phone'] ?? 'Bizi Arayın') ?></a>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a href="#" class="f-brand"><span>VİP</span><?= htmlspecialchars($s['site_name'] ?? 'Transfer') ?></a>
                <p class="f-text"><?= htmlspecialchars($s['footer_desc'] ?? 'Lüks ve konforlu ulaşımın tek adresi. Profesyonel kadromuzla her zaman yanınızdayız.') ?></p>
                <div class="social-icons">
                    <?php if(!empty($s['instagram'])): ?><a href="<?= htmlspecialchars($s['instagram']) ?>"><i class="fab fa-instagram"></i></a><?php endif; ?>
                    <?php if(!empty($s['facebook'])): ?><a href="<?= htmlspecialchars($s['facebook']) ?>"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                    <?php if(!empty($s['twitter'])): ?><a href="<?= htmlspecialchars($s['twitter']) ?>"><i class="fab fa-twitter"></i></a><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <h4 class="f-title">Hızlı Menü</h4>
                <ul class="f-links">
                    <li><a href="#home">Ana Sayfa</a></li>
                    <li><a href="#hakkimizda">Kurumsal</a></li>
                    <li><a href="#hizmetler">Hizmetlerimiz</a></li>
                    <li><a href="#filomuz">Araç Filomuz</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h4 class="f-title">İletişim</h4>
                <ul class="f-links">
                    <?php if(!empty($s['site_address'])): ?>
                    <li><a href="#"><i class="fas fa-map-marker-alt me-3" style="color:var(--gold); font-size:18px;"></i> <?= htmlspecialchars($s['site_address']) ?></a></li>
                    <?php endif; ?>
                    <?php if(!empty($s['site_phone'])): ?>
                    <li><a href="tel:<?= htmlspecialchars($s['site_phone']) ?>"><i class="fas fa-phone-alt me-3" style="color:var(--gold); font-size:18px;"></i> <?= htmlspecialchars($s['site_phone']) ?></a></li>
                    <?php endif; ?>
                    <?php if(!empty($s['site_email'])): ?>
                    <li><a href="mailto:<?= htmlspecialchars($s['site_email']) ?>"><i class="fas fa-envelope me-3" style="color:var(--gold); font-size:18px;"></i> <?= htmlspecialchars($s['site_email']) ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div>&copy; <?= date('Y') ?> <?= htmlspecialchars($s['site_name'] ?? 'VIP Transfer') ?>. Tüm Hakları Saklıdır.</div>
            <div>Güvenli ve Lüks Ulaşım</div>
        </div>
    </div>
</footer>

<?php if(!empty($s['whatsapp'])): ?>
<a href="https://wa.me/<?= htmlspecialchars($s['whatsapp']) ?>" class="wa-btn" target="_blank"><i class="fab fa-whatsapp"></i></a>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
AOS.init({ duration: 800, once: true, offset: 100 });

window.addEventListener('scroll', () => {
    if(window.scrollY > 50) document.getElementById('mainNav').classList.add('scrolled');
    else document.getElementById('mainNav').classList.remove('scrolled');
});

const swiper = new Swiper('.hero-slider', {
    loop: true,
    effect: 'fade',
    autoplay: { delay: 5000, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
});
</script>
</body>
</html>