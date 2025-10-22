<?php
$page_title = "Menü Düzenleyici";
$route = "menu-duzenleyici";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$menus = $data['menus'];

$menuTree = [];
foreach ($menus as $item) {
    $parentId = $item['parentId'];
    if ($parentId === null) {
        $menuTree[$item['id']] = $item + ['children' => []];
    }
}
foreach ($menus as $item) {
    if ($item['parentId'] !== null && isset($menuTree[$item['parentId']])) {
        $menuTree[$item['parentId']]['children'][] = $item;
    }
}
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Mevcut Menü</h5>
                        <p class="text-muted mb-0">Sürükle-bırak ile yeniden sıralama yakında burada olacak.</p>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group" id="menuList" data-entity="menus">
                        <?php foreach ($menuTree as $menu): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start" data-id="<?= (int)$menu['id']; ?>">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold"><?= htmlspecialchars($menu['label']); ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($menu['url']); ?> • <?= htmlspecialchars($menu['type']); ?></small>
                                    <?php if (!empty($menu['children'])): ?>
                                        <ul class="list-unstyled mt-2 ps-3 border-start">
                                            <?php foreach ($menu['children'] as $child): ?>
                                                <li class="d-flex justify-content-between align-items-center mb-2" data-id="<?= (int)$child['id']; ?>">
                                                    <div>
                                                        <span class="fw-medium"><?= htmlspecialchars($child['label']); ?></span>
                                                        <small class="text-muted d-block"><?= htmlspecialchars($child['url']); ?></small>
                                                    </div>
                                                    <div class="btn-group">
                                                        <button class="btn btn-sm btn-outline-secondary menu-edit" data-id="<?= (int)$child['id']; ?>"><i class="bx bx-edit"></i></button>
                                                        <button class="btn btn-sm btn-outline-danger menu-delete" data-id="<?= (int)$child['id']; ?>"><i class="bx bx-trash"></i></button>
                                                    </div>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                                <div class="btn-group ms-3">
                                    <button class="btn btn-sm btn-outline-secondary menu-edit" data-id="<?= (int)$menu['id']; ?>"><i class="bx bx-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger menu-delete" data-id="<?= (int)$menu['id']; ?>"><i class="bx bx-trash"></i></button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Menü Öğesi Ekle/Düzenle</h5>
                    <p class="text-muted mb-0">Menü öğelerini ana menüye veya alt menü olarak ekleyin.</p>
                </div>
                <div class="card-body">
                    <form id="menuForm" data-entity="menus">
                        <input type="hidden" id="menu_id" name="id">
                        <div class="mb-3">
                            <label class="form-label" for="menu_label">Menü Başlığı</label>
                            <input type="text" class="form-control" id="menu_label" name="label" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menu_url">URL</label>
                            <input type="text" class="form-control" id="menu_url" name="url" placeholder="/hakkimizda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menu_type">Tür</label>
                            <select class="form-select" id="menu_type" name="type">
                                <option value="sayfa">Sayfa</option>
                                <option value="baglanti">Harici Bağlantı</option>
                                <option value="etiket">Etiket</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menu_parent">Üst Menü</label>
                            <select class="form-select" id="menu_parent" name="parentId">
                                <option value="">Ana Menü</option>
                                <?php foreach ($menus as $item): ?>
                                    <option value="<?= (int)$item['id']; ?>"><?= htmlspecialchars($item['label']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="menu_order">Sıra</label>
                            <input type="number" class="form-control" id="menu_order" name="order" min="1" step="1">
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-outline-secondary" id="menuReset">Temizle</button>
                            <button type="submit" class="btn btn-primary">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
return $content;
