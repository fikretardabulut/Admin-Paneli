<?php
$page_title = "Kullanıcı Düzenle";
$route = "kullanici-yonetimi-edit";

$code = $_GET['code'] ?? null;
if (!$code) {
    echo "Kullanıcı kodu belirtilmedi.";
    exit;
}

$kullanicilar = [
    [
        'id' => 1,
        'ad' => 'Ahmet Yılmaz',
        'kullanici_adi' => 'ahmety',
        'email' => 'ahmet@example.com',
        'telefon' => '+90 555 123 4567',
        'dogum_tarihi' => '1990-05-14',
        'rol' => 'admin',
        'status' => 'aktif',
        'kayit_tarihi' => '2023-02-10'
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
        'kayit_tarihi' => '2022-11-02'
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
        'kayit_tarihi' => '2024-01-20'
    ],
];

if (!isset($kullanicilar[$code])) {
    echo "Geçersiz kullanıcı kodu.";
    exit;
}

$kullanici = $kullanicilar[$code];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kullanıcılar /</span> Kullanıcı Düzenle</h4>

    <form action="/kullanici/kullanici-bilgileri-guncelle" method="post" class="mb-4">
        <input type="hidden" name="id" value="<?= htmlspecialchars($kullanici['id']) ?>">

        <div class="card mb-4">
            <h5 class="card-header"><?= htmlspecialchars($kullanici['ad']) ?> : Kullanıcı Bilgilerini Düzenle</h5>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Adı Soyadı</label>
                    <input type="text" class="form-control" name="ad" value="<?= htmlspecialchars($kullanici['ad']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kullanıcı Adı</label>
                    <input type="text" class="form-control" name="kullanici_adi"
                        value="<?= htmlspecialchars($kullanici['kullanici_adi']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">E-posta</label>
                    <input type="email" class="form-control" name="email"
                        value="<?= htmlspecialchars($kullanici['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telefon</label>
                    <input type="text" class="form-control" name="telefon"
                        value="<?= htmlspecialchars($kullanici['telefon']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Doğum Tarihi</label>
                    <input type="date" class="form-control" name="dogum_tarihi"
                        value="<?= htmlspecialchars($kullanici['dogum_tarihi']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Rol</label>
                    <select name="rol" class="form-control">
                        <option value="admin" <?= $kullanici['rol'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="editor" <?= $kullanici['rol'] == 'editor' ? 'selected' : '' ?>>Editor</option>
                        <option value="user" <?= $kullanici['rol'] == 'user' ? 'selected' : '' ?>>User</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Durum</label>
                    <select name="status" class="form-control">
                        <option value="aktif" <?= $kullanici['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="pasif" <?= $kullanici['status'] == 'pasif' ? 'selected' : '' ?>>Pasif</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kayıt Tarihi</label>
                    <input type="date" class="form-control" disabled name="kayit_tarihi"
                        value="<?= htmlspecialchars($kullanici['kayit_tarihi']) ?>">
                </div>

                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </div>
    </form>
</div>