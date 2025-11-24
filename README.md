# Hướng Dẫn Cấu Hình Shop Điện Tử

## Cấu Trúc Project

```
BTCodeGit/
├── frontend/
│   └── index.html           # Trang chủ với danh sách và chi tiết sản phẩm
├── backend/
│   ├── api.php              # API xử lý request sản phẩm
│   ├── products_data.php    # Dữ liệu sản phẩm mẫu
│   └── config.php           # Cấu hình database (tùy chọn)
```

## Tính Năng

✅ **Danh sách sản phẩm** - Hiển thị tất cả sản phẩm dưới dạng grid
✅ **Xem chi tiết sản phẩm** - Hiển thị đầy đủ thông tin, thông số kỹ thuật
✅ **Thông tin sản phẩm** - Giá, đánh giá, số lượng tồn kho, mô tả chi tiết
✅ **Giao diện responsive** - Thích ứng trên desktop, tablet, mobile
✅ **API RESTful** - Backend PHP xử lý request JSON

## Yêu Cầu Hệ Thống

- PHP 7.0 trở lên
- Web Server (Apache/Nginx)
- Trình duyệt web hiện đại

## Cách Cấu Hình

### 1. Cấu Hình Web Server

**Với Apache:**
- Cài XAMPP hoặc WAMP
- Copy folder `BTCodeGit` vào thư mục `htdocs` (XAMPP) hoặc `www` (WAMP)
- Bật Apache

**Với Nginx:**
```nginx
server {
    listen 80;
    server_name localhost;
    root /path/to/BTCodeGit;

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        include fastcgi_params;
    }
}
```

### 2. Truy Cập Ứng Dụng

- Frontend: `http://localhost/BTCodeGit/frontend/index.html`
- API: `http://localhost/BTCodeGit/backend/api.php`

### 3. API Endpoints

**Lấy danh sách sản phẩm:**
```
GET http://localhost/BTCodeGit/backend/api.php
```

**Lấy chi tiết sản phẩm:**
```
GET http://localhost/BTCodeGit/backend/api.php?id=1
```

## Dữ Liệu Mẫu

Project đi kèm 5 sản phẩm mẫu:
1. Laptop Dell XPS 13 - 25.999.000 ₫
2. iPhone 15 Pro - 29.990.000 ₫
3. Sony WH-1000XM5 - 8.990.000 ₫
4. iPad Air 11" - 18.990.000 ₫
5. Samsung Galaxy Watch 6 - 7.990.000 ₫

## Mở Rộng

### Kết nối Database thực (MySQL)

1. Tạo database:
```sql
CREATE DATABASE ecommerce_db;

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    price INT,
    image VARCHAR(255),
    description TEXT,
    stock INT,
    rating FLOAT,
    reviews INT
);
```

2. Sửa `backend/api.php` để kết nối database:
```php
require_once 'config.php';
$result = $conn->query("SELECT * FROM products");
```

### Thêm Giỏ Hàng

Sửa file HTML để thêm tính năng giỏ hàng bằng localStorage.

### Thanh Toán

Tích hợp gateway thanh toán (Stripe, PayPal, v.v.)

## Ghi Chú

- Dữ liệu sản phẩm hiện được lưu trữ trong file PHP
- Sử dụng CORS để frontend và backend có thể giao tiếp
- Giao diện sử dụng CSS Grid và Flexbox cho responsive design

## Liên Hệ & Hỗ Trợ

Để hỏi thêm hoặc mở rộng chức năng, vui lòng cập nhật các file tương ứng.
