<?php
session_start();
require_once __DIR__ . '/db.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    header('Location: orders.php');
    exit;
}

$conn = get_db_connection();

// Lấy thông tin đơn hàng
$orderQuery = "
    SELECT o.*, 
           u.full_name as user_name,
           u.email as user_email
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
";

$stmt = $conn->prepare($orderQuery);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Kiểm tra quyền: chỉ chủ đơn hàng hoặc admin mới xem được
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$isAdmin = $isLoggedIn && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
$isOwner = $isLoggedIn && isset($_SESSION['user_id']) && $order['user_id'] == $_SESSION['user_id'];

if (!$isAdmin && !$isOwner) {
    header('Location: index.php');
    exit;
}

// Lấy chi tiết sản phẩm trong đơn hàng
$itemsQuery = "SELECT * FROM order_items WHERE order_id = ?";
$itemsStmt = $conn->prepare($itemsQuery);
$itemsStmt->bind_param("i", $order_id);
$itemsStmt->execute();
$itemsResult = $itemsStmt->get_result();
$items = $itemsResult->fetch_all(MYSQLI_ASSOC);
$itemsStmt->close();

// Format ngày đặt hàng
$orderDate = date('d/m/Y H:i', strtotime($order['created_at']));

// Trạng thái đơn hàng
$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$statusColors = [
    'pending' => '#ffc107',
    'confirmed' => '#17a2b8',
    'processing' => '#007bff',
    'shipping' => '#28a745',
    'completed' => '#28a745',
    'cancelled' => '#dc3545'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng #<?php echo htmlspecialchars($order['order_code']); ?> - WShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-detail-container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 20px;
        }
        .order-detail-header {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .order-code-title {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 20px;
        }
        .order-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 20px;
        }
        .info-section h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .info-item {
            margin-bottom: 10px;
            font-size: 14px;
        }
        .info-item strong {
            display: inline-block;
            width: 120px;
            color: #666;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            color: white;
        }
        .order-items-section {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .order-item-row {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .order-item-row:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }
        .item-info {
            flex: 1;
        }
        .item-name {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .item-details {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .item-price {
            font-weight: bold;
            color: #e74c3c;
            font-size: 16px;
        }
        .order-summary {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .summary-row:last-child {
            border-bottom: none;
            font-size: 20px;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 10px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="order-detail-container">
    <a href="<?php echo $isAdmin ? 'admin_orders.php' : 'orders.php'; ?>" class="btn-back">← Quay lại</a>
    
    <div class="order-detail-header">
        <div class="order-code-title">Đơn hàng #<?php echo htmlspecialchars($order['order_code']); ?></div>
        <div style="margin-bottom: 20px;">
            <span class="status-badge" style="background: <?php echo $statusColors[$order['status']]; ?>;">
                <?php echo $statusLabels[$order['status']]; ?>
            </span>
        </div>
        
        <div class="order-info-grid">
            <div class="info-section">
                <h3>Thông tin khách hàng</h3>
                <div class="info-item">
                    <strong>Họ tên:</strong>
                    <span><?php echo htmlspecialchars($order['shipping_full_name']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Số điện thoại:</strong>
                    <span><?php echo htmlspecialchars($order['shipping_phone']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Email:</strong>
                    <span><?php echo htmlspecialchars($order['shipping_email']); ?></span>
                </div>
                <?php if ($order['user_name']): ?>
                <div class="info-item">
                    <strong>Người dùng:</strong>
                    <span><?php echo htmlspecialchars($order['user_name']); ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="info-section">
                <h3>Thông tin giao hàng</h3>
                <div class="info-item">
                    <strong>Địa chỉ:</strong>
                    <span><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                </div>
                <?php if ($order['shipping_province']): ?>
                <div class="info-item">
                    <strong>Tỉnh/Thành phố:</strong>
                    <span><?php echo htmlspecialchars($order['shipping_province']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($order['shipping_note']): ?>
                <div class="info-item">
                    <strong>Ghi chú:</strong>
                    <span><?php echo htmlspecialchars($order['shipping_note']); ?></span>
                </div>
                <?php endif; ?>
                <div class="info-item">
                    <strong>Hình thức thanh toán:</strong>
                    <span>
                        <?php 
                        $paymentMethods = [
                            'cod' => 'Thanh toán khi nhận hàng',
                            'bank_transfer' => 'Chuyển khoản ngân hàng',
                            'credit_card' => 'Thẻ tín dụng'
                        ];
                        echo $paymentMethods[$order['payment_method']] ?? $order['payment_method'];
                        ?>
                    </span>
                </div>
                <div class="info-item">
                    <strong>Ngày đặt hàng:</strong>
                    <span><?php echo $orderDate; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="order-items-section">
        <h3 style="margin-top: 0; margin-bottom: 20px;">Chi tiết sản phẩm</h3>
        <?php foreach ($items as $item): ?>
            <div class="order-item-row">
                <img src="<?php echo htmlspecialchars($item['product_image'] ?: 'https://via.placeholder.com/100'); ?>" 
                     alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                     class="item-image">
                <div class="item-info">
                    <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                    <div class="item-details">
                        Số lượng: <?php echo $item['quantity']; ?>
                        <?php if ($item['size']): ?>
                            | Size: <?php echo htmlspecialchars($item['size']); ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="item-price">
                    <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="order-summary">
        <h3 style="margin-top: 0; margin-bottom: 20px;">Tổng kết đơn hàng</h3>
        <div class="summary-row">
            <span>Tổng tiền sản phẩm:</span>
            <span><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</span>
        </div>
        <?php if ($order['coolcash_used'] > 0): ?>
        <div class="summary-row">
            <span>CoolCash đã sử dụng:</span>
            <span>-<?php echo number_format($order['coolcash_used'], 0, ',', '.'); ?>₫</span>
        </div>
        <?php endif; ?>
        <?php if ($order['coolcash_earned'] > 0): ?>
        <div class="summary-row">
            <span>CoolCash được tích lũy:</span>
            <span style="color: #28a745;">+<?php echo number_format($order['coolcash_earned'], 0, ',', '.'); ?> CoolCash</span>
        </div>
        <?php endif; ?>
        <div class="summary-row">
            <span>Thành tiền:</span>
            <span><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</span>
        </div>
    </div>
</div>

</body>
</html>

