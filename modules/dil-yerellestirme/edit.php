<?php
$page_title = "Dil Düzenle";
$route = "dil-yerellestirme-edit";

$code = $_GET['code'] ?? null;
if (!$code) {
    echo "Dil kodu belirtilmedi.";
    exit;
}

// Örnek: Dil bilgilerini diziden çekelim (gerçekte veritabanı kullanabilirsin)
$diller = [
    'tr' => [
        'lang_name' => 'Türkçe',
        'lang_code' => 'tr',
        'region_code' => 'TR',
        'locale' => 'tr-TR',
        'date_format' => 'dd.MM.yyyy',
        'time_format' => 'HH:mm',
        'currency' => 'TRY',
        'number_format' => '1.234,56',
        'status' => 'aktif',
        'static_texts' => json_encode([
            'welcome_message' => 'Hoşgeldiniz',
            'footer_text' => 'Tüm hakları saklıdır.',
            'contact_us' => 'Bize Ulaşın'
        ], JSON_UNESCAPED_UNICODE)
    ],
    'de' => [
        'lang_name' => 'Almanca',
        'lang_code' => 'de',
        'region_code' => 'DE',
        'locale' => 'de-DE',
        'date_format' => 'dd.MM.yyyy',
        'time_format' => 'HH:mm',
        'currency' => 'EUR',
        'number_format' => '1.234,56',
        'status' => 'pasif',
        'static_texts' => json_encode([
            'welcome_message' => 'Willkommen',
            'footer_text' => 'Alle Rechte vorbehalten.',
            'contact_us' => 'Kontakt'
        ], JSON_UNESCAPED_UNICODE)
    ],
    'en' => [
        'lang_name' => 'İngilizce',
        'lang_code' => 'en',
        'region_code' => 'US',
        'locale' => 'en-US',
        'date_format' => 'MM/dd/yyyy',
        'time_format' => 'hh:mm a',
        'currency' => 'USD',
        'number_format' => '1,234.56',
        'status' => 'aktif',
        'static_texts' => json_encode([
            'welcome_message' => 'Welcome',
            'footer_text' => 'All rights reserved.',
            'contact_us' => 'Contact Us'
        ], JSON_UNESCAPED_UNICODE)
    ],
];

if (!isset($diller[$code])) {
    echo "Geçersiz dil kodu.";
    exit;
}
$staticTexts = json_decode($dil['static_texts'], true) ?? [];

$dil = $diller[$code];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ayarlar /</span> Dil Düzenle</h4>

    <!-- FORM 1: Dil Bilgileri -->
    <form action="/ayarlar/dil-bilgileri-guncelle" method="post" class="mb-4">
        <input type="hidden" name="lang_code" value="<?= htmlspecialchars($dil['lang_code']) ?>">

        <div class="card mb-4">
            <h5 class="card-header"><?= htmlspecialchars($dil['lang_name']) ?> Dil Bilgileri</h5>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Dil Adı</label>
                    <input type="text" class="form-control" name="lang_name"
                        value="<?= htmlspecialchars($dil['lang_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bölge Kodu</label>
                    <input type="text" class="form-control" name="region_code"
                        value="<?= htmlspecialchars($dil['region_code']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Yerel Kod (Locale)</label>
                    <input type="text" class="form-control" name="locale"
                        value="<?= htmlspecialchars($dil['locale']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarih Formatı</label>
                    <input type="text" class="form-control" name="date_format"
                        value="<?= htmlspecialchars($dil['date_format']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Saat Formatı</label>
                    <input type="text" class="form-control" name="time_format"
                        value="<?= htmlspecialchars($dil['time_format']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Para Birimi</label>
                    <input type="text" class="form-control" name="currency"
                        value="<?= htmlspecialchars($dil['currency']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sayı Formatı</label>
                    <input type="text" class="form-control" name="number_format"
                        value="<?= htmlspecialchars($dil['number_format']) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </div>
    </form>

    <!-- FORM 2: Statik Metinler -->
    <form action="/ayarlar/dil-metinleri-guncelle" method="post">
        <input type="hidden" name="lang_code" value="<?= htmlspecialchars($dil['lang_code']) ?>">

        <div class="card mb-4">
            <h5 class="card-header">Statik Metinler</h5>
            <div class="card-body">
                <div id="staticTextsContainer">
                    <?php foreach ($staticTexts as $key => $value): ?>
                        <div class="row mb-2">
                            <div class="col-md-5">
                                <input type="text" name="static_keys[]" class="form-control" placeholder="Anahtar"
                                    value="<?= htmlspecialchars($key) ?>">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="static_values[]" class="form-control" placeholder="Değer"
                                    value="<?= htmlspecialchars($value) ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger removeRow">Sil</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex gap-2 mb-3">
                    <button type="button" id="addStaticText" class="btn btn-secondary">Yeni Satır Ekle</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('addStaticText').addEventListener('click', function () {
        const container = document.getElementById('staticTextsContainer');
        const newRow = document.createElement('div');
        newRow.classList.add('row', 'mb-2');
        newRow.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="static_keys[]" class="form-control" placeholder="Anahtar">
        </div>
        <div class="col-md-5">
            <input type="text" name="static_values[]" class="form-control" placeholder="Değer">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger removeRow">Sil</button>
        </div>
    `;
        container.appendChild(newRow);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('removeRow')) {
            e.target.closest('.row').remove();
        }
    });
</script>