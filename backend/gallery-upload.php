<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ürün ID kontrol
$productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
if ($productId <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Ürün ID geçersiz!'
    ]);
    exit;
}

// Fiziksel yükleme yolu
$baseUploadDir = __DIR__ . '/../assets/img/uploads/products/';
$uploadDir = $baseUploadDir . $productId . '/';

// Klasör yoksa oluştur
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Görseli resize + compress eden fonksiyon
function resizeAndCompressImage($sourcePath, $destPath, $maxWidth = 1920, $maxHeight = 1080, $quality = 80) {
    $info = getimagesize($sourcePath);
    if ($info === false) return false;

    list($width, $height) = $info;
    $mime = $info['mime'];

    // Oran hesapla
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    if ($ratio >= 1) {
        // Küçültmeye gerek yok, sadece kalite düşür
        $ratio = 1;
    }

    $newWidth  = (int)($width * $ratio);
    $newHeight = (int)($height * $ratio);

    // Görseli yükle
    switch ($mime) {
        case 'image/jpeg':
            $srcImg = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $srcImg = imagecreatefrompng($sourcePath);
            break;
        case 'image/webp':
            $srcImg = imagecreatefromwebp($sourcePath);
            break;
        default:
            return false; // Desteklenmeyen format
    }

    $dstImg = imagecreatetruecolor($newWidth, $newHeight);

    // PNG şeffaflık desteği
    if ($mime === 'image/png') {
        imagealphablending($dstImg, false);
        imagesavealpha($dstImg, true);
    }

    imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Formatına göre kaydet
    if ($mime === 'image/png') {
        imagepng($dstImg, $destPath, 8); // 0-9 arası (8 iyi sıkıştırma)
    } elseif ($mime === 'image/webp') {
        imagewebp($dstImg, $destPath, $quality);
    } else {
        imagejpeg($dstImg, $destPath, $quality);
    }

    imagedestroy($srcImg);
    imagedestroy($dstImg);
    return true;
}

$uploadedFiles = [];

// Dosya kontrol
if (isset($_FILES['images']) && !empty($_FILES['images']['tmp_name'])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        if (!is_uploaded_file($tmpName)) continue;

        $originalName = basename($_FILES['images']['name'][$key]);
        $safeName = preg_replace('/[^A-Za-z0-9\.\-_]/', '', $originalName);
        $fileName = uniqid() . '-' . $safeName;
        $targetPath = $uploadDir . $fileName;

        if (resizeAndCompressImage($tmpName, $targetPath, 1920, 1080, 80)) {
            $uploadedFiles[] = '/admin/assets/img/uploads/products/' . $productId . '/' . $fileName;
        }
    }
}

// Yanıt
if (!empty($uploadedFiles)) {
    echo json_encode([
        'status' => 'success',
        'files'  => $uploadedFiles
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dosya yüklenemedi'
    ], JSON_UNESCAPED_UNICODE);
}
