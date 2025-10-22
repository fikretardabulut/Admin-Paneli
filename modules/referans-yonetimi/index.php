<?php
$page_title = "Referans Yönetimi";
$route = "referans-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$references = $data['references'];
$categories = $data['referenceCategories'];
$categoryLookup = [];
foreach ($categories as $category) {
    $categoryLookup[$category['id']] = $category['name'];
}
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Referans Yönetimi</h4>
            <p class="text-muted mb-0">Müşteri referanslarınızı düzenleyin ve vitrine çıkarın.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#referenceModal">
            <i class="bx bx-plus"></i> Referans Ekle
        </button>
    </div>

    <div class="row g-4" id="referenceGrid" data-entity="references">
        <?php foreach ($references as $reference): ?>
            <div class="col-md-6" data-id="<?= (int)$reference['id']; ?>">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($reference['company']); ?></h5>
                                <p class="text-muted mb-1">Kategori: <?= htmlspecialchars($categoryLookup[$reference['category']] ?? 'Bilinmiyor'); ?></p>
                                <a href="<?= htmlspecialchars($reference['url']); ?>" target="_blank" class="small text-primary">
                                    <?= htmlspecialchars($reference['url']); ?>
                                </a>
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary reference-edit" data-id="<?= (int)$reference['id']; ?>"><i class="bx bx-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger reference-delete" data-id="<?= (int)$reference['id']; ?>"><i class="bx bx-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <?php if ($reference['status'] === 'yayinda'): ?>
                            <span class="badge bg-label-success">Yayında</span>
                        <?php else: ?>
                            <span class="badge bg-label-secondary">Taslak</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="referenceModal" tabindex="-1" aria-labelledby="referenceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="referenceForm" data-entity="references">
                <div class="modal-header">
                    <h5 class="modal-title" id="referenceModalLabel">Referans</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="reference_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="reference_company">Firma Adı</label>
                        <input type="text" class="form-control" id="reference_company" name="company" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="reference_category">Kategori</label>
                        <select class="form-select" id="reference_category" name="category">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int)$category['id']; ?>"><?= htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="reference_url">Web Sitesi</label>
                        <input type="url" class="form-control" id="reference_url" name="url" placeholder="https://">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="reference_status">Durum</label>
                        <select class="form-select" id="reference_status" name="status">
                            <option value="yayinda">Yayında</option>
                            <option value="taslak">Taslak</option>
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
