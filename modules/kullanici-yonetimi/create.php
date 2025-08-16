<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kullanıcılar /</span> Yeni Kullanıcı Ekle</h4>

    <form action="/ayarlar/kullanici-ekle" method="post">
        <div class="row" id="kullaniciEklemeFormu">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Kullanıcı Bilgileri</h5>
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="inputAd" class="form-label">Ad Soyad <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputAd" name="ad" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputKullaniciAdi" class="form-label">Kullanıcı Adı <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputKullaniciAdi" name="kullanici_adi" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">E-posta <span style="color:red;">*</span></label>
                            <input type="email" class="form-control" id="inputEmail" name="email" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputTelefon" class="form-label">Telefon</label>
                            <input type="text" class="form-control" id="inputTelefon" name="telefon" />
                        </div>

                        <div class="mb-3">
                            <label for="inputDogum" class="form-label">Doğum Tarihi</label>
                            <input type="date" class="form-control" id="inputDogum" name="dogum_tarihi" />
                        </div>

                        <div class="mb-3">
                            <label for="inputRol" class="form-label">Rol <span style="color:red;">*</span></label>
                            <select class="form-control" id="inputRol" name="rol" required>
                                <option value="">Seçiniz</option>
                                <option value="admin">Admin</option>
                                <option value="editor">Editor</option>
                                <option value="user">User</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="inputStatus" class="form-label">Durum <span style="color:red;">*</span></label>
                            <select class="form-control" id="inputStatus" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="pasif">Pasif</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="inputSifre" class="form-label">Şifre <span style="color:red;">*</span></label>
                            <input type="password" class="form-control" id="inputSifre" name="password" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputSifreTekrar" class="form-label">Şifre (Tekrar) <span style="color:red;">*</span></label>
                            <input type="password" class="form-control" id="inputSifreTekrar" name="password_confirm" required />
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div> <!-- col -->
        </div> <!-- row -->
    </form>
</div>
