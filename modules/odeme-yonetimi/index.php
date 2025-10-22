<?php
$page_title = "Ödeme Yönetimi";
$route = "odeme-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$payments = $data['payments'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Ödeme Yönetimi</h4>
            <p class="text-muted mb-0">Ödemeleri takip edin, durumlarını güncelleyin ve muhasebe süreçlerini kolaylaştırın.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">
            <i class="bx bx-plus"></i> Ödeme Kaydı Ekle
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped" id="paymentTable" data-entity="payments">
                <thead class="table-light">
                    <tr>
                        <th>Müşteri</th>
                        <th>Tutar</th>
                        <th>Ödeme Yöntemi</th>
                        <th>Tarih</th>
                        <th>Durum</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr data-id="<?= (int)$payment['id']; ?>">
                            <td><strong><?= htmlspecialchars($payment['customer']); ?></strong></td>
                            <td><?= number_format((float)$payment['amount'], 2, ',', '.'); ?> ₺</td>
                            <td><?= htmlspecialchars($payment['method']); ?></td>
                            <td><?= htmlspecialchars($payment['date']); ?></td>
                            <td>
                                <?php if ($payment['status'] === 'tamamlandi'): ?>
                                    <span class="badge bg-label-success">Tamamlandı</span>
                                <?php elseif ($payment['status'] === 'beklemede'): ?>
                                    <span class="badge bg-label-warning">Beklemede</span>
                                <?php else: ?>
                                    <span class="badge bg-label-danger">İptal</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary payment-edit" data-id="<?= (int)$payment['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger payment-delete" data-id="<?= (int)$payment['id']; ?>">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="paymentForm" data-entity="payments">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Ödeme Kaydı</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="payment_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="payment_customer">Müşteri</label>
                        <input type="text" class="form-control" id="payment_customer" name="customer" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="payment_amount">Tutar</label>
                        <input type="number" step="0.01" class="form-control" id="payment_amount" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="payment_method">Ödeme Yöntemi</label>
                        <input type="text" class="form-control" id="payment_method" name="method" placeholder="Ör: Kredi Kartı">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="payment_date">Tarih</label>
                        <input type="date" class="form-control" id="payment_date" name="date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="payment_status">Durum</label>
                        <select class="form-select" id="payment_status" name="status">
                            <option value="tamamlandi">Tamamlandı</option>
                            <option value="beklemede">Beklemede</option>
                            <option value="iptal">İptal</option>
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
