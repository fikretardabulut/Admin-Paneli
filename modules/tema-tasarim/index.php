<?php
$page_title = "Tema & Tasarım";
$route = "tema-tasarim";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$theme = $data['themeOptions'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Tema Ayarları</h5>
                    <p class="text-muted mb-0">Kullanıcıların seçebileceği temaları yönet.</p>
                </div>
                <div class="card-body">
                    <form id="themeForm" data-entity="themeOptions">
                        <div class="mb-3">
                            <label class="form-label" for="theme_active">Aktif Tema</label>
                            <select class="form-select" id="theme_active" name="activeTheme">
                                <?php foreach ($theme['allowedThemes'] as $allowed): ?>
                                    <option value="<?= htmlspecialchars($allowed); ?>" <?= $allowed === $theme['activeTheme'] ? 'selected' : ''; ?>><?= ucfirst($allowed); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">İzin Verilen Temalar</label>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($theme['allowedThemes'] as $allowed): ?>
                                    <span class="badge bg-label-primary"><?= htmlspecialchars(ucfirst($allowed)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="theme_primary">Birincil Renk</label>
                                <input type="color" class="form-control form-control-color" id="theme_primary" name="customColors[primary]" value="<?= htmlspecialchars($theme['customColors']['primary']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="theme_secondary">İkincil Renk</label>
                                <input type="color" class="form-control form-control-color" id="theme_secondary" name="customColors[secondary]" value="<?= htmlspecialchars($theme['customColors']['secondary']); ?>">
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save"></i> Değişiklikleri Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Önizleme</h5>
                    <p class="text-muted mb-0">Renk paletinin bileşenlere nasıl yansıdığını görün.</p>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3" id="themePreview">
                        <div class="p-3 rounded text-white" id="primaryPreview" style="background: <?= htmlspecialchars($theme['customColors']['primary']); ?>;">
                            <h6 class="mb-1">Başlık Örneği</h6>
                            <p class="mb-0 small">Bu bölüm birincil renginizi temsil eder.</p>
                        </div>
                        <div class="p-3 rounded" id="secondaryPreview" style="background: <?= htmlspecialchars($theme['customColors']['secondary']); ?>;">
                            <h6 class="mb-1">İkincil Alan</h6>
                            <p class="mb-0 small">Kartlar ve arka planlar için önerilen renk.</p>
                        </div>
                        <div class="border rounded p-3">
                            <p class="text-muted small mb-2">Aktif tema:</p>
                            <span class="badge bg-label-primary" id="activeThemePreview"><?= htmlspecialchars(ucfirst($theme['activeTheme'])); ?></span>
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
