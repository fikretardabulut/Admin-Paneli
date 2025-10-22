<?php
$page_title = "Slider Yönetimi";
$route = "slider-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$sliders = $data['sliders'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Slider Yönetimi</h4>
            <p class="text-muted mb-0">Anasayfanızdaki slider öğelerini yönetin, yeni kampanyalar ekleyin ve yayın durumlarını düzenleyin.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sliderModal">
            <i class="bx bx-plus"></i> Yeni Slider Ekle
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="sliderTable" data-entity="sliders">
                <thead class="table-light">
                    <tr>
                        <th>Başlık</th>
                        <th alt="açıklama">Alt Başlık</th>
                        <th>CTA</th>
                        <th>Durum</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sliders as $slider): ?>
                        <tr data-id="<?= (int)$slider['id']; ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar flex-shrink-0">
                                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-image"></i></span>
                                    </span>
                                    <div>
                                        <strong><?= htmlspecialchars($slider['title']); ?></strong>
                                        <div class="text-muted small"><?= htmlspecialchars($slider['background']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($slider['subtitle']); ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge bg-label-info mb-1"><?= htmlspecialchars($slider['ctaText']); ?></span>
                                    <small class="text-muted"><?= htmlspecialchars($slider['ctaUrl']); ?></small>
                                </div>
                            </td>
                            <td>
                                <?php if ($slider['status'] === 'aktif'): ?>
                                    <span class="badge bg-label-success"><i class="bx bx-check"></i> Yayında</span>
                                <?php elseif ($slider['status'] === 'taslak'): ?>
                                    <span class="badge bg-label-secondary"><i class="bx bx-edit"></i> Taslak</span>
                                <?php else: ?>
                                    <span class="badge bg-label-warning"><i class="bx bx-timer"></i> Planlandı</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary slider-edit" data-id="<?= (int)$slider['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger slider-delete" data-id="<?= (int)$slider['id']; ?>">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="sliderModal" tabindex="-1" aria-labelledby="sliderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form id="sliderForm" data-entity="sliders">
                <div class="modal-header">
                    <h5 class="modal-title" id="sliderModalLabel">Slider Öğesi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="slider_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="slider_title">Başlık</label>
                            <input type="text" class="form-control" id="slider_title" name="title" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="slider_status">Durum</label>
                            <select class="form-select" id="slider_status" name="status">
                                <option value="aktif">Yayında</option>
                                <option value="taslak">Taslak</option>
                                <option value="planli">Planlandı</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label" for="slider_subtitle">Alt Başlık</label>
                            <textarea class="form-control" id="slider_subtitle" name="subtitle" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="slider_cta_text">CTA Metni</label>
                            <input type="text" class="form-control" id="slider_cta_text" name="ctaText">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="slider_cta_url">CTA URL</label>
                            <input type="url" class="form-control" id="slider_cta_url" name="ctaUrl">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label" for="slider_background">Arka Plan Görseli</label>
                            <input type="text" class="form-control" id="slider_background" name="background" placeholder="/admin/assets/img/slider/slider-1.jpg">
                            <div class="form-text">Mevcut görsel yolunu ya da yeni bir URL girin.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kapat</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
return $content;
