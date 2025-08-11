<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="kontrol-paneli" class="app-brand-link">
            <span class="app-brand-text card-title text-primary brand-logo-text">
                CatenaSoft
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item <?php echo ($route === 'kontrol-paneli') ? 'active' : ''; ?>">
            <a href="kontrol-paneli" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div data-i18n="Dashboard">Panel Ana Ekranı</div>
            </a>
        </li>

        <!-- Ayarlar -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Ayarlar</span>
        </li>
        <li class="menu-item <?php echo ($route === 'sistem-ayarlari') ? 'active' : ''; ?>">
            <a href="sistem-ayarlari" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div>Sistem Ayarları</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'yonetici-profili') ? 'active' : ''; ?>">
            <a href="yonetici-profili" class="menu-link">
                <i class="menu-icon tf-icons bx bx-crown"></i>
                <div>Yönetici Profili</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'dil-yerellestirme') ? 'active' : ''; ?>">
            <a href="dil-yerellestirme" class="menu-link">
                <i class="menu-icon tf-icons bx bx-globe"></i>
                <div>Dil & Yerelleştirme</div>
            </a>
        </li>

        <!-- Kullanıcı ve Üyelik -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Kullanıcı & Üyelik</span>
        </li>
        <li class="menu-item <?php echo ($route === 'kullanici-yonetimi') ? 'active' : ''; ?>">
            <a href="kullanici-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Kullanıcı Yönetimi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'ekip-yonetimi') ? 'active' : ''; ?>">
            <a href="ekip-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Ekip Yönetimi</div>
            </a>
        </li>

        <!-- Ödeme ve Ticaret -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Ödeme & Ticaret</span>
        </li>
        <li class="menu-item <?php echo ($route === 'odeme-yonetimi') ? 'active' : ''; ?>">
            <a href="odeme-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-credit-card"></i>
                <div>Ödeme Yönetimi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'urun-yonetimi') ? 'active' : ''; ?>">
            <a href="urun-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-package"></i>
                <div>Ürün Yönetimi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'urun-kategorileri') ? 'active' : ''; ?>">
            <a href="urun-kategorileri" class="menu-link">
                <i class="menu-icon tf-icons bx bx-category"></i>
                <div>Ürün Kategorileri</div>
            </a>
        </li>

        <!-- İçerik Yönetimi -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">İçerik Yönetimi</span>
        </li>
        <li class="menu-item <?php echo ($route === 'haber-yonetimi') ? 'active' : ''; ?>">
            <a href="haber-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div>Haber Yönetimi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'duyuru-yonetimi') ? 'active' : ''; ?>">
            <a href="duyuru-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell"></i>
                <div>Duyuru Yönetimi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'referans-yonetimi') ? 'active' : ''; ?>">
            <a href="referans-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-link"></i>
                <div>Referans Yönetimi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'referans-kategorileri') ? 'active' : ''; ?>">
            <a href="referans-kategorileri" class="menu-link">
                <i class="menu-icon tf-icons bx bx-category-alt"></i>
                <div>Referans Kategorileri</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'hizmet-yonetimi') ? 'active' : ''; ?>">
            <a href="hizmet-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-briefcase"></i>
                <div>Hizmet Yönetimi</div>
            </a>
        </li>

        <!-- Tasarım ve Görsel -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Tasarım & Görsel</span>
        </li>
        <li class="menu-item <?php echo ($route === 'tema-tasarim') ? 'active' : ''; ?>">
            <a href="tema-tasarim" class="menu-link">
                <i class="menu-icon tf-icons bx bx-paint"></i>
                <div>Tema & Tasarım</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'giris-sayfasi-ayarlari') ? 'active' : ''; ?>">
            <a href="giris-sayfasi-ayarlari" class="menu-link">
                <i class="menu-icon tf-icons bx bx-desktop"></i>
                <div>Giriş Sayfası Ayarları</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'menu-duzenleyici') ? 'active' : ''; ?>">
            <a href="menu-duzenleyici" class="menu-link">
                <i class="menu-icon tf-icons bx bx-menu"></i>
                <div>Menü Düzenleyici</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'slider-yonetimi') ? 'active' : ''; ?>">
            <a href="slider-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-carousel"></i>
                <div>Slider Yönetimi</div>
            </a>
        </li>

        <!-- Analiz ve Araçlar -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Analiz & Araçlar</span>
        </li>
        <li class="menu-item <?php echo ($route === 'ziyaretci-analizi') ? 'active' : ''; ?>">
            <a href="ziyaretci-analizi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-street-view"></i>
                <div>Ziyaretçi Analizi</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'zamanlayici-sayaclar') ? 'active' : ''; ?>">
            <a href="zamanlayici-sayaclar" class="menu-link">
                <i class="menu-icon tf-icons bx bx-timer"></i>
                <div>Zamanlayıcı & Sayaçlar</div>
            </a>
        </li>
        <li class="menu-item <?php echo ($route === 'seo-optimizasyon') ? 'active' : ''; ?>">
            <a href="seo-optimizasyon" class="menu-link">
                <i class="menu-icon tf-icons bx bx-line-chart"></i>
                <div>SEO & Optimizasyon</div>
            </a>
        </li>

        <!-- Dokümanlar -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Doküman</span>
        </li>
        <li class="menu-item <?php echo ($route === 'dokuman-yonetimi') ? 'active' : ''; ?>">
            <a href="dokuman-yonetimi" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div>Doküman Yönetimi</div>
            </a>
        </li>

    </ul>
</aside>
