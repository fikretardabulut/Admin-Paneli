<?php
$page_title = "Ziyaretçi Analizi";
$route = "ziyaretci-analizi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$analytics = $data['visitorAnalytics'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Özet</h5>
                    <p class="text-muted mb-0">Performans metrikleri</p>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3" id="analyticsSummary" data-entity="visitorAnalytics">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar"><span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user"></i></span></span>
                            <div>
                                <p class="mb-0 text-muted small">Toplam Ziyaretçi</p>
                                <h5 class="mb-0" id="totalVisitors"><?= number_format((int)$analytics['summary']['totalVisitors'], 0, ',', '.'); ?></h5>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar"><span class="avatar-initial rounded bg-label-success"><i class="bx bx-time-five"></i></span></span>
                            <div>
                                <p class="mb-0 text-muted small">Ortalama Oturum</p>
                                <h5 class="mb-0" id="avgSession"><?= htmlspecialchars($analytics['summary']['averageSession']); ?></h5>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar"><span class="avatar-initial rounded bg-label-warning"><i class="bx bx-exit"></i></span></span>
                            <div>
                                <p class="mb-0 text-muted small">Hemen Çıkma Oranı</p>
                                <h5 class="mb-0" id="bounceRate"><?= htmlspecialchars($analytics['summary']['bounceRate']); ?>%</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Günlük Ziyaretçi Trendleri</h5>
                        <p class="text-muted mb-0">Son 7 günün performansı</p>
                    </div>
                    <button class="btn btn-outline-secondary btn-sm" id="refreshAnalytics">
                        <i class="bx bx-refresh"></i> Veriyi Güncelle
                    </button>
                </div>
                <div class="card-body">
                    <div id="visitorChart" data-entity="visitorAnalytics"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
return $content;
