<?php
session_start();

// Router'ı yükle
require __DIR__ . "/router.php";

// Çıktıyı yakala
ob_start();
require $content_file;
$content = ob_get_clean();

// Ana layout’u çağır
require __DIR__ . "/layouts/main.php";
