<?php
$page_title = "Ürün Ekle";
$route = "urun-yonetimi-create";

// Çok dilli destek
$diller = [
    ['kod' => 'tr', 'ad' => 'Türkçe'],
    ['kod' => 'en', 'ad' => 'İngilizce'],
];

// Kategoriler
$kategoriler = [
    1 => 'Elektronik',
    2 => 'Bilgisayar',
    3 => 'Telefon',
    4 => 'Aksesuar'
];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ürün Yönetimi /</span> Ürün Ekle</h4>

    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-md-row mb-3" id="productTabs">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#tab-urun">
                        <i class="bx bx-package me-1"></i> Ürün
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tab-seo">
                        <i class="bx bx-globe me-1"></i> SEO
                    </a>
                </li>
            </ul>

            <div class="tab-content p-0">
                <!-- Ürün Tab -->
                <div class="tab-pane fade show active" id="tab-urun">
                    <div class="card mb-4">
                        <h5 class="card-header">Ürün Detay</h5>
                        <div class="card-body">
                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                                <img src="/uploads/no-image.png" alt="kapak-fotografi" class="d-block rounded"
                                    height="100" width="100" id="uploadedKapakFotografi" />
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                        <span class="d-none d-sm-block">Yeni Fotoğraf Yükle</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload" class="account-file-input" hidden
                                            accept=".jpg,.jpeg,.png" />
                                    </label>
                                    <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                        <i class="bx bx-reset d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Sıfırla</span>
                                    </button>
                                    <p class="text-muted mb-0">Sadece JPG, JPEG veya PNG formatında yükleyebilirsiniz.</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-0" />
                        <div class="card-body">
                            <form method="POST" action="/admin/urun-yonetimi/create-save.php" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Ürün Adı</label>
                                        <input class="form-control" type="text" name="urun_adi" value="" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Ürün Kodu</label>
                                        <input class="form-control" type="text" name="urun_kodu" value="" />
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Kategori</label>
                                        <select class="form-control" name="kategori">
                                            <option value="">Seçiniz</option>
                                            <?php foreach ($kategoriler as $id => $kategori): ?>
                                                <option value="<?= $id ?>"><?= $kategori ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <?php foreach ($diller as $dil): ?>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label class="form-label"><?= $dil['ad'] ?> Açıklama</label>
                                                <textarea class="form-control ckeditor" id="aciklama_<?= $dil['kod'] ?>"
                                                    name="aciklama_<?= $dil['kod'] ?>" rows="2"></textarea>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary me-2">Kaydet</button>
                                    <button type="reset" class="btn btn-outline-secondary">İptal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- SEO Tab -->
                <div class="tab-pane fade" id="tab-seo">
                    <div class="card mb-4">
                        <h5 class="card-header">SEO Bilgileri</h5>
                        <div class="card-body">
                            <form id="seoForm" method="POST" action="/admin/urun-yonetimi/seo-create-save.php">
                                <div class="mb-3">
                                    <label class="form-label">SEO Başlığı</label>
                                    <input type="text" class="form-control" id="seo_baslik" name="seo_baslik" value="">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">SEO URL</label>
                                    <input type="text" class="form-control" id="seo_url" name="seo_url" value="">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">SEO Açıklaması</label>
                                    <textarea class="form-control" id="seo_aciklama" name="seo_aciklama" rows="2"></textarea>
                                </div>

                                <!-- Google Önizleme -->
                                <div class="border p-3 mt-4" style="background: #fff;">
                                    <p id="google_title" style="color: #1a0dab; font-size: 18px;"></p>
                                    <p id="google_url" style="color: #006621;"></p>
                                    <p id="google_desc" style="color: #545454;"></p>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div><!-- tab-content -->
        </div>
    </div>
</div>

<script>
    const baseUrl = window.location.origin + '/';

    document.getElementById('seo_baslik').addEventListener('input', function () {
        document.getElementById('google_title').textContent = this.value;
        let urlSlug = this.value.toLowerCase()
            .replace(/[^a-z0-9ğüşöçıİĞÜŞÖÇ\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        document.getElementById('seo_url').value = urlSlug;
        document.getElementById('google_url').textContent = baseUrl + urlSlug;
    });

    document.getElementById('seo_url').addEventListener('input', function () {
        document.getElementById('google_url').textContent = baseUrl + this.value;
    });

    document.getElementById('seo_aciklama').addEventListener('input', function () {
        document.getElementById('google_desc').textContent = this.value;
    });

    // Resim yükleme önizleme
    document.getElementById('upload').addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('uploadedKapakFotografi').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Sıfırla butonu
    document.querySelector('.account-image-reset').addEventListener('click', function () {
        document.getElementById('uploadedKapakFotografi').src = "/uploads/no-image.png";
        document.getElementById('upload').value = '';
    });
</script>
