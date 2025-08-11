<?php
/*
 * Sayfa Başlığı ($page_title):
 *   - Bu değişken, sayfanın başlığını belirler.
 *   - Müşteri bu kısmı istediği sayfa adına göre değiştirebilir.
 *
 * Rota Tanımlaması ($route):
 *   - Sayfanın URL veya yönlendirme adı olarak kullanılır.
 *   - Web sitenizde sayfa isimlendirmesini kolaylaştırmak için bu değeri
 *     düzenleyebilirsiniz.
 *
 */
$page_title = "Kontrol Paneli";
$route = "kontrol-paneli";
ob_start();
?>


<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-15 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Hoş Geldin Fikret
                                Arda Bulut! 🎉</h5>
                            <p class="mb-4">
                                Web sitenizin SEO puanı şu anda <span class="fw-bold">72%</span>. Daha fazla iyileştirme
                                için analizleri kontrol edin.
                            </p>
                            <a href="javascript:;" class="btn btn-sm btn-outline-primary">Detaylı SEO
                                Analizini Gör</a>
                        </div>

                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="assets/img/illustrations/man-with-laptop-light.png" height="140"
                                alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png" />
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
