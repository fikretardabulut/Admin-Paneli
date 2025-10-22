<?php

declare(strict_types=1);

const DATA_FILE = __DIR__ . '/data/data.json';

function default_data(): array
{
    return [
        'sliders' => [
            [
                'id' => 1,
                'title' => 'Yaz Kampanyası',
                'subtitle' => 'Tüm hosting paketlerinde %40 indirim',
                'status' => 'aktif',
                'ctaText' => 'Paketleri İncele',
                'ctaUrl' => 'https://catenasoft.com/hosting',
                'background' => '/admin/assets/img/slider/slider-1.jpg'
            ],
            [
                'id' => 2,
                'title' => 'Yeni Nesil Sunucular',
                'subtitle' => 'NVMe disklerle iki kat performans',
                'status' => 'taslak',
                'ctaText' => 'Detayları Gör',
                'ctaUrl' => 'https://catenasoft.com/cloud',
                'background' => '/admin/assets/img/slider/slider-2.jpg'
            ]
        ],
        'announcements' => [
            [
                'id' => 1,
                'title' => 'Planned Maintenance',
                'startDate' => '2025-08-14',
                'endDate' => '2025-08-15',
                'status' => 'yayinda'
            ],
            [
                'id' => 2,
                'title' => 'Yeni Özellik: CDN Entegrasyonu',
                'startDate' => '2025-08-01',
                'endDate' => '2025-08-30',
                'status' => 'taslak'
            ]
        ],
        'documents' => [
            [
                'id' => 1,
                'name' => 'Kurumsal Tanıtım.pdf',
                'category' => 'Kurumsal',
                'size' => '2.3 MB',
                'updatedAt' => '2025-08-08'
            ],
            [
                'id' => 2,
                'name' => 'Fiyat Listesi.xlsx',
                'category' => 'Finans',
                'size' => '540 KB',
                'updatedAt' => '2025-08-10'
            ]
        ],
        'menus' => [
            [
                'id' => 1,
                'label' => 'Anasayfa',
                'url' => '/',
                'type' => 'sayfa',
                'parentId' => null,
                'order' => 1
            ],
            [
                'id' => 2,
                'label' => 'Hizmetler',
                'url' => '/hizmetler',
                'type' => 'sayfa',
                'parentId' => null,
                'order' => 2
            ],
            [
                'id' => 3,
                'label' => 'SEO Danışmanlığı',
                'url' => '/hizmetler/seo',
                'type' => 'sayfa',
                'parentId' => 2,
                'order' => 1
            ],
            [
                'id' => 4,
                'label' => 'Yazılım Geliştirme',
                'url' => '/hizmetler/yazilim',
                'type' => 'sayfa',
                'parentId' => 2,
                'order' => 2
            ]
        ],
        'payments' => [
            [
                'id' => 1,
                'customer' => 'Maviyol Turizm',
                'amount' => 1299.90,
                'status' => 'tamamlandi',
                'date' => '2025-08-10',
                'method' => 'Kredi Kartı'
            ],
            [
                'id' => 2,
                'customer' => 'Vertex Yazılım',
                'amount' => 3499.00,
                'status' => 'beklemede',
                'date' => '2025-08-09',
                'method' => 'Havale/EFT'
            ]
        ],
        'referenceCategories' => [
            ['id' => 1, 'name' => 'Kurumsal Web', 'slug' => 'kurumsal-web'],
            ['id' => 2, 'name' => 'Mobil Uygulama', 'slug' => 'mobil-uygulama']
        ],
        'references' => [
            [
                'id' => 1,
                'company' => 'Atlas Holding',
                'category' => 1,
                'status' => 'yayinda',
                'url' => 'https://atlas.com'
            ],
            [
                'id' => 2,
                'company' => 'Nova Klinik',
                'category' => 2,
                'status' => 'taslak',
                'url' => 'https://novaklinik.com'
            ]
        ],
        'services' => [
            [
                'id' => 1,
                'name' => 'Dijital Pazarlama',
                'status' => 'aktif',
                'icon' => 'bx bx-bulb'
            ],
            [
                'id' => 2,
                'name' => 'Kurumsal Kimlik Tasarımı',
                'status' => 'pasif',
                'icon' => 'bx bx-palette'
            ]
        ],
        'news' => [
            [
                'id' => 1,
                'title' => 'Yeni Ofis Açılışı',
                'status' => 'yayinda',
                'publishDate' => '2025-07-22'
            ],
            [
                'id' => 2,
                'title' => 'Teknoloji Zirvesi Katılımı',
                'status' => 'taslak',
                'publishDate' => '2025-08-01'
            ]
        ],
        'seoTasks' => [
            ['id' => 1, 'title' => 'Meta açıklamalarını güncelle', 'priority' => 'yüksek', 'status' => 'devam'],
            ['id' => 2, 'title' => 'Site haritasını yenile', 'priority' => 'orta', 'status' => 'tamamlandi']
        ],
        'productCategories' => [
            ['id' => 1, 'name' => 'Laptop', 'visible' => true],
            ['id' => 2, 'name' => 'Akıllı Ev', 'visible' => true],
            ['id' => 3, 'name' => 'Drone', 'visible' => false]
        ],
        'timers' => [
            [
                'id' => 1,
                'title' => 'Black Friday',
                'endDate' => '2025-11-28T23:59',
                'status' => 'aktif'
            ],
            [
                'id' => 2,
                'title' => 'Yeni Sürüm Lansmanı',
                'endDate' => '2025-09-30T10:00',
                'status' => 'planlandi'
            ]
        ],
        'visitorAnalytics' => [
            'summary' => [
                'totalVisitors' => 48239,
                'averageSession' => '00:04:26',
                'bounceRate' => 43.2
            ],
            'daily' => [
                ['date' => '2025-08-05', 'visitors' => 5200],
                ['date' => '2025-08-06', 'visitors' => 4980],
                ['date' => '2025-08-07', 'visitors' => 5125],
                ['date' => '2025-08-08', 'visitors' => 4890],
                ['date' => '2025-08-09', 'visitors' => 5305],
                ['date' => '2025-08-10', 'visitors' => 5480],
                ['date' => '2025-08-11', 'visitors' => 5630]
            ]
        ],
        'loginSettings' => [
            'welcomeTitle' => 'Tekrar Hoş Geldiniz',
            'welcomeSubtitle' => 'CatenaSoft yönetim paneline erişmek için bilgilerinizi girin.',
            'backgroundType' => 'video',
            'ctaText' => 'Destek Talebi Oluştur',
            'ctaUrl' => 'https://destek.catenasoft.com'
        ],
        'themeOptions' => [
            'activeTheme' => 'light',
            'allowedThemes' => ['light', 'dark'],
            'customColors' => [
                'primary' => '#696cff',
                'secondary' => '#8592a3'
            ]
        ]
    ];
}

function ensure_data_file(): void
{
    if (!file_exists(DATA_FILE)) {
        if (!is_dir(dirname(DATA_FILE))) {
            mkdir(dirname(DATA_FILE), 0777, true);
        }
        save_data(default_data());
    }
}

function load_data(): array
{
    ensure_data_file();
    $contents = file_get_contents(DATA_FILE);
    $data = json_decode($contents, true);
    if (!is_array($data)) {
        $data = default_data();
        save_data($data);
    }
    return $data;
}

function save_data(array $data): void
{
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function next_id(array $items): int
{
    $max = 0;
    foreach ($items as $item) {
        if (isset($item['id']) && $item['id'] > $max) {
            $max = (int)$item['id'];
        }
    }
    return $max + 1;
}
