<?php
$page_title = "Kullanıcı Yönetimi";
$route = "kulllanici-yonetimi";
ob_start();
?>

<?php
$kullanicilar = [ 
    [
        'id' => 1,
        'ad' => 'Ahmet Yılmaz',
        'kullanici_adi' => 'ahmety',
        'email' => 'ahmet@example.com',
        'telefon' => '+90 555 123 4567',
        'dogum_tarihi' => '1990-05-14',
        'rol' => 'admin', // admin, editor, user gibi
        'status' => 'aktif', // aktif, pasif
    ],
    [
        'id' => 2,
        'ad' => 'Mehmet Demir',
        'kullanici_adi' => 'mehmetd',
        'email' => 'mehmet@example.com',
        'telefon' => '+90 533 987 6543',
        'dogum_tarihi' => '1992-08-22',
        'rol' => 'editor',
        'status' => 'pasif',
    ],
    [
        'id' => 3,
        'ad' => 'Ayşe Kaya',
        'kullanici_adi' => 'aysek',
        'email' => 'ayse@example.com',
        'telefon' => '+90 532 456 7890',
        'dogum_tarihi' => '1995-03-18',
        'rol' => 'user',
        'status' => 'aktif',
    ],
];
?>



<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kullanıcı & Üyelik /</span> Kullanıcı Yönetimi</h4>

    <!-- Kullanıcı BİLGİLERİ -->
    <form action="/ayarlar/kullanici-bilgileri-kaydet" method="post">
        <div class="row" id="kullaniciBilgileri">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Kullanıcı Yönetimi</h5>
                        <a href="/admin/kullanici-yonetimi/create" class="btn btn-outline-dark"
                            style="font-size: 0.875rem;">
                            Yeni Kullanıcı Ekle
                        </a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Adı Soyadı</th>
                                    <th>Durum</th>
                                    <th>Eylemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kullanicilar as $index => $kullanici): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($kullanici['ad']) ?></strong></td>
                                        <td>
                                            <?php if ($kullanici['status'] === 'aktif'): ?>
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
                                                    <!-- Bilgi Modal Butonu -->
                                                    <a class="dropdown-item" href="javascript:void(0);"
                                                        data-bs-toggle="modal" data-bs-target="#bilgiModal"
                                                        data-kullanici='<?= json_encode($kullanici, JSON_HEX_APOS | JSON_HEX_QUOT) ?>'>
                                                        <i class="bx bx-help-circle me-1"></i> Bilgi
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="kullanici-yonetimi/edit/<?= urlencode($kullanici['id']) ?>">
                                                        <i class="bx bx-edit-alt me-1"></i> Düzenle
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="kullanici-durum/<?= urlencode($kullanici['id']) ?>">
                                                        <i class="bx bx-refresh me-1"></i> Durumu Değiştir
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="kullanici-sil/<?= urlencode($kullanici['id']) ?>">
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

                    <!-- Bilgi Modal -->
                    <div class="modal fade" id="bilgiModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Kullanıcı Bilgileri</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Ad:</strong> <span id="bilgiAd"></span></p>
                                    <p><strong>Kullanıcı Adı:</strong> <span id="bilgiKullaniciAdi"></span></p>
                                    <p><strong>Email:</strong> <span id="bilgiEmail"></span></p>
                                    <p><strong>Telefon:</strong> <span id="bilgiTelefon"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            var bilgiModal = document.getElementById('bilgiModal');
                            bilgiModal.addEventListener('show.bs.modal', function (event) {
                                var button = event.relatedTarget;
                                var kullanici = JSON.parse(button.getAttribute('data-kullanici'));

                                document.getElementById('bilgiAd').textContent = kullanici.ad;
                                document.getElementById('bilgiKullaniciAdi').textContent = kullanici.kullanici_adi;
                                document.getElementById('bilgiEmail').textContent = kullanici.email;
                                document.getElementById('bilgiTelefon').textContent = kullanici.telefon;
                            });
                        });
                    </script>

                </div>
            </div>
        </div>
    </form>
</div>