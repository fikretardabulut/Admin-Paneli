<?php
$page_title = "Ürün Kategorileri";
$route = "urun-kategorileri";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$categories = $data['productCategories'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Ürün Kategorileri</h4>
            <p class="text-muted mb-0">Ürünlerinizi gruplayın, vitrinde görünürlüğünü yönetin.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productCategoryModal">
            <i class="bx bx-plus"></i> Kategori Ekle
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="productCategoryTable" data-entity="productCategories">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th>Vitrin</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr data-id="<?= (int)$category['id']; ?>">
                            <td><strong><?= htmlspecialchars($category['name']); ?></strong></td>
                            <td>
                                <?php if ($category['visible']): ?>
                                    <span class="badge bg-label-success">Görünür</span>
                                <?php else: ?>
                                    <span class="badge bg-label-secondary">Gizli</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary product-category-edit" data-id="<?= (int)$category['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger product-category-delete" data-id="<?= (int)$category['id']; ?>">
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

<div class="modal fade" id="productCategoryModal" tabindex="-1" aria-labelledby="productCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="productCategoryForm" data-entity="productCategories">
                <div class="modal-header">
                    <h5 class="modal-title" id="productCategoryModalLabel">Ürün Kategorisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="product_category_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="product_category_name">Kategori Adı</label>
                        <input type="text" class="form-control" id="product_category_name" name="name" required>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="product_category_visible" name="visible" value="1">
                        <label class="form-check-label" for="product_category_visible">Vitrinde Göster</label>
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
