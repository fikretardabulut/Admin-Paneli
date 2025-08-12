<?php
$page_title = "Yönetici Profili";
$route = "yonetici-profili";
ob_start();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ayarlar /</span> Yönetici Profili</h4>

    <!-- ANAHTAR BİLGİLERİ -->
    <form action="/ayarlar/anahtar-bilgileri-kaydet" method="post">
        <div class="row" id="anahtarBilgileri">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Anahtar Bilgileri</h5>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="https_active" type="checkbox"
                                        id="httpsActive">
                                    <label class="form-check-label" for="httpsActive">Güvenli Bağlantı (HTTPS)</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="membership_active" type="checkbox"
                                        id="membershipActive">
                                    <label class="form-check-label" for="membershipActive">Üyelik Sistemi</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="product_detail_active" type="checkbox"
                                        id="productDetailActive">
                                    <label class="form-check-label" for="productDetailActive">Ürün Detay Sayfası</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="seo_active" type="checkbox" id="seoActive">
                                    <label class="form-check-label" for="seoActive">SEO Optimizasyonu</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="payment_login_required" type="checkbox"
                                        id="paymentLoginRequired">
                                    <label class="form-check-label" for="paymentLoginRequired">Ödeme İçin Giriş
                                        Zorunlu</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="single_file_no_detail" type="checkbox"
                                        id="singleFileNoDetail">
                                    <label class="form-check-label" for="singleFileNoDetail">Tek Dosyada Detay Sayfası
                                        Gizle</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="phone_in_header" type="checkbox"
                                        id="phoneInHeader">
                                    <label class="form-check-label" for="phoneInHeader">Telefon Üst Bantta
                                        Göster</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="google_translate" type="checkbox"
                                        id="googleTranslate">
                                    <label class="form-check-label" for="googleTranslate">Google Translate
                                        Desteği</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="fish_icon_inactive_detail" type="checkbox"
                                        id="fishIconInactiveDetail">
                                    <label class="form-check-label" for="fishIconInactiveDetail">Detay Sayfası Pasifse
                                        Balık Göster</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="email_in_header" type="checkbox"
                                        id="emailInHeader">
                                    <label class="form-check-label" for="emailInHeader">E-posta Üst Bantta
                                        Göster</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="reference_no_image" type="checkbox"
                                        id="referenceNoImage">
                                    <label class="form-check-label" for="referenceNoImage">Referanslar Resimsiz</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="product_description_expandable"
                                        type="checkbox" id="productDescriptionExpandable">
                                    <label class="form-check-label" for="productDescriptionExpandable">Ürün Açıklaması
                                        Devam Edebilir</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="product_category_hide_menu_footer"
                                        type="checkbox" id="productCategoryHideMenuFooter">
                                    <label class="form-check-label" for="productCategoryHideMenuFooter">Ürün Kategorisi
                                        Menü/Footer'da Gizle</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="team_detail_active" type="checkbox"
                                        id="teamDetailActive">
                                    <label class="form-check-label" for="teamDetailActive">Ekip Üyesi Detay
                                        Sayfası</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="contact_form_active" type="checkbox"
                                        id="contactFormActive">
                                    <label class="form-check-label" for="contactFormActive">İletişim Formu</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="search_page_active" type="checkbox"
                                        id="searchPageActive">
                                    <label class="form-check-label" for="searchPageActive">Arama Sayfası</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="cookie_consent_active" type="checkbox"
                                        id="cookieConsentActive">
                                    <label class="form-check-label" for="cookieConsentActive">Çerez Onayı</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="contact_form_footer_active" type="checkbox"
                                        id="contactFormFooterActive">
                                    <label class="form-check-label" for="contactFormFooterActive">Alt Kısım İletişim
                                        Formu</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- MENÜ GÖRÜNÜMÜ -->
    <form action="/ayarlar/menu-gorunumu-kaydet" method="post">
        <div class="row" id="menuGorunumu">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Menü Görünümü</h5>
                    <div class="card-body">

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_membership" type="checkbox"
                                        id="menuMembership">
                                    <label class="form-check-label" for="menuMembership">Üyelik Yönetimi</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_product_category" type="checkbox"
                                        id="menuProductCategory">
                                    <label class="form-check-label" for="menuProductCategory">Ürün Kategorileri</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_reference_category" type="checkbox"
                                        id="menuReferenceCategory">
                                    <label class="form-check-label" for="menuReferenceCategory">Referans
                                        Kategorileri</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_products" type="checkbox"
                                        id="menuProducts">
                                    <label class="form-check-label" for="menuProducts">Ürünler</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_references" type="checkbox"
                                        id="menuReferences">
                                    <label class="form-check-label" for="menuReferences">Referanslar</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_payment" type="checkbox"
                                        id="menuPayment">
                                    <label class="form-check-label" for="menuPayment">Ödeme Sistemi</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_news" type="checkbox" id="menuNews">
                                    <label class="form-check-label" for="menuNews">Haberler</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_team" type="checkbox" id="menuTeam">
                                    <label class="form-check-label" for="menuTeam">Ekip</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_nav" type="checkbox" id="menuNav">
                                    <label class="form-check-label" for="menuNav">Menü Yönetimi</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_announcements" type="checkbox"
                                        id="menuAnnouncements">
                                    <label class="form-check-label" for="menuAnnouncements">Duyurular</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_keywords" type="checkbox"
                                        id="menuKeywords">
                                    <label class="form-check-label" for="menuKeywords">Anahtar Kelimeler</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_services" type="checkbox"
                                        id="menuServices">
                                    <label class="form-check-label" for="menuServices">Hizmetler</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_slider" type="checkbox" id="menuSlider">
                                    <label class="form-check-label" for="menuSlider">Slider Yönetimi</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_visitors" type="checkbox"
                                        id="menuVisitors">
                                    <label class="form-check-label" for="menuVisitors">Ziyaretçi Yönetimi</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" name="menu_catalog" type="checkbox"
                                        id="menuCatalog">
                                    <label class="form-check-label" for="menuCatalog">Katalog</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- GENEL BİLGİLER -->
    <form action="/ayarlar/genel-bilgiler-kaydet" method="post" enctype="multipart/form-data">
        <div class="row" id="genelBilgiler">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Genel Bilgiler</h5>
                    <div class="card-body">

                        <!-- Site Başlığı -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="siteTitle" class="form-label">Site Başlığı <span
                                        style="color:red;">*</span></label>
                                <input type="text" class="form-control" name="site_title" id="siteTitle"
                                    placeholder="Örn: Şirket Adı" required>
                                <div class="form-text">Tarayıcı başlığında ve sistemde görüntülenecek ana başlık.</div>
                            </div>
                        </div>

                        <!-- Favicon -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="faviconFile" class="form-label">Favicon</label>
                                <input class="form-control" type="file" name="favicon" id="faviconFile"
                                    accept=".ico,.png">
                                <div class="form-text">16x16 veya 32x32 boyutlarında favicon yükleyin.</div>
                            </div>
                        </div>

                        <!-- Meta Keyword -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="metaKeywords" class="form-label">Meta Anahtar Kelimeler <span
                                        style="color:red;">*</span></label>
                                <input type="text" class="form-control" name="meta_keywords" id="metaKeywords"
                                    placeholder="Örn: yazılım, web tasarım" required>
                                <div class="form-text">Arama motorları için anahtar kelimeler (virgülle ayırın).</div>
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="metaDescription" class="form-label">Meta Açıklama <span
                                        style="color:red;">*</span></label>
                                <input type="text" class="form-control" name="meta_description" id="metaDescription"
                                    placeholder="Sitenizin kısa tanımı" required>
                                <div class="form-text">Arama motorlarında sitenizin altında görünen kısa açıklama.</div>
                            </div>
                        </div>

                        <!-- Paket Bilgileri -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="packageInfo" class="form-label">Paket Bilgileri</label>
                                <textarea class="form-control" name="package_info" id="packageInfo" rows="2"></textarea>
                            </div>
                        </div>

                        <!-- Sayfa Alt Bilgi -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="footerInfo" class="form-label">Sayfa Alt Bilgi</label>
                                <textarea class="form-control" name="footer_info" id="footerInfo" rows="2"></textarea>
                            </div>
                        </div>

                        <!-- Sayfa Alt Bilgi (Üst Kısım) -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="footerTopInfo" class="form-label">Sayfa Alt Bilgi (Üst Kısım)</label>
                                <textarea class="form-control" name="footer_top_info" id="footerTopInfo"
                                    rows="2"></textarea>
                            </div>
                        </div>

                        <!-- Anasayfa Haber Sayısı -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="homepageNewsCount" class="form-label">Anasayfada Gösterilecek Haber
                                    Sayısı</label>
                                <select class="form-select" name="homepage_news_count" id="homepageNewsCount">
                                    <option value="" selected disabled>Seçiniz</option>
                                    <?php for ($i = 1; $i <= 6; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- 3. Parti Özelleştirmeler -->
    <form action="/ayarlar/parti-ozellestirmeleri-kaydet" method="post" enctype="multipart/form-data">
        <div class="row" id="partiOzellestirmeler">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">3. Parti Özelleştirmeler</h5>
                    <div class="card-body">

                        <!-- Google Site Verification -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="googleSiteVerification" class="form-label">
                                    Google Site Doğrulama
                                </label>
                                <input type="text" class="form-control" name="google_site_verification"
                                    id="googleSiteVerification" placeholder="Örn: abcdef123456789">
                                <div class="form-text">Search Console doğrulama kodu.</div>
                            </div>
                        </div>

                        <!-- Google Conversion ID -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="googleConversionId" class="form-label">
                                    Google Dönüşüm ID
                                </label>
                                <input type="text" class="form-control" name="google_conversion_id"
                                    id="googleConversionId" placeholder="Örn: 1234567890">
                                <div class="form-text">Google Ads dönüşüm izleme kimliği.</div>
                            </div>
                        </div>

                        <!-- Google Analytics Tracking ID -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="googleTrackingId" class="form-label">
                                    Analytics İzleme ID
                                </label>
                                <input type="text" class="form-control" name="google_tracking_id" id="googleTrackingId"
                                    placeholder="Örn: UA-12345678-9">
                                <div class="form-text">Google Analytics izleme kimliği.</div>
                            </div>
                        </div>

                        <!-- Google Measurement ID -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="googleMeasurementId" class="form-label">
                                    Ölçüm ID (Gtag.js)
                                </label>
                                <input type="text" class="form-control" name="google_measurement_id"
                                    id="googleMeasurementId" placeholder="Örn: G-XXXXXXXXXX">
                                <div class="form-text">Universal Analytics ölçüm kimliği.</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>