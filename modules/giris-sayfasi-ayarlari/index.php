<?php
$page_title = "Giriş Sayfası Ayarları";
$route = "giris-sayfasi-ayarlari";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$settings = $data['loginSettings'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Giriş Ekranı Metinleri</h5>
                        <p class="text-muted mb-0">Kullanıcılarınıza ilk bakışta görünmesini istediğiniz mesajları kişiselleştirin.</p>
                    </div>
                </div>
                <div class="card-body">
                    <form id="loginSettingsForm" data-entity="loginSettings">
                        <div class="mb-3">
                            <label class="form-label" for="login_welcome_title">Karşılama Başlığı</label>
                            <input type="text" class="form-control" id="login_welcome_title" name="welcomeTitle" value="<?= htmlspecialchars($settings['welcomeTitle']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="login_welcome_subtitle">Alt Başlık</label>
                            <textarea class="form-control" id="login_welcome_subtitle" rows="3" name="welcomeSubtitle"><?= htmlspecialchars($settings['welcomeSubtitle']); ?></textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="login_background_type">Arka Plan Tipi</label>
                                <select class="form-select" id="login_background_type" name="backgroundType">
                                    <option value="video" <?= $settings['backgroundType'] === 'video' ? 'selected' : ''; ?>>Video</option>
                                    <option value="gorsel" <?= $settings['backgroundType'] === 'gorsel' ? 'selected' : ''; ?>>Görsel</option>
                                    <option value="renk" <?= $settings['backgroundType'] === 'renk' ? 'selected' : ''; ?>>Renk Geçişi</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="login_cta_text">CTA Buton Metni</label>
                                <input type="text" class="form-control" id="login_cta_text" name="ctaText" value="<?= htmlspecialchars($settings['ctaText']); ?>">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label" for="login_cta_url">CTA URL</label>
                            <input type="url" class="form-control" id="login_cta_url" name="ctaUrl" value="<?= htmlspecialchars($settings['ctaUrl']); ?>">
                        </div>
                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save"></i> Ayarları Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Canlı Önizleme</h5>
                        <p class="text-muted mb-0">Kullanıcılarınıza nasıl görüneceğini anlık görün.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="border rounded p-4 bg-label-secondary bg-opacity-10" id="loginPreview">
                        <p class="text-uppercase text-muted small mb-2">Giriş Sayfası</p>
                        <h4 id="previewTitle" class="mb-2"><?= htmlspecialchars($settings['welcomeTitle']); ?></h4>
                        <p id="previewSubtitle" class="text-muted mb-4"><?= htmlspecialchars($settings['welcomeSubtitle']); ?></p>
                        <a href="<?= htmlspecialchars($settings['ctaUrl']); ?>" class="btn btn-primary" id="previewCta"><?= htmlspecialchars($settings['ctaText']); ?></a>
                        <div class="mt-4 small text-muted">
                            Arka plan tipi: <span id="previewBackground" class="fw-medium text-dark"><?= htmlspecialchars($settings['backgroundType']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
return $content;
