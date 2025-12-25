<?php
/**
 * Script để thêm các danh mục thể thao và áo hoodie/sweater vào database
 * Chạy file này một lần để thêm các category
 */
require_once __DIR__ . '/db.php';

$conn = get_db_connection();

// Danh sách các category cần thêm
$categories = [
    // Thể thao Nam
    ['name' => 'Áo thể thao nam', 'slug' => 'ao-the-thao-nam', 'gender' => 'nam'],
    ['name' => 'Quần thể thao nam', 'slug' => 'quan-the-thao-nam', 'gender' => 'nam'],
    // Thể thao Nữ
    ['name' => 'Áo thể thao nữ', 'slug' => 'ao-the-thao-nu', 'gender' => 'nu'],
    ['name' => 'Quần thể thao nữ', 'slug' => 'quan-the-thao-nu', 'gender' => 'nu'],
    // Thể thao Unisex
    ['name' => 'Áo thể thao unisex', 'slug' => 'ao-the-thao-unisex', 'gender' => 'unisex'],
    ['name' => 'Quần thể thao unisex', 'slug' => 'quan-the-thao-unisex', 'gender' => 'unisex'],
    // Hoodie & Sweater Nam
    ['name' => 'Áo hoodie nam', 'slug' => 'ao-hoodie-nam', 'gender' => 'nam'],
    ['name' => 'Áo sweater nam', 'slug' => 'ao-sweater-nam', 'gender' => 'nam'],
    // Hoodie & Sweater Nữ
    ['name' => 'Áo hoodie nữ', 'slug' => 'ao-hoodie-nu', 'gender' => 'nu'],
    ['name' => 'Áo sweater nữ', 'slug' => 'ao-sweater-nu', 'gender' => 'nu'],
    // Hoodie & Sweater Unisex
    ['name' => 'Áo hoodie unisex', 'slug' => 'ao-hoodie-unisex', 'gender' => 'unisex'],
    ['name' => 'Áo sweater unisex', 'slug' => 'ao-sweater-unisex', 'gender' => 'unisex'],
    // Áo Polo & Sơ Mi Nam
    ['name' => 'Áo polo nam', 'slug' => 'ao-polo-nam', 'gender' => 'nam'],
    ['name' => 'Áo sơ mi nam', 'slug' => 'ao-so-mi-nam', 'gender' => 'nam'],
];

$added = 0;
$skipped = 0;

foreach ($categories as $cat) {
    // Kiểm tra xem category đã tồn tại chưa
    $check = $conn->prepare("SELECT id FROM categories WHERE slug = ?");
    $check->bind_param('s', $cat['slug']);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        // Category đã tồn tại, cập nhật
        $update = $conn->prepare("UPDATE categories SET name = ?, gender = ? WHERE slug = ?");
        $update->bind_param('sss', $cat['name'], $cat['gender'], $cat['slug']);
        $update->execute();
        $skipped++;
    } else {
        // Thêm category mới
        $insert = $conn->prepare("INSERT INTO categories (name, slug, gender) VALUES (?, ?, ?)");
        $insert->bind_param('sss', $cat['name'], $cat['slug'], $cat['gender']);
        $insert->execute();
        $added++;
    }
}

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Thêm danh mục thể thao</title>
    <style>
        body { font-family: Arial; padding: 40px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { color: #28a745; padding: 10px; background: #d4edda; border-radius: 4px; margin: 10px 0; }
        .info { color: #17a2b8; padding: 10px; background: #d1ecf1; border-radius: 4px; margin: 10px 0; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>✅ Đã thêm danh mục</h1>
        <div class='success'>Đã thêm: $added danh mục mới</div>
        <div class='info'>Đã cập nhật: $skipped danh mục đã tồn tại</div>
        <p><strong>Đã thêm các danh mục:</strong></p>
        <ul>
            <li>Thể thao (nam, nữ, unisex)</li>
            <li>Áo hoodie (nam, nữ, unisex)</li>
            <li>Áo sweater (nam, nữ, unisex)</li>
        </ul>
        <p><a href='admin_products.php'>← Quay lại quản lý sản phẩm</a></p>
        <p><a href='product_form.php'>+ Thêm sản phẩm mới</a></p>
    </div>
</body>
</html>";
?>

