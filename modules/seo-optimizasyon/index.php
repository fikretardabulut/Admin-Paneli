<?php
$page_title = "SEO & Optimizasyon";
$route = "seo-optimizasyon";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$tasks = $data['seoTasks'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">SEO Görevleri</h5>
                        <p class="text-muted mb-0">Teknik ve içerik odaklı görevlerinizi takip edin.</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#seoTaskModal">
                        <i class="bx bx-plus"></i> Görev Ekle
                    </button>
                </div>
                <div class="card-body">
                    <ul class="list-group" id="seoTaskList" data-entity="seoTasks">
                        <?php foreach ($tasks as $task): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="<?= (int)$task['id']; ?>">
                                <div>
                                    <h6 class="mb-1"><?= htmlspecialchars($task['title']); ?></h6>
                                    <span class="badge bg-label-<?= $task['priority'] === 'yüksek' ? 'danger' : ($task['priority'] === 'orta' ? 'warning' : 'secondary'); ?>">
                                        Öncelik: <?= htmlspecialchars(ucfirst($task['priority'])); ?>
                                    </span>
                                    <span class="badge bg-label-<?= $task['status'] === 'tamamlandi' ? 'success' : 'info'; ?> ms-2">
                                        Durum: <?= htmlspecialchars(ucfirst($task['status'])); ?>
                                    </span>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary seo-task-edit" data-id="<?= (int)$task['id']; ?>"><i class="bx bx-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger seo-task-delete" data-id="<?= (int)$task['id']; ?>"><i class="bx bx-trash"></i></button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">SEO Kontrol Listesi</h5>
                    <p class="text-muted mb-0">Temel SEO kriterlerinizin durumunu anlık olarak takip edin.</p>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3" id="seoChecklist">
                        <div class="d-flex align-items-center justify-content-between">
                            <span>Site Haritası</span>
                            <span class="badge bg-label-success"><i class="bx bx-check"></i> Güncel</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span>Robots.txt</span>
                            <span class="badge bg-label-success"><i class="bx bx-check"></i> Uygun</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span>404 İzleme</span>
                            <span class="badge bg-label-warning"><i class="bx bx-error"></i> İncelenmeli</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span>Sayfa Hızı</span>
                            <span class="badge bg-label-info"><i class="bx bx-trending-up"></i> 78 / 100</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span>Backlink Durumu</span>
                            <span class="badge bg-label-secondary"><i class="bx bx-time"></i> Analiz Ediliyor</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="seoTaskModal" tabindex="-1" aria-labelledby="seoTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="seoTaskForm" data-entity="seoTasks">
                <div class="modal-header">
                    <h5 class="modal-title" id="seoTaskModalLabel">SEO Görevi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="seo_task_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="seo_task_title">Görev Başlığı</label>
                        <input type="text" class="form-control" id="seo_task_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="seo_task_priority">Öncelik</label>
                        <select class="form-select" id="seo_task_priority" name="priority">
                            <option value="yüksek">Yüksek</option>
                            <option value="orta">Orta</option>
                            <option value="dusuk">Düşük</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="seo_task_status">Durum</label>
                        <select class="form-select" id="seo_task_status" name="status">
                            <option value="devam">Devam Ediyor</option>
                            <option value="tamamlandi">Tamamlandı</option>
                            <option value="beklemede">Beklemede</option>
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
