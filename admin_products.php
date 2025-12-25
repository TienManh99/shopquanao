<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();

// Lấy danh sách sản phẩm + danh mục
$sql = "
    SELECT p.id, p.name, p.price, p.gender, p.status, c.name AS category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
";
$result = $conn->query($sql);
$products = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm - WShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 20px 40px; }
        .admin-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
        .admin-table { width:100%; border-collapse:collapse; background:#fff; }
        .admin-table th, .admin-table td { padding:8px 10px; border-bottom:1px solid #eee; font-size:14px; text-align:left; }
        .admin-table th { background:#fafafa; }
        .badge { padding:2px 8px; border-radius:10px; font-size:12px; }
        .badge-on { background:#e6ffed; color:#008000; }
        .badge-off { background:#ffecec; color:#c00; }
        .btn { padding:6px 10px; border-radius:4px; border:none; cursor:pointer; font-size:13px; text-decoration:none; }
        .btn-primary { background:#111; color:#fff; }
        .btn-edit { background:#007bff; color:#fff; }
        .btn-delete { background:#dc3545; color:#fff; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <div>
            <a href="index.php" class="btn" style="background:#6c757d; color:#fff; margin-bottom:10px; display:inline-block;">← Trang chủ</a>
            <h2 style="margin:10px 0 0 0;">Quản lý sản phẩm quần áo</h2>
        </div>
        <a class="btn btn-primary" href="product_form.php">+ Thêm sản phẩm</a>
    </div>

    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Giới tính</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo (int)$p['id']; ?></td>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                <td><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</td>
                <td><?php echo htmlspecialchars(strtoupper($p['gender'])); ?></td>
                <td>
                    <?php if ($p['status']): ?>
                        <span class="badge badge-on">Đang bán</span>
                    <?php else: ?>
                        <span class="badge badge-off">Ẩn</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a class="btn btn-edit" href="product_form.php?id=<?php echo (int)$p['id']; ?>">Sửa</a>
                    <a class="btn btn-delete" href="product_delete.php?id=<?php echo (int)$p['id']; ?>"
                       onclick="return confirm('Xóa sản phẩm này?');">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>


