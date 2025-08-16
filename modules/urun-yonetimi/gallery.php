<?php
$page_title = "Ürün Galerisi";
$route = "urun-galeri";

// URL'den product_id çekelim (senin route yapına göre değişebilir)
$productId = 0;
if (preg_match('/\/(\d+)(?:\/)?$/', $_SERVER['REQUEST_URI'], $matches)) {
    $productId = intval($matches[1]);
}

// Görsellerin bulunduğu dizin
$uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/admin/assets/img/uploads/products/{$productId}";

// Mevcut görselleri listele
$mevcut_gorseller = [];
if ($productId > 0 && is_dir($uploadDir)) {
    $files = glob($uploadDir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
    foreach ($files as $file) {
        // Web yolu oluştur
        $webPath = "/admin/assets/img/uploads/products/{$productId}/" . basename($file);
        $mevcut_gorseller[] = $webPath;
    }
}
?>


<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ürün Yönetimi /</span> Galeri</h4>

    <div class="card">
        <h5 class="card-header">Ürün Görselleri</h5>
        <div class="card-body">

            <!-- Yükleme Alanı -->
            <div class="border rounded p-4 text-center mb-4" style="border: 2px dashed #ccc; background: #f9f9f9;"
                id="dropZone">
                <i class="bx bx-cloud-upload" style="font-size: 3rem; color: #888;"></i>
                <p class="mt-2 mb-1">Görselleri buraya sürükleyip bırakın</p>
                <p class="text-muted small">veya</p>
                <label for="galleryInput" class="btn btn-primary mb-0">
                    Bilgisayardan Seç
                </label>
                <input type="file" id="galleryInput" name="images[]" accept="image/*" multiple hidden>
            </div>

            <!-- Mevcut Görseller -->
            <div class="row" id="galleryList">
                <?php foreach ($mevcut_gorseller as $gorsel): ?>
                    <div class="col-md-3 col-sm-4 col-6 mb-3">
                        <div class="position-relative border rounded p-1">
                            <img src="<?= $gorsel ?>" class="img-fluid rounded">
                            <button type="button"
                                class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 deleteImageBtn"
                                data-src="<?= $gorsel ?>">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const galleryInput = document.getElementById('galleryInput');

    // URL'den product_id alma
    function getProductIdFromUrl() {
        let match = window.location.href.match(/\/(\d+)(?:\/)?$/);
        return match ? match[1] : null;
    }

    let productId = getProductIdFromUrl();
    console.log("JS tarafında Product ID:", productId);

    // Sürükle bırak stilleri
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.background = '#eef6ff';
        dropZone.style.borderColor = '#007bff';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.background = '#f9f9f9';
        dropZone.style.borderColor = '#ccc';
    });

    // Drop ile yükleme
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.background = '#f9f9f9';
        dropZone.style.borderColor = '#ccc';
        uploadFiles(e.dataTransfer.files);
    });

    // Input ile yükleme
    galleryInput.addEventListener('change', (e) => {
        uploadFiles(e.target.files);
    });

    // AJAX ile dosya yükleme
    function uploadFiles(files) {
        if (!productId) {
            alert("Ürün ID bulunamadı!");
            return;
        }

        let formData = new FormData();
        for (let i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }
        formData.append('product_id', productId);

        $.ajax({
            url: '../admin/backend/gallery-upload.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json', // JSON olarak bekliyoruz
            success: function (data) {
                console.log("Sunucu yanıtı:", data);
                if (data.status === 'success') {
                    data.files.forEach(src => {
                        $('#galleryList').append(`
                        <div class="col-md-3 col-sm-4 col-6 mb-3">
                            <div class="position-relative border rounded p-1">
                                <img src="${src}" class="img-fluid rounded">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 deleteImageBtn" data-src="${src}">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </div>
                        </div>
                    `);
                    });
                } else {
                    alert(data.message || 'Yükleme başarısız!');
                }
            },
            error: function (xhr) {
                console.error("Hata:", xhr.responseText);
                alert('Dosya yüklenirken hata oluştu!');
            }
        });
    }


    // Görsel silme
    $(document).on('click', '.deleteImageBtn', function () {
        if (!confirm('Bu görseli silmek istiyor musunuz?')) return;
        let btn = $(this);
        $.ajax({
            url: '../admin/backend/gallery-delete.php',
            type: 'POST',
            data: { src: btn.data('src') },
            dataType: 'json',
            success: function (data) {
                if (data.status === 'success') {
                    btn.closest('.col-md-3').remove();
                } else {
                    alert(data.message || 'Silme işlemi başarısız!');
                }
            },
            error: function (xhr) {
                console.error("Hata:", xhr.responseText);
                alert('Sunucudan beklenmeyen yanıt!');
            }
        });
    });
</script>