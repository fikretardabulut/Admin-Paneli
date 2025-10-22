<?php
$page_title = "Referans Kategorileri";
$route = "referans-kategorileri";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$categories = $data['referenceCategories'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Referans Kategorileri</h4>
            <p class="text-muted mb-0">Referanslarınızı düzenlemek için kategoriler oluşturun.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#referenceCategoryModal">
            <i class="bx bx-plus"></i> Kategori Ekle
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="referenceCategoryTable" data-entity="referenceCategories">
                <thead class="table-light">
                    <tr>
                        <th>Kategori Adı</th>
                        <th>Slug</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr data-id="<?= (int)$category['id']; ?>">
                            <td><strong><?= htmlspecialchars($category['name']); ?></strong></td>
                            <td><code><?= htmlspecialchars($category['slug']); ?></code></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary reference-category-edit" data-id="<?= (int)$category['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger reference-category-delete" data-id="<?= (int)$category['id']; ?>">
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

<div class="modal fade" id="referenceCategoryModal" tabindex="-1" aria-labelledby="referenceCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="referenceCategoryForm" data-entity="referenceCategories">
                <div class="modal-header">
                    <h5 class="modal-title" id="referenceCategoryModalLabel">Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="reference_category_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="reference_category_name">Kategori Adı</label>
                        <input type="text" class="form-control" id="reference_category_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="reference_category_slug">Slug</label>
                        <input type="text" class="form-control" id="reference_category_slug" name="slug" placeholder="kurumsal-web">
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
