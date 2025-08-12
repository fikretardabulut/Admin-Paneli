<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ayarlar /</span> Yeni Dil Ekle</h4>

    <form action="/ayarlar/dil-ekle" method="post">
        <div class="row" id="dilEklemeFormu">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Dil Bilgileri</h5>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="inputLangName" class="form-label">Dil Adı <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputLangName" name="lang_name" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputLangCode" class="form-label">Dil Kodu (ISO 639-1) <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputLangCode" name="lang_code" maxlength="2" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputRegionCode" class="form-label">Bölge Kodu (ISO 3166-1) <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputRegionCode" name="region_code" maxlength="2" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputLocale" class="form-label">Yerel Kod (Locale) <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputLocale" name="locale" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputDateFormat" class="form-label">Tarih Formatı <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputDateFormat" name="date_format" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputTimeFormat" class="form-label">Saat Formatı <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputTimeFormat" name="time_format" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputCurrency" class="form-label">Para Birimi <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputCurrency" name="currency" maxlength="3" value="" required />
                        </div>

                        <div class="mb-3">
                            <label for="inputNumberFormat" class="form-label">Sayı Formatı <span style="color:red;">*</span></label>
                            <input type="text" class="form-control" id="inputNumberFormat" name="number_format" value="" required />
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div> <!-- col -->
        </div> <!-- row -->
    </form>
</div>
