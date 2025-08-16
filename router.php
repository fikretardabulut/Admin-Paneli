<?php
$route = $_GET['route'] ?? 'kontrol-paneli';

// Dil kodunu dışarıda tutalım
$code = $_GET['code'] ?? null;
switch ($route) {
    // Dashboard
    case 'kontrol-paneli':
        $page_title = "Kontrol Paneli";
        $content_file = __DIR__ . "/modules/kontrol-paneli/index.php";
        break;

    // Ayarlar
    case 'sistem-ayarlari':
        $page_title = "Sistem Ayarları";
        $content_file = __DIR__ . "/modules/sistem-ayarlari/index.php";
        break;
    case 'yonetici-profili':
        $page_title = "Yönetici Profili";
        $content_file = __DIR__ . "/modules/yonetici-profili/index.php";
        break;
    case 'dil-yerellestirme':
        $page_title = "Dil & Yerelleştirme";
        $content_file = __DIR__ . "/modules/dil-yerellestirme/index.php";
        break;

    case 'dil-yerellestirme-edit':
        $page_title = "Dil Düzenle";
        $dil_kodu = $code; // Buradaki $code $_GET['code'] oluyor, yani .htaccess'ten gelen parametre
        $content_file = __DIR__ . "/modules/dil-yerellestirme/edit.php";
        break;

    case 'dil-yerellestirme-create':
        $page_title = "Dil Oluştur";
        $content_file = __DIR__ . "/modules/dil-yerellestirme/create.php";
        break;

    // Kullanıcı & Üyelik
    case 'kullanici-yonetimi':
        $page_title = "Kullanıcı Yönetimi";
        $content_file = __DIR__ . "/modules/kullanici-yonetimi/index.php";
        break;

    case 'kullanici-yonetimi-edit':
        $page_title = "Kullanıcı Düzenle";
        $kullanici_id = $id; // Buradaki $code $_GET['code'] oluyor, yani .htaccess'ten gelen parametre
        $content_file = __DIR__ . "/modules/kullanici-yonetimi/edit.php";
        break;

    case 'kullanici-yonetimi-create':
        $page_title = "Kullanıcı Oluştur";
        $content_file = __DIR__ . "/modules/kullanici-yonetimi/create.php";
        break;

    case 'ekip-yonetimi':
        $page_title = "Ekip Yönetimi";
        $content_file = __DIR__ . "/modules/ekip-yonetimi/index.php";
        break;

    // Ödeme & Ticaret
    case 'odeme-yonetimi':
        $page_title = "Ödeme Yönetimi";
        $content_file = __DIR__ . "/modules/odeme-yonetimi/index.php";
        break;
    case 'urun-yonetimi':
        $page_title = "Ürün Yönetimi";
        $content_file = __DIR__ . "/modules/urun-yonetimi/index.php";
        break;

    case 'urun-yonetimi-edit':
        $page_title = "Ürün Düzenle";
        $urun_id = $id; // Buradaki $code $_GET['code'] oluyor, yani .htaccess'ten gelen parametre
        $content_file = __DIR__ . "/modules/urun-yonetimi/edit.php";
        break;

    case 'urun-yonetimi-create':
        $page_title = "Ürün Oluştur";
        $content_file = __DIR__ . "/modules/urun-yonetimi/create.php";
        break;
    case 'urun-yonetimi-gallery':
        $page_title = "Ürün Galeri";
        $urun_id = $id; // Buradaki $code $_GET['code'] oluyor, yani .htaccess'ten gelen parametre
        $content_file = __DIR__ . "/modules/urun-yonetimi/gallery.php";
        break;

    case 'urun-kategorileri':
        $page_title = "Ürün Kategorileri";
        $content_file = __DIR__ . "/modules/urun-kategorileri/index.php";
        break;

    // İçerik Yönetimi
    case 'haber-yonetimi':
        $page_title = "Haber Yönetimi";
        $content_file = __DIR__ . "/modules/haber-yonetimi/index.php";
        break;
    case 'duyuru-yonetimi':
        $page_title = "Duyuru Yönetimi";
        $content_file = __DIR__ . "/modules/duyuru-yonetimi/index.php";
        break;
    case 'referans-yonetimi':
        $page_title = "Referans Yönetimi";
        $content_file = __DIR__ . "/modules/referans-yonetimi/index.php";
        break;
    case 'referans-kategorileri':
        $page_title = "Referans Kategorileri";
        $content_file = __DIR__ . "/modules/referans-kategorileri/index.php";
        break;
    case 'hizmet-yonetimi':
        $page_title = "Hizmet Yönetimi";
        $content_file = __DIR__ . "/modules/hizmet-yonetimi/index.php";
        break;

    // Tasarım & Görsel
    case 'tema-tasarim':
        $page_title = "Tema & Tasarım";
        $content_file = __DIR__ . "/modules/tema-tasarim/index.php";
        break;
    case 'giris-sayfasi-ayarlari':
        $page_title = "Giriş Sayfası Ayarları";
        $content_file = __DIR__ . "/modules/giris-sayfasi-ayarlari/index.php";
        break;
    case 'menu-duzenleyici':
        $page_title = "Menü Düzenleyici";
        $content_file = __DIR__ . "/modules/menu-duzenleyici/index.php";
        break;
    case 'slider-yonetimi':
        $page_title = "Slider Yönetimi";
        $content_file = __DIR__ . "/modules/slider-yonetimi/index.php";
        break;

    // Analiz & Araçlar
    case 'ziyaretci-analizi':
        $page_title = "Ziyaretçi Analizi";
        $content_file = __DIR__ . "/modules/ziyaretci-analizi/index.php";
        break;
    case 'zamanlayici-sayaclar':
        $page_title = "Zamanlayıcı & Sayaçlar";
        $content_file = __DIR__ . "/modules/zamanlayici-sayaclar/index.php";
        break;
    case 'seo-optimizasyon':
        $page_title = "SEO & Optimizasyon";
        $content_file = __DIR__ . "/modules/seo-optimizasyon/index.php";
        break;

    // Doküman
    case 'dokuman-yonetimi':
        $page_title = "Doküman Yönetimi";
        $content_file = __DIR__ . "/modules/dokuman-yonetimi/index.php";
        break;

    // Login
    case 'login':
        $page_title = "Giriş Yap";
        $content_file = __DIR__ . "/modules/giris-sayfasi/index.php";
        break;

    // Reset Password
    case 'reset-password':
        $page_title = "Şifre Sıfırlama";
        $content_file = __DIR__ . "/modules/sifre-sifirlama/index.php";
        break;

    // 404
    default:
        http_response_code(404);
        $page_title = "Sayfa Bulunamadı";
        $content_file = __DIR__ . "/modules/404/index.php";
        break;
}

// Aktif menü kontrolü için değişken
$current_route = $route;

ob_start();
include $content_file;
$content = ob_get_clean();