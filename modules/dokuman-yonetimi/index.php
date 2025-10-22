<?php
$page_title = "Doküman Yönetimi";
$route = "dokuman-yonetimi";
ob_start();

require_once __DIR__ . '/../../backend/storage.php';
$data = load_data();
$documents = $data['documents'];
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Doküman Yönetimi</h4>
            <p class="text-muted mb-0">Teklifler, fiyat listeleri ve şirket içi belgeleri tek yerden yönetin.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#documentModal">
            <i class="bx bx-cloud-upload"></i> Doküman Ekle
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="documentTable" data-entity="documents">
                <thead class="table-light">
                    <tr>
                        <th>Doküman</th>
                        <th>Kategori</th>
                        <th>Boyut</th>
                        <th>Güncellenme</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($documents as $doc): ?>
                        <tr data-id="<?= (int)$doc['id']; ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar flex-shrink-0"><span class="avatar-initial rounded bg-label-info"><i class="bx bx-file"></i></span></span>
                                    <div>
                                        <strong><?= htmlspecialchars($doc['name']); ?></strong>
                                        <div class="small text-muted">Son güncelleme: <?= htmlspecialchars($doc['updatedAt']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-label-primary"><?= htmlspecialchars($doc['category']); ?></span></td>
                            <td><?= htmlspecialchars($doc['size']); ?></td>
                            <td><?= htmlspecialchars($doc['updatedAt']); ?></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary document-edit" data-id="<?= (int)$doc['id']; ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger document-delete" data-id="<?= (int)$doc['id']; ?>">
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

<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="documentForm" data-entity="documents">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalLabel">Doküman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="document_id" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="document_name">Doküman Adı</label>
                        <input type="text" class="form-control" id="document_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="document_category">Kategori</label>
                        <input type="text" class="form-control" id="document_category" name="category" placeholder="Ör: Finans">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="document_size">Dosya Boyutu</label>
                        <input type="text" class="form-control" id="document_size" name="size" placeholder="Ör: 1.2 MB">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="document_updated">Güncelleme Tarihi</label>
                        <input type="date" class="form-control" id="document_updated" name="updatedAt">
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
