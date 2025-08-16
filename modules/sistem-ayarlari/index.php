<?php
$logoPath = "assets/img/catenasoft-logo.svg"; // Buraya veritabanından çekilen yol gelecek
$page_title = "Sistem Ayarları";
$route = "sistem-ayarlari";
ob_start();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ayarlar /</span> Sistem Ayarları</h4>
    <form action="/ayarlar/sirket-bilgileri" method="post">
        <div class="row" id="sirketBilgileri">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Şirket Bilgileri</h5>
                    <div class="card-body">

                        <!-- Şirket Adı & Telefon -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputSirketAdi" class="form-label">Şirket Adı <span
                                        style="color:red;">*</span></label>
                                <input type="text" class="form-control" required id="inputSirketAdi"
                                    placeholder="Şirket Adı" aria-describedby="helpSirketAdi" />
                                <div id="helpSirketAdi" class="form-text">
                                    Bu alan sistem ayarlarında görüntülenecek şirket adınızı belirtir.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputTelefon1" class="form-label">Telefon</label>
                                <input type="text" class="form-control" id="inputTelefon1"
                                    placeholder="Telefon Numarası" aria-describedby="helpTelefon1" />
                                <div id="helpTelefon1" class="form-text">
                                    Ana iletişim telefon numaranızı giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- E-Posta & Telefon - 2 -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputEmail1" class="form-label">E-Posta</label>
                                <input type="email" class="form-control" id="inputEmail1" placeholder="E-Posta Adresi"
                                    aria-describedby="helpEmail1" />
                                <div id="helpEmail1" class="form-text">
                                    Ana iletişim e-posta adresinizi giriniz.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputTelefon2" class="form-label">Telefon - 2</label>
                                <input type="text" class="form-control" id="inputTelefon2"
                                    placeholder="Telefon Numarası" aria-describedby="helpTelefon2" />
                                <div id="helpTelefon2" class="form-text">
                                    İkinci iletişim telefon numaranızı giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- E-Posta - 2 & Telefon - 3 -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputEmail2" class="form-label">E-Posta - 2</label>
                                <input type="email" class="form-control" id="inputEmail2" placeholder="E-Posta Adresi"
                                    aria-describedby="helpEmail2" />
                                <div id="helpEmail2" class="form-text">
                                    İkinci iletişim e-posta adresinizi giriniz.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputTelefon3" class="form-label">Telefon - 3</label>
                                <input type="text" class="form-control" id="inputTelefon3"
                                    placeholder="Telefon Numarası" aria-describedby="helpTelefon3" />
                                <div id="helpTelefon3" class="form-text">
                                    Üçüncü iletişim telefon numaranızı giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- Logo & Faks -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputLogo" class="form-label">Logo</label>
                                <input class="form-control" type="file" name="logo" id="inputLogo"
                                    aria-describedby="helpLogo" accept="image/*" />
                                <div id="helpLogo" class="form-text">
                                    Logo boyutu 290 x 65 ölçülerinde olmalıdır.
                                </div>

                                <!-- Önizleme Kutusu -->
                                <div class="mt-2 p-2 border rounded bg-light text-center" style="display:inline-block;">
                                    <img id="logoPreview"
                                        src="<?= !empty($logoPath) ? htmlspecialchars($logoPath) : '' ?>"
                                        alt="Logo Önizleme"
                                        style="max-width:290px; max-height:65px; <?= empty($logoPath) ? 'display:none;' : '' ?>" />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="inputFaks" class="form-label">Faks</label>
                                <input type="text" class="form-control" id="inputFaks" placeholder="Faks Numarası"
                                    aria-describedby="helpFaks" />
                                <div id="helpFaks" class="form-text">
                                    Faks numaranızı giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- Adres -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="inputAdres" class="form-label">Adres</label>
                                <textarea class="form-control" id="inputAdres" rows="3"
                                    aria-describedby="helpAdres"></textarea>
                                <div id="helpAdres" class="form-text">
                                    Mahalle, cadde/sokak adını giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- İl / İlçe -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="inputIlIlce" class="form-label">İl / İlçe</label>
                                <input type="text" class="form-control" id="inputIlIlce"
                                    placeholder="Örn: Kayseri / Melikgazi" aria-describedby="helpIlIlce" />
                                <div id="helpIlIlce" class="form-text">
                                    Şehir ve ilçe bilgisini giriniz. Örn: Kayseri / Melikgazi
                                </div>
                            </div>
                        </div>

                        <!-- Google Maps -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="inputGoogleMaps" class="form-label">Google Maps</label>
                                <input type="text" class="form-control" id="inputGoogleMaps"
                                    placeholder="Google Maps Embed Link" aria-describedby="helpGoogleMaps" />
                                <div id="helpGoogleMaps" class="form-text">
                                    Google Maps iframe embed linkini buraya giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- İletişim Formu ve İş Başvuru Formu -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputIletisimEmail" class="form-label">İletişim Formu E-Postası</label>
                                <input type="email" class="form-control" id="inputIletisimEmail"
                                    placeholder="E-Posta Adresi" aria-describedby="helpIletisimEmail" />
                                <div id="helpIletisimEmail" class="form-text">
                                    Web sitesindeki iletişim formu gönderimlerinin ulaşacağı e-posta adresi.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputIsBasvuruEmail" class="form-label">İş Başvuru Formu E-Postası</label>
                                <input type="email" class="form-control" id="inputIsBasvuruEmail"
                                    placeholder="E-Posta Adresi" aria-describedby="helpIsBasvuruEmail" />
                                <div id="helpIsBasvuruEmail" class="form-text">
                                    Web sitesindeki iş başvuru formu gönderimlerinin ulaşacağı e-posta adresi.
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Sosyal Medya Bilgileri -->
    <form action="/ayarlar/sosyal-medya" method="post">

        <div class="row" id="sosyalMedya">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Sosyal Medya Bilgileri</h5>
                    <div class="card-body">

                        <!-- Facebook & Whatsapp -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputFacebook" class="form-label">Facebook</label>
                                <input type="text" class="form-control" id="inputFacebook" placeholder="Facebook URL"
                                    aria-describedby="helpFacebook" />
                                <div id="helpFacebook" class="form-text">
                                    Şirketinize ait Facebook sayfasının bağlantısını giriniz.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputWhatsapp" class="form-label">Whatsapp</label>
                                <input type="text" class="form-control" id="inputWhatsapp"
                                    placeholder="Whatsapp Numarası" aria-describedby="helpWhatsapp" />
                                <div id="helpWhatsapp" class="form-text">
                                    Whatsapp iletişim numaranızı giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- X (Twitter) & Instagram -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputTwitter" class="form-label">X (Twitter)</label>
                                <input type="text" class="form-control" id="inputTwitter" placeholder="Twitter URL"
                                    aria-describedby="helpTwitter" />
                                <div id="helpTwitter" class="form-text">
                                    Şirketinize ait Twitter (X) profil bağlantısını giriniz.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputInstagram" class="form-label">Instagram</label>
                                <input type="text" class="form-control" id="inputInstagram" placeholder="Instagram URL"
                                    aria-describedby="helpInstagram" />
                                <div id="helpInstagram" class="form-text">
                                    Şirketinize ait Instagram profil bağlantısını giriniz.
                                </div>
                            </div>
                        </div>

                        <!-- YouTube & Linkedin -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="inputYoutube" class="form-label">YouTube</label>
                                <input type="text" class="form-control" id="inputYoutube" placeholder="YouTube URL"
                                    aria-describedby="helpYoutube" />
                                <div id="helpYoutube" class="form-text">
                                    Şirketinize ait YouTube kanal bağlantısını giriniz.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="inputLinkedin" class="form-label">LinkedIn</label>
                                <input type="text" class="form-control" id="inputLinkedin" placeholder="LinkedIn URL"
                                    aria-describedby="helpLinkedin" />
                                <div id="helpLinkedin" class="form-text">
                                    Şirketinize ait LinkedIn profil bağlantısını giriniz.
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <form action="/ayarlar/turkce-ayarlari" method="post"> <!-- Form etiketi eklendi -->
        <div class="row" id="turkceAyarlari">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Türkçe Ayarlar</h5>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="inputLinkedin" class="form-label">Kurumsal Bilgi</label>
                                <textarea class="form-control ckeditor" id="kurumsalBilgi" rows="2"
                                    aria-describedby="helpAdres"></textarea>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="inputLinkedin" class="form-label">Karşılama Mesajı</label>
                                <textarea class="form-control ckeditor" id="karsilamaMesaji" rows="2"
                                    aria-describedby="helpAdres"></textarea>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="inputLinkedin" class="form-label">Çerez Politikası</label>
                                <textarea class="form-control ckeditor" id="cerezPolitikasi" rows="2"
                                    aria-describedby="helpAdres"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('inputLogo').addEventListener('change', function (event) {
    const file = event.target.files[0];
    const preview = document.getElementById('logoPreview');

    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'inline-block';
        }
        reader.readAsDataURL(file);
    }
});
</script>