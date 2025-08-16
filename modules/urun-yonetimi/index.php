<?php
$page_title = "Ürün Yönetimi";
$route = "urun-yonetimi";
ob_start();

$urunler = [
    [
        'id' => 1,
        'ad' => 'Gaming Laptop',
        'status' => 'aktif',
        'vitrin' => true
    ],
    [
        'id' => 2,
        'ad' => 'Akıllı Telefon',
        'status' => 'pasif',
        'vitrin' => false
    ],
    [
        'id' => 3,
        'ad' => 'Bluetooth Kulaklık',
        'status' => 'aktif',
        'vitrin' => true
    ],
];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ödeme & Ticret /</span> Ürün Yönetimi</h4>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="m-0">Ürünler</h5>
            <a href="/admin/urun-yonetimi/create" class="btn btn-outline-dark" style="font-size: 0.875rem;">
                Yeni Ürün Ekle
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Ürün Adı</th>
                        <th>Durum</th>
                        <th>Vitrin Gösterimi</th>
                        <th>Eylemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($urunler as $urun): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($urun['ad']) ?></strong></td>
                            <td>
                                <?php if ($urun['status'] === 'aktif'): ?>
                                    <span class="badge bg-label-success"><i class="bx bx-check"></i> Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-label-danger"><i class="bx bx-x"></i> Pasif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($urun['vitrin']): ?>
                                    <span class="badge bg-label-warning"><i class="bx bx-star"></i> Vitrinde</span>
                                <?php else: ?>
                                    <span class="badge bg-label-secondary">Yok</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item"
                                           href="urun-yonetimi/edit/<?= urlencode($urun['id']) ?>">
                                            <i class="bx bx-edit-alt me-1"></i> Düzenle
                                        </a>
                                        <a class="dropdown-item"
                                           href="urun-yonetimi/gallery/<?= urlencode($urun['id']) ?>">
                                            <i class="bx bx-images me-1"></i> Galeri
                                        </a>
                                        <a class="dropdown-item"
                                           href="urun-durum/<?= urlencode($urun['id']) ?>">
                                            <i class="bx bx-refresh me-1"></i> Durumu Değiştir
                                        </a>
                                        <a class="dropdown-item"
                                           href="urun-vitrin/<?= urlencode($urun['id']) ?>">
                                            <i class="bx bx-star me-1"></i> Vitrin Değiştir
                                        </a>
                                        <a class="dropdown-item"
                                           href="urun-sil/<?= urlencode($urun['id']) ?>">
                                            <i class="bx bx-trash me-1"></i> Sil
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
