<?php
// File dữ liệu sản phẩm mẫu (thay thế cho database nếu chưa cài đặt)
$products = [
    1 => [
        'id' => 1,
        'name' => 'Laptop Dell XPS 13',
        'price' => 25999000,
        'image' => 'laptop_dell_xps13.jpg',
        'description' => 'Laptop mỏng nhẹ, hiệu suất cao với bộ xử lý Intel Core i7, RAM 16GB, SSD 512GB',
        'specs' => [
            'CPU' => 'Intel Core i7-12th Gen',
            'RAM' => '16GB DDR5',
            'Storage' => '512GB SSD NVMe',
            'Display' => '13.4 inch FHD+',
            'Battery' => '52Wh (up to 13 hours)'
        ],
        'stock' => 15,
        'rating' => 4.8,
        'reviews' => 125
    ],
    2 => [
        'id' => 2,
        'name' => 'iPhone 15 Pro',
        'price' => 29990000,
        'image' => 'iphone15_pro.jpg',
        'description' => 'Điện thoại thông minh cao cấp với camera 48MP, chip A17 Pro, màn hình 6.1 inch',
        'specs' => [
            'Chip' => 'Apple A17 Pro',
            'Camera' => '48MP Main + 12MP Ultra Wide',
            'Display' => '6.1 inch Super Retina XDR',
            'Battery' => '3582 mAh',
            'RAM' => '8GB LPDDR5'
        ],
        'stock' => 20,
        'rating' => 4.9,
        'reviews' => 342
    ],
    3 => [
        'id' => 3,
        'name' => 'Sony WH-1000XM5',
        'price' => 8990000,
        'image' => 'sony_headphones.jpg',
        'description' => 'Tai nghe chống ồn cao cấp với âm thanh lossless, pin 40 giờ',
        'specs' => [
            'Chống ồn' => 'Tích cực (ANC)',
            'Thời lượng pin' => 'Lên đến 40 giờ',
            'Kết nối' => 'Bluetooth 5.3',
            'Driver' => '30mm',
            'Tần số' => '4Hz - 40kHz'
        ],
        'stock' => 50,
        'rating' => 4.7,
        'reviews' => 289
    ],
    4 => [
        'id' => 4,
        'name' => 'Tablet iPad Air 11"',
        'price' => 18990000,
        'image' => 'ipad_air.jpg',
        'description' => 'Máy tính bảng với chip M1, màn hình Liquid Retina 11 inch, thiết kế nhẹ',
        'specs' => [
            'Chip' => 'Apple M1',
            'Display' => '11-inch Liquid Retina',
            'RAM' => '8GB',
            'Storage' => '256GB',
            'Camera' => '12MP Wide + 12MP Ultra Wide'
        ],
        'stock' => 10,
        'rating' => 4.6,
        'reviews' => 156
    ],
    5 => [
        'id' => 5,
        'name' => 'Samsung Galaxy Watch 6',
        'price' => 7990000,
        'image' => 'galaxy_watch6.jpg',
        'description' => 'Đồng hồ thông minh với màn hình AMOLED, chế độ luyện tập, theo dõi sức khỏe',
        'specs' => [
            'Display' => 'AMOLED 1.3 inch',
            'Chip' => 'Exynos W930',
            'Battery' => 'Lên đến 2 ngày',
            'Chế độ' => '100+ chế độ luyện tập',
            'Kết nối' => 'Bluetooth 5.3, Wi-Fi, NFC'
        ],
        'stock' => 30,
        'rating' => 4.5,
        'reviews' => 201
    ]
];
?>
