<!DOCTYPE html>
<html
  lang="tr"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="/admin/assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <base href="/admin/">
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title><?= htmlspecialchars($page_title); ?> | CatenaSoft</title>

    <meta name="description" content="CatenaSoft yönetim paneli" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/admin/assets/img/favicon/favicon.ico" />

    <?php if ($route === 'login' || $route === 'reset-password'): ?>
      <link rel="stylesheet" href="/admin/assets/vendor/css/pages/page-auth.css" />
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="/admin/assets/vendor/fonts/boxicons.css" />

    <link
      rel="stylesheet"
      href="/admin/assets/vendor/css/core.css"
      class="template-customizer-core-css"
    />
    <link
      rel="stylesheet"
      href="/admin/assets/vendor/css/theme-default.css"
      class="template-customizer-theme-css"
    />
    <link rel="stylesheet" href="/admin/assets/css/demo.css" />
    <link rel="stylesheet" href="/admin/assets/css/search.css" />

    <link
      rel="stylesheet"
      href="/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css"
    />

    <link rel="stylesheet" href="/admin/assets/vendor/libs/apex-charts/apex-charts.css" />

    <script src="/admin/assets/vendor/js/helpers.js"></script>
    <script src="/admin/assets/js/config.js"></script>

    <?php if ($route === 'sistem-ayarlari' || $route === 'yonetici-profili'): ?>
      <script src="/admin/assets/ckeditor/ckeditor.js"></script>
    <?php endif; ?>
  </head>

  <body>
    <?php if ($route !== 'login' && $route !== 'reset-password'): ?>
      <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
          <?php include __DIR__ . "/partials/sidebar.php"; ?>

          <!-- / Menu -->

          <!-- Layout container -->
          <div class="layout-page">

            <!-- Navbar -->

            <?php include __DIR__ . "/partials/navbar.php"; ?>
    <?php endif; ?>

            <!-- / Navbar -->

            <!-- Content wrapper -->
            <div class="content-wrapper">
              <!-- Content -->

              <?= $content; ?>

              <?php if ($route !== 'login' && $route !== 'reset-password'): ?>
                <footer class="content-footer footer bg-footer-theme">
                  <div
                    class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column"
                  >
                    <div class="mb-2 mb-md-0">
                      ©
                      <script>
                        document.write(new Date().getFullYear());
                      </script>
                      , made with by
                      <a
                        href="https://catenasoft.com"
                        target="_blank"
                        class="footer-link fw-bolder"
                        >CatenaSoft Internet Hizmetleri</a
                      >
                    </div>
                  </div>
                </footer>
                <div class="content-backdrop fade"></div>
              </div>
            </div>
          </div>
          <div class="layout-overlay layout-menu-toggle"></div>
        </div>
    <?php endif; ?>

    <script src="/admin/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="/admin/assets/vendor/libs/popper/popper.js"></script>
    <script src="/admin/assets/vendor/js/bootstrap.js"></script>
    <script
      src="/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"
    ></script>
    <script src="/admin/assets/vendor/js/menu.js"></script>
    <script src="/admin/assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="/admin/assets/js/main.js"></script>
    <script src="/admin/assets/js/dashboards-analytics.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="/admin/assets/js/search.js"></script>

    <?php if ($route === 'sistem-ayarlari' || $route === 'yonetici-profili'): ?>
      <script src="/admin/assets/js/ckeditor.js"></script>
    <?php endif; ?>
  </body>
</html>
