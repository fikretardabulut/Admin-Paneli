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
        'status' => 'aktif'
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
        'status' => 'pasif'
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
        'status' => 'aktif'
    ],
];

if (!isset($diller[$code])) {
    echo "Geçersiz dil kodu.";
    exit;
}

$dil = $diller[$code];

?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ayarlar /</span> Dil Düzenle</h4>

    <form action="/ayarlar/dil-guncelle" method="post">
        <div class="row" id="sirketBilgileri">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header"><?= htmlspecialchars($dil['lang_name'] ?? '') ?> Dil Bilgileri</h5>
                    <div class="card-body">
                        <input type="hidden" name="lang_code" value="<?= htmlspecialchars($dil['lang_code'] ?? '') ?>" />

                        <div class="mb-3">
                            <label for="inputLangName" class="form-label">Dil Adı <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputLangName" name="lang_name"
                                value="<?= htmlspecialchars($dil['lang_name'] ?? '') ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputRegionCode" class="form-label">Bölge Kodu (ISO 3166-1) <span
                                    style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputRegionCode" name="region_code" maxlength="2"
                                value="<?= htmlspecialchars($dil['region_code'] ?? '') ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputLocale" class="form-label">Yerel Kod (Locale) <span
                                    style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputLocale" name="locale"
                                value="<?= htmlspecialchars($dil['locale'] ?? '') ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputDateFormat" class="form-label">Tarih Formatı <span
                                    style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputDateFormat" name="date_format"
                                value="<?= htmlspecialchars($dil['date_format'] ?? '') ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputTimeFormat" class="form-label">Saat Formatı <span
                                    style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputTimeFormat" name="time_format"
                                value="<?= htmlspecialchars($dil['time_format'] ?? '') ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputCurrency" class="form-label">Para Birimi <span
                                    style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputCurrency" name="currency" maxlength="3"
                                value="<?= htmlspecialchars($dil['currency'] ?? '') ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputNumberFormat" class="form-label">Sayı Formatı <span
                                    style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputNumberFormat" name="number_format"
                                value="<?= htmlspecialchars($dil['number_format'] ?? '') ?>" required />
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div> <!-- card-body bitiş -->
                </div> <!-- card bitiş -->
            </div> <!-- col bitiş -->
        </div> <!-- row bitiş -->
    </form>
</div>
