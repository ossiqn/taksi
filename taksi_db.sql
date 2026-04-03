CREATE DATABASE IF NOT EXISTS taksi_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taksi_db;

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    icon VARCHAR(10) DEFAULT '🚖',
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price VARCHAR(50),
    is_active TINYINT DEFAULT 1,
    sort_order INT DEFAULT 0
);

CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image_url VARCHAR(255),
    capacity VARCHAR(20),
    luggage VARCHAR(20),
    features TEXT,
    price_per_km VARCHAR(50),
    is_active TINYINT DEFAULT 1,
    sort_order INT DEFAULT 0
);

INSERT INTO settings (key_name, value) VALUES
('site_name',        'İkon Taksi'),
('site_phone',       '0850 XXX XX XX'),
('site_phone2',      '0532 XXX XX XX'),
('site_address',     'İstanbul, Türkiye'),
('site_email',       'info@ikontaksi.com.tr'),
('hero_title',       'Güvenli ve Konforlu'),
('hero_title2',      'Taksi Hizmeti'),
('hero_desc',        '7/24 kesintisiz hizmet, profesyonel sürücüler ve konforlu araçlarla güvenli yolculuk garantisi.'),
('hero_btn1',        'Hemen Ara'),
('hero_btn2',        'Rezervasyon Yap'),
('about_title',      'Hakkımızda'),
('about_desc',       '10 yılı aşkın deneyimimizle İstanbul\'un en güvenilir taksi hizmetini sunuyoruz. Profesyonel sürücü kadromuz ve modern araç filomuzla her zaman yanınızdayız.'),
('about_stat1_num',  '10+'),
('about_stat1_label','Yıllık Deneyim'),
('about_stat2_num',  '50+'),
('about_stat2_label','Araç Filosu'),
('about_stat3_num',  '100K+'),
('about_stat3_label','Mutlu Yolcu'),
('about_stat4_num',  '7/24'),
('about_stat4_label','Kesintisiz Hizmet'),
('primary_color',    '#f5a623'),
('secondary_color',  '#1a1a2e'),
('footer_desc',      'Güvenli, konforlu ve ekonomik taksi hizmetleriyle İstanbul genelinde 7/24 hizmetinizdeyiz.'),
('whatsapp',         '905320000000'),
('instagram',        'https://instagram.com/'),
('facebook',         'https://facebook.com/'),
('twitter',          'https://twitter.com/'),
('map_embed',        ''),
('meta_desc',        'İstanbul güvenilir taksi hizmeti. 7/24 şehiriçi, şehirlerarası ve havalimanı transferi.');

INSERT INTO services (icon, title, description, price, sort_order) VALUES
('✈️', 'Havalimanı Transferi', 'İstanbul Havalimanı ve Sabiha Gökçen\'e konforlu ve zamanında transfer hizmeti.', 'Fiyat Sor', 1),
('🏙️', 'Şehiriçi Transfer',   'İstanbul içi tüm noktalara hızlı ve güvenli ulaşım.',                             'Fiyat Sor', 2),
('🛣️', 'Şehirlerarası',       'Tüm Türkiye genelinde şehirlerarası güvenli yolculuk.',                           'Fiyat Sor', 3),
('🎰', 'VIP Transfer',         'Özel araçlarımızla konforlu ve prestijli VIP transfer hizmeti.',                  'Fiyat Sor', 4),
('💍', 'Düğün Transferi',      'Özel günlerinizde şık ve konforlu düğün transfer hizmeti.',                       'Fiyat Sor', 5),
('🏥', 'Hastane Transferi',    '7/24 hastane ve klinik transferi için güvenilir hizmet.',                          'Fiyat Sor', 6);

INSERT INTO vehicles (name, image_url, capacity, luggage, features, price_per_km, sort_order) VALUES
('Ekonomi Sedan',   '', '4 Kişi', '2 Bavul', 'Klima,Müzik,Şarj Noktası',                         'Ekonomik Tarife', 1),
('Konfor Sedan',    '', '4 Kişi', '3 Bavul', 'Klima,Deri Koltuk,Müzik,Şarj Noktası,Wi-Fi',       'Standart Tarife', 2),
('VIP Minivan',     '', '7 Kişi', '5 Bavul', 'Klima,Deri Koltuk,TV,Minibar,Wi-Fi,Şarj Noktası',  'VIP Tarife',      3);