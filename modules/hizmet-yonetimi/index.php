<?php
$page_title = "Hizmet Yönetimi";
$route = "hizmet-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$services = $data['services'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Hizmet Yönetimi</h4>
            <p class="text-muted mb-0">Sunulan hizmetleri güncelleyin ve aktif/pasif durumlarını yönetin.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#serviceModal">
            <i class="bx bx-plus"></i> Hizmet Ekle
        </button>
    </div>

    <div class="row g-3" id="serviceGrid" data-entity="services">
        <?php foreach ($services as $service): ?>
            <div class="col-md-4" data-id="<?= (int)$service['id']; ?>">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <span class="badge bg-label-primary mb-2"><i class="<?= htmlspecialchars($service['icon']); ?>"></i></span>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($service['name']); ?></h5>
                                <p class="text-muted small mb-0">Durum: <?= htmlspecialchars(ucfirst($service['status'])); ?></p>
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary service-edit" data-id="<?= (int)$service['id']; ?>"><i class="bx bx-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger service-delete" data-id="<?= (int)$service['id']; ?>"><i class="bx bx-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <?php if ($service['status'] === 'aktif'): ?>
                            <span class="badge bg-label-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-label-secondary">Pasif</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="serviceForm" data-entity="services">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalLabel">Hizmet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="service_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="service_name">Hizmet Adı</label>
                        <input type="text" class="form-control" id="service_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="service_icon">İkon</label>
                        <input type="text" class="form-control" id="service_icon" name="icon" placeholder="Ör: bx bx-line-chart">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="service_status">Durum</label>
                        <select class="form-select" id="service_status" name="status">
                            <option value="aktif">Aktif</option>
                            <option value="pasif">Pasif</option>
                        </select>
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
