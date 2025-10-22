<?php
$page_title = "Haber Yönetimi";
$route = "haber-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$news = $data['news'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Haber Yönetimi</h4>
            <p class="text-muted mb-0">Blog yazıları ve basın duyurularınızı planlayın.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newsModal">
            <i class="bx bx-plus"></i> Yeni Haber
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="newsTable" data-entity="news">
                <thead class="table-light">
                    <tr>
                        <th>Başlık</th>
                        <th>Yayın Tarihi</th>
                        <th>Durum</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($news as $item): ?>
                        <tr data-id="<?= (int)$item['id']; ?>">
                            <td><strong><?= htmlspecialchars($item['title']); ?></strong></td>
                            <td><?= htmlspecialchars($item['publishDate']); ?></td>
                            <td>
                                <?php if ($item['status'] === 'yayinda'): ?>
                                    <span class="badge bg-label-success">Yayında</span>
                                <?php elseif ($item['status'] === 'taslak'): ?>
                                    <span class="badge bg-label-secondary">Taslak</span>
                                <?php else: ?>
                                    <span class="badge bg-label-warning">Planlandı</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary news-edit" data-id="<?= (int)$item['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger news-delete" data-id="<?= (int)$item['id']; ?>">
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

<div class="modal fade" id="newsModal" tabindex="-1" aria-labelledby="newsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="newsForm" data-entity="news">
                <div class="modal-header">
                    <h5 class="modal-title" id="newsModalLabel">Haber</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="news_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="news_title">Başlık</label>
                        <input type="text" class="form-control" id="news_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="news_publish_date">Yayın Tarihi</label>
                        <input type="date" class="form-control" id="news_publish_date" name="publishDate">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="news_status">Durum</label>
                        <select class="form-select" id="news_status" name="status">
                            <option value="yayinda">Yayında</option>
                            <option value="taslak">Taslak</option>
                            <option value="planli">Planlandı</option>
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
