<?php
header('Content-Type: application/json; charset=utf-8');

$src = $_POST['src'] ?? '';

if (!$src) {
    echo json_encode(['status' => 'error', 'message' => 'Dosya yolu belirtilmedi']);
    exit;
}

// Gerçek dosya yolu
$realPath = $_SERVER['DOCUMENT_ROOT'] . $src;

if (!file_exists($realPath)) {
    echo json_encode(['status' => 'error', 'message' => 'Dosya bulunamadı']);
    exit;
}

if (!is_writable($realPath)) {
    echo json_encode(['status' => 'error', 'message' => 'Erişim izni yok']);
    exit;
}

if (unlink($realPath)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Silme işlemi başarısız']);
}
exit;
