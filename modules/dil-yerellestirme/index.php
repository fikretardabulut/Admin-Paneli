<?php
$page_title = "Dil & Yerelleştirme";
$route = "dil-yerellestirme";
ob_start();
?>

<?php
$diller = [
    ['lang_name' => 'Türkçe', 'lang_code' => 'tr', 'region_code' => 'TR', 'locale' => 'tr-TR', 'date_format' => 'dd.MM.yyyy', 'time_format' => 'HH:mm', 'currency' => 'TRY', 'number_format' => '1.234,56', 'status' => 'aktif'],
    ['lang_name' => 'Almanca', 'lang_code' => 'de', 'region_code' => 'DE', 'locale' => 'de-DE', 'date_format' => 'dd.MM.yyyy', 'time_format' => 'HH:mm', 'currency' => 'EUR', 'number_format' => '1.234,56', 'status' => 'pasif'],
    ['lang_name' => 'İngilizce', 'lang_code' => 'en', 'region_code' => 'US', 'locale' => 'en-US', 'date_format' => 'MM/dd/yyyy', 'time_format' => 'hh:mm a', 'currency' => 'USD', 'number_format' => '1,234.56', 'status' => 'aktif'],
];
?>


<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ayarlar /</span> Dil & Yerelleştirme</h4>

    <!-- ANAHTAR BİLGİLERİ -->
    <form action="/ayarlar/anahtar-bilgileri-kaydet" method="post">
        <div class="row" id="anahtarBilgileri">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Dil Yönetimi</h5>
                        <a href="/admin/dil-yerellestirme/create" class="btn btn-outline-dark"
                            style="font-size: 0.875rem;">
                            Yeni Dil Ekle
                        </a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Dil</th>
                                    <th>Durum</th>
                                    <th>Eylemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($diller as $dil): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($dil['lang_name']) ?></strong></td>
                                        <td>
                                            <?php if ($dil['status'] === 'aktif'): ?>
                                                <span class="badge bg-label-success me-1">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-label-danger me-1">Pasif</span>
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
                                                        href="dil-yerellestirme/edit/<?= urlencode($dil['lang_code']) ?>"> <i
                                                        class="bx bx-edit-alt me-1"></i> Düzenle
                                                    </a>
                                                    <a class="dropdown-item" href="javascript:void(0);">
                                                        <i class="bx bx-refresh me-1"></i> Durumu Değiştir
                                                    </a>
                                                    <a class="dropdown-item" href="javascript:void(0);">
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
        </div>
    </form>
</div>