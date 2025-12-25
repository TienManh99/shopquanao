<?php
/**
 * Script để thêm các danh mục quần lót nam và quần lót nữ vào database
 * Chạy file này một lần để thêm các category
 */
require_once __DIR__ . '/db.php';

$conn = get_db_connection();

// Danh sách các category cần thêm
$categories = [
    // Quần lót Nam
    ['name' => 'Quần lót nam', 'slug' => 'quan-lot-nam', 'gender' => 'nam'],
    // Quần lót Nữ
    ['name' => 'Quần lót nữ', 'slug' => 'quan-lot-nu', 'gender' => 'nu'],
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
    <title>Thêm danh mục quần lót</title>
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
            <li>Quần lót nam</li>
            <li>Quần lót nữ</li>
        </ul>
        <p><a href='admin_products.php'>← Quay lại quản lý sản phẩm</a></p>
        <p><a href='product_form.php'>+ Thêm sản phẩm mới</a></p>
    </div>
</body>
</html>";
?>

