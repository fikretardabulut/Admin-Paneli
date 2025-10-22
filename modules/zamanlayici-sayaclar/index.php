<?php
$page_title = "Zamanlayıcı & Sayaçlar";
$route = "zamanlayici-sayaclar";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$timers = $data['timers'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Zamanlayıcılar</h5>
                        <p class="text-muted mb-0">Kampanyalar veya etkinlikler için geri sayım sayaçlarını yönetin.</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#timerModal">
                        <i class="bx bx-plus"></i> Sayaç Ekle
                    </button>
                </div>
                <div class="card-body">
                    <div class="list-group" id="timerList" data-entity="timers">
                        <?php foreach ($timers as $timer): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center" data-id="<?= (int)$timer['id']; ?>">
                                <div>
                                    <h6 class="mb-1"><?= htmlspecialchars($timer['title']); ?></h6>
                                    <p class="text-muted mb-0">Bitiş: <?= htmlspecialchars($timer['endDate']); ?></p>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-label-<?= $timer['status'] === 'aktif' ? 'success' : ($timer['status'] === 'planlandi' ? 'info' : 'secondary'); ?>">
                                        <?= htmlspecialchars(ucfirst($timer['status'])); ?>
                                    </span>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-secondary timer-edit" data-id="<?= (int)$timer['id']; ?>"><i class="bx bx-edit"></i></button>
                                        <button class="btn btn-sm btn-outline-danger timer-delete" data-id="<?= (int)$timer['id']; ?>"><i class="bx bx-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Kullanım Senaryoları</h5>
                    <p class="text-muted mb-0">Zamanlayıcılarınızı nerelerde kullanabileceğinize dair öneriler.</p>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><i class="bx bx-check text-success me-2"></i>E-ticaret kampanya geri sayımları</li>
                        <li class="mb-3"><i class="bx bx-check text-success me-2"></i>Yeni ürün lansmanı hatırlatmaları</li>
                        <li class="mb-3"><i class="bx bx-check text-success me-2"></i>Etkinlik ve webinar bildirimleri</li>
                        <li><i class="bx bx-check text-success me-2"></i>Bakım modu için planlı duyurular</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="timerModal" tabindex="-1" aria-labelledby="timerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="timerForm" data-entity="timers">
                <div class="modal-header">
                    <h5 class="modal-title" id="timerModalLabel">Sayaç</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="timer_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="timer_title">Başlık</label>
                        <input type="text" class="form-control" id="timer_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="timer_end">Bitiş Tarihi & Saati</label>
                        <input type="datetime-local" class="form-control" id="timer_end" name="endDate">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="timer_status">Durum</label>
                        <select class="form-select" id="timer_status" name="status">
                            <option value="aktif">Aktif</option>
                            <option value="planlandi">Planlandı</option>
                            <option value="tamamlandi">Tamamlandı</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kapat</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
return $content;
