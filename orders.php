<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/db.php';

// Kiểm tra đăng nhập
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_id = $isLoggedIn ? (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null) : null;

if (!$isLoggedIn || !$user_id) {
    header('Location: index.php');
    exit;
}

try {
    $conn = get_db_connection();
    
    // Lấy danh sách đơn hàng của user
    $ordersQuery = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($ordersQuery);
    if (!$stmt) {
        throw new Exception("Lỗi chuẩn bị câu lệnh SQL: " . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (Exception $e) {
    error_log("Error in orders.php: " . $e->getMessage());
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn đặt hàng - WShop</title>
    <link rel="icon" type="image/png" href="images/logo4.png">
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 20px;
        }
        .orders-header {
            margin-bottom: 30px;
        }
        .orders-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .order-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .order-info {
            flex: 1;
        }
        .order-code {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        .order-date {
            color: #666;
            font-size: 14px;
        }
        .order-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-processing { background: #cfe2ff; color: #084298; }
        .status-shipping { background: #d4edda; color: #155724; }
        .status-completed { background: #d1e7dd; color: #0f5132; }
        .status-cancelled { background: #f8d7da; color: #842029; }
        .order-summary {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 15px;
        }
        .order-items {
            flex: 1;
        }
        .order-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        .order-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .order-item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        .order-item-info {
            flex: 1;
        }
        .order-item-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .order-item-details {
            color: #666;
            font-size: 14px;
        }
        .order-item-price {
            font-weight: bold;
            color: #e74c3c;
        }
        .order-total {
            text-align: right;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 4px;
        }
        .order-total-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .order-total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #e74c3c;
        }
        .order-actions {
            margin-top: 15px;
            text-align: right;
        }
        .btn-view-detail {
            background: #007bff;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-view-detail:hover {
            background: #0056b3;
        }
        .no-orders {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .no-orders-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .no-orders h2 {
            margin-bottom: 10px;
        }
        .no-orders p {
            color: #666;
            margin-bottom: 30px;
        }
        .btn-continue-shopping {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <a href="index.php" class="logo">
        <img src="images/logo4.png" alt="WShop">
    </a>
    <nav class="menu">
        <div class="nav-item"><a href="index.php">Trang chủ</a></div>
        <div class="nav-item"><a href="products.php?cat=ao-nam">Áo Nam</a></div>
        <div class="nav-item"><a href="products.php?cat=quan-nam">Quần Nam</a></div>
        <div class="nav-item"><a href="products.php?cat=ao-nu">Áo Nữ</a></div>
        <div class="nav-item"><a href="products.php?cat=quan-nu">Quần Nữ</a></div>
        <div class="nav-item"><a href="products.php?cat=the-thao-nam">Thể Thao</a></div>
    </nav>
    <div class="actions">
        <div class="search-wrapper">
            <input type="text" id="searchInput" placeholder="Tìm kiếm..." autocomplete="off">
            <span class="search-icon">🔍</span>
            <button class="search-close" id="searchClose" style="display: none;">×</button>
        </div>
        <a href="#" id="loginLink">Đăng nhập</a>
        <button id="accountBtn" style="display:none;">👤</button>
        <div class="cart-icon-wrapper">
            <a href="cart.php" id="cartIcon" class="cart-link">🛒</a>
            <span id="cartBadge" class="cart-badge" style="display: none;">0</span>
        </div>
    </div>
</header>

<!-- ACCOUNT PANEL -->
<div id="accountPanel" style="display:none; position:fixed; top:80px; right:20px; background:#fff; border:1px solid #ccc; padding:16px; z-index:1000; min-width:260px; box-shadow:0 4px 16px rgba(0,0,0,0.15);">
    <h3 style="margin-top:0;">Tài khoản</h3>
    <div><strong>Họ tên:</strong> <span id="accName"></span></div>
    <div><strong>Email:</strong> <span id="accEmail"></span></div>
    <div><strong>Điện thoại:</strong> <span id="accPhone"></span></div>
    <hr>
    <div>Điểm Tích lũy của bạn:</div>
    <div>Cấp độ khách hàng: <strong>SILVER</strong></div>
    <div id="accAdminLink" style="margin-top:8px; display:none;">
        <a href="admin_products.php" style="color:#000; font-weight:bold;">Quản lý quần áo</a><br>
        <a href="admin_orders.php" style="color:#28a745; font-weight:bold; margin-top:5px; display:inline-block;">📋 Quản lý đơn hàng</a>
    </div>
    <div style="margin-top:8px;">
        <a href="orders.php" style="color:#007bff; font-weight:bold;">📦 Xem đơn đặt hàng</a>
    </div>
    <div style="margin-top:8px;"><a href="#" id="accLogout">Đăng xuất</a></div>
</div>

<div class="orders-container">
    <div class="orders-header">
        <h1>Đơn đặt hàng của tôi</h1>
        <p>Tổng số: <strong><?php echo count($orders); ?></strong> đơn hàng</p>
    </div>

    <?php if (empty($orders)): ?>
        <div class="no-orders">
            <div class="no-orders-icon">📦</div>
            <h2>Chưa có đơn hàng nào</h2>
            <p>Bạn chưa có đơn hàng nào. Hãy bắt đầu mua sắm ngay!</p>
            <a href="products.php" class="btn-continue-shopping">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): 
            // Lấy chi tiết sản phẩm trong đơn hàng
            $itemsQuery = "SELECT * FROM order_items WHERE order_id = ?";
            $itemsStmt = $conn->prepare($itemsQuery);
            $itemsStmt->bind_param("i", $order['id']);
            $itemsStmt->execute();
            $itemsResult = $itemsStmt->get_result();
            $items = $itemsResult->fetch_all(MYSQLI_ASSOC);
            $itemsStmt->close();
            
            // Format ngày đặt hàng
            $orderDate = date('d/m/Y H:i', strtotime($order['created_at']));
            
            // Trạng thái đơn hàng
            $statusClass = 'status-' . $order['status'];
            $statusText = [
                'pending' => 'Chờ xử lý',
                'confirmed' => 'Đã xác nhận',
                'processing' => 'Đang xử lý',
                'shipping' => 'Đang giao hàng',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy'
            ];
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-info">
                        <div class="order-code"><?php echo htmlspecialchars($order['order_code']); ?></div>
                        <div class="order-date">Đặt hàng: <?php echo $orderDate; ?></div>
                        <div style="margin-top: 10px;">
                            <strong>Địa chỉ giao hàng:</strong><br>
                            <?php echo htmlspecialchars($order['shipping_full_name']); ?><br>
                            <?php echo htmlspecialchars($order['shipping_phone']); ?><br>
                            <?php echo htmlspecialchars($order['shipping_address']); ?>
                            <?php if ($order['shipping_province']): ?>
                                , <?php echo htmlspecialchars($order['shipping_province']); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <span class="order-status <?php echo $statusClass; ?>">
                            <?php echo $statusText[$order['status']] ?? $order['status']; ?>
                        </span>
                    </div>
                </div>

                <div class="order-summary">
                    <div class="order-items">
                        <?php foreach ($items as $item): ?>
                            <div class="order-item">
                                <img src="<?php echo htmlspecialchars($item['product_image'] ?: 'https://via.placeholder.com/80'); ?>" 
                                     alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                     class="order-item-image">
                                <div class="order-item-info">
                                    <div class="order-item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                    <div class="order-item-details">
                                        Số lượng: <?php echo $item['quantity']; ?>
                                        <?php if ($item['size']): ?>
                                            | Size: <?php echo htmlspecialchars($item['size']); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="order-item-price">
                                    <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-total">
                        <div class="order-total-label">Tổng tiền</div>
                        <div class="order-total-amount">
                            <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫
                        </div>
                        <?php if ($order['payment_method']): ?>
                            <div style="margin-top: 10px; font-size: 14px; color: #666;">
                                Hình thức thanh toán: 
                                <?php 
                                $paymentMethods = [
                                    'cod' => 'Thanh toán khi nhận hàng',
                                    'bank_transfer' => 'Chuyển khoản ngân hàng',
                                    'credit_card' => 'Thẻ tín dụng'
                                ];
                                echo $paymentMethods[$order['payment_method']] ?? $order['payment_method'];
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="order-actions">
                    <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn-view-detail">
                        Xem chi tiết
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
// Basic account panel functionality
const accountBtn = document.getElementById('accountBtn');
const accountPanel = document.getElementById('accountPanel');
const accName = document.getElementById('accName');
const accEmail = document.getElementById('accEmail');
const accPhone = document.getElementById('accPhone');
const accLogout = document.getElementById('accLogout');
const loginLinkHeader = document.getElementById('loginLink');

// Check session and update UI
async function checkSession() {
    try {
        const response = await fetch('check_session.php');
        const result = await response.json();
        
        if (result.success && result.user) {
            if (loginLinkHeader) loginLinkHeader.style.display = 'none';
            if (accountBtn) accountBtn.style.display = 'inline-block';
            if (accName) accName.textContent = result.user.full_name || '';
            if (accEmail) accEmail.textContent = result.user.email || '';
            if (accPhone) accPhone.textContent = result.user.phone_number || '';
        } else {
            if (loginLinkHeader) loginLinkHeader.style.display = 'inline-block';
            if (accountBtn) accountBtn.style.display = 'none';
        }
    } catch (error) {
        console.error('Lỗi kiểm tra session:', error);
    }
}

if (accountBtn) {
    accountBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (accountPanel) {
            accountPanel.style.display = accountPanel.style.display === 'none' ? 'block' : 'none';
        }
    });
}

if (accLogout) {
    accLogout.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
            await fetch('logout.php');
            window.location.href = 'index.php';
        } catch (error) {
            console.error('Lỗi đăng xuất:', error);
            window.location.href = 'index.php';
        }
    });
}

checkSession();
</script>

</body>
</html>

