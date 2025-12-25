<?php
require_once __DIR__ . '/db.php';

$conn = get_db_connection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;

// Lấy danh mục
$cats = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

$product = [
    'name' => '',
    'category_id' => $cats[0]['id'] ?? 0,
    'price' => 0,
    'description' => '',
    'main_image' => '',
    'gender' => 'unisex',
    'status' => 1,
];

if ($isEdit) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $product = $row;
    } else {
        die('Không tìm thấy sản phẩm.');
    }
}

// Xử lý submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $main_image = trim($_POST['main_image'] ?? '');
    $gender = $_POST['gender'] ?? 'unisex';
    $status = isset($_POST['status']) ? 1 : 0;

    if ($name === '' || $category_id === 0) {
        $error = 'Vui lòng nhập tên sản phẩm và chọn danh mục.';
    } else {
        if ($isEdit) {
            $stmt = $conn->prepare("
                UPDATE products
                SET category_id = ?, name = ?, price = ?, description = ?, main_image = ?, gender = ?, status = ?
                WHERE id = ?
            ");
            $stmt->bind_param('isdsssii', $category_id, $name, $price, $description, $main_image, $gender, $status, $id);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO products (category_id, name, price, description, main_image, gender, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param('isdsssi', $category_id, $name, $price, $description, $main_image, $gender, $status);
        }

        $stmt->execute();
        header('Location: admin_products.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $isEdit ? 'Sửa' : 'Thêm'; ?> sản phẩm - WShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 20px 40px; max-width: 720px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display:block; font-weight:bold; margin-bottom:4px; }
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea,
        .form-group select {
            width:100%;
            padding:8px;
            border:1px solid #ccc;
            border-radius:4px;
            font-size:14px;
        }
        .btn { padding:8px 14px; border-radius:4px; border:none; cursor:pointer; font-size:14px; }
        .btn-primary { background:#111; color:#fff; }
        .btn-secondary { background:#ccc; color:#000; text-decoration:none; }
        .error { color:#c00; margin-bottom:10px; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2><?php echo $isEdit ? 'Sửa' : 'Thêm'; ?> sản phẩm</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="name">Tên sản phẩm</label>
            <input type="text" id="name" name="name" required
                   value="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <div class="form-group">
            <label for="category_id">Danh mục</label>
            <select id="category_id" name="category_id" required>
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo (int)$c['id']; ?>"
                        <?php echo $c['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="price">Giá (VNĐ)</label>
            <input type="number" id="price" name="price" min="0" step="1000"
                   value="<?php echo htmlspecialchars($product['price']); ?>">
        </div>

        <div class="form-group">
            <label for="gender">Giới tính</label>
            <select id="gender" name="gender">
                <option value="nam" <?php echo $product['gender'] === 'nam' ? 'selected' : ''; ?>>Nam</option>
                <option value="nu" <?php echo $product['gender'] === 'nu' ? 'selected' : ''; ?>>Nữ</option>
                <option value="unisex" <?php echo $product['gender'] === 'unisex' ? 'selected' : ''; ?>>Unisex</option>
            </select>
        </div>

        <div class="form-group">
            <label for="main_image">Ảnh (đường dẫn trong thư mục images/)</label>
            <input type="text" id="main_image" name="main_image"
                   placeholder="vd: images/ao1.jpg"
                   value="<?php echo htmlspecialchars($product['main_image']); ?>">
        </div>

        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" name="description" rows="4"><?php
                echo htmlspecialchars($product['description']);
            ?></textarea>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="status" value="1" <?php echo $product['status'] ? 'checked' : ''; ?>>
                Đang bán (hiển thị)
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="admin_products.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

</body>
</html>


