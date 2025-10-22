<?php
$page_title = "Duyuru Yönetimi";
$route = "duyuru-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$announcements = $data['announcements'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Duyuru Yönetimi</h4>
            <p class="text-muted mb-0">Planlanmış bakım çalışmaları, kampanyalar ve duyurularınızı yayınlayın.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#announcementModal">
            <i class="bx bx-plus"></i> Yeni Duyuru
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="announcementTable" data-entity="announcements">
                <thead class="table-light">
                    <tr>
                        <th>Başlık</th>
                        <th>Başlangıç</th>
                        <th>Bitiş</th>
                        <th>Durum</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($announcements as $item): ?>
                        <tr data-id="<?= (int)$item['id']; ?>">
                            <td><strong><?= htmlspecialchars($item['title']); ?></strong></td>
                            <td><?= htmlspecialchars($item['startDate']); ?></td>
                            <td><?= htmlspecialchars($item['endDate']); ?></td>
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
                                    <button class="btn btn-sm btn-outline-secondary announcement-edit" data-id="<?= (int)$item['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger announcement-delete" data-id="<?= (int)$item['id']; ?>">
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

<div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="announcementForm" data-entity="announcements">
                <div class="modal-header">
                    <h5 class="modal-title" id="announcementModalLabel">Duyuru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="announcement_id">
                    <div class="mb-3">
                        <label class="form-label" for="announcement_title">Başlık</label>
                        <input type="text" class="form-control" id="announcement_title" name="title" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="announcement_start">Başlangıç Tarihi</label>
                            <input type="date" class="form-control" id="announcement_start" name="startDate">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="announcement_end">Bitiş Tarihi</label>
                            <input type="date" class="form-control" id="announcement_end" name="endDate">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label" for="announcement_status">Durum</label>
                        <select class="form-select" id="announcement_status" name="status">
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
