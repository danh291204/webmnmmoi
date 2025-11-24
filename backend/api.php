<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// Tải dữ liệu sản phẩm
require_once 'products_data.php';

$response = [];

// Trả về danh sách tất cả sản phẩm hoặc chi tiết 1 sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        // Lấy chi tiết sản phẩm theo ID
        $productId = intval($_GET['id']);
        
        if (isset($products[$productId])) {
            $response = [
                'status' => 'success',
                'data' => $products[$productId]
            ];
        } else {
            http_response_code(404);
            $response = [
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại'
            ];
        }
    } else {
        // Trả về danh sách tất cả sản phẩm (thông tin cơ bản)
        $productList = [];
        foreach ($products as $product) {
            $productList[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'rating' => $product['rating'],
                'reviews' => $product['reviews'],
                'stock' => $product['stock']
            ];
        }
        
        $response = [
            'status' => 'success',
            'data' => $productList
        ];
    }
} else {
    http_response_code(405);
    $response = [
        'status' => 'error',
        'message' => 'Method not allowed'
    ];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
