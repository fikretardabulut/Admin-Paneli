<?php

declare(strict_types=1);

require_once __DIR__ . '/storage.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$method = $_SERVER['REQUEST_METHOD'];
$entity = $_GET['entity'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$collections = [
    'sliders',
    'announcements',
    'documents',
    'menus',
    'payments',
    'referenceCategories',
    'references',
    'services',
    'news',
    'seoTasks',
    'productCategories',
    'timers'
];

$singletons = [
    'loginSettings',
    'visitorAnalytics',
    'themeOptions'
];

if (!$entity) {
    http_response_code(400);
    echo json_encode(['error' => 'entity parametresi eksik']);
    exit;
}

$data = load_data();

if (!array_key_exists($entity, $data)) {
    http_response_code(404);
    echo json_encode(['error' => 'Bilinmeyen entity']);
    exit;
}

$payload = null;
if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
    $input = file_get_contents('php://input');
    if ($input !== false && $input !== '') {
        $payload = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['error' => 'Geçersiz JSON']);
            exit;
        }
    } else {
        $payload = [];
    }
}

$response = null;

try {
    if (in_array($entity, $collections, true)) {
        $items = $data[$entity];
        switch ($method) {
            case 'GET':
                if ($id !== null) {
                    foreach ($items as $item) {
                        if ((int)($item['id'] ?? 0) === $id) {
                            $response = $item;
                            break;
                        }
                    }
                    if ($response === null) {
                        http_response_code(404);
                        $response = ['error' => 'Kayıt bulunamadı'];
                    }
                } else {
                    $response = array_values($items);
                }
                break;
            case 'POST':
                $newItem = $payload ?? [];
                $newItem['id'] = next_id($items);
                $data[$entity][] = $newItem;
                save_data($data);
                http_response_code(201);
                $response = $newItem;
                break;
            case 'PUT':
            case 'PATCH':
                if ($id === null) {
                    http_response_code(400);
                    $response = ['error' => 'ID gerekli'];
                    break;
                }
                $updated = false;
                foreach ($data[$entity] as &$item) {
                    if ((int)($item['id'] ?? 0) === $id) {
                        $item = array_merge($item, $payload ?? []);
                        $updated = true;
                        $response = $item;
                        break;
                    }
                }
                unset($item);
                if (!$updated) {
                    http_response_code(404);
                    $response = ['error' => 'Kayıt bulunamadı'];
                    break;
                }
                save_data($data);
                break;
            case 'DELETE':
                if ($id === null) {
                    http_response_code(400);
                    $response = ['error' => 'ID gerekli'];
                    break;
                }
                $originalCount = count($data[$entity]);
                $data[$entity] = array_values(array_filter(
                    $data[$entity],
                    fn($item) => (int)($item['id'] ?? 0) !== $id
                ));
                if ($entity === 'menus') {
                    $data[$entity] = array_values(array_filter(
                        $data[$entity],
                        fn($item) => (int)($item['parentId'] ?? 0) !== $id
                    ));
                }
                if ($originalCount === count($data[$entity])) {
                    http_response_code(404);
                    $response = ['error' => 'Kayıt bulunamadı'];
                    break;
                }
                save_data($data);
                http_response_code(204);
                $response = null;
                break;
            default:
                http_response_code(405);
                $response = ['error' => 'Metot desteklenmiyor'];
        }
    } elseif (in_array($entity, $singletons, true)) {
        switch ($method) {
            case 'GET':
                $response = $data[$entity];
                break;
            case 'PUT':
            case 'PATCH':
                $data[$entity] = array_merge($data[$entity], $payload ?? []);
                save_data($data);
                $response = $data[$entity];
                break;
            default:
                http_response_code(405);
                $response = ['error' => 'Metot desteklenmiyor'];
        }
    } else {
        http_response_code(500);
        $response = ['error' => 'Beklenmeyen yapı'];
    }
} catch (Throwable $exception) {
    http_response_code(500);
    $response = [
        'error' => 'Beklenmeyen bir hata oluştu',
        'message' => $exception->getMessage()
    ];
}

echo $response === null ? '' : json_encode($response, JSON_UNESCAPED_UNICODE);
