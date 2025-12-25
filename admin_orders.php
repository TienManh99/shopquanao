<?php
session_start();
require_once __DIR__ . '/db.php';

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$conn = get_db_connection();

// Lấy tất cả đơn hàng
$ordersQuery = "
    SELECT o.*, 
           u.full_name as user_name,
           u.email as user_email,
           COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id
    ORDER BY o.created_at DESC
";

$result = $conn->query($ordersQuery);
$orders = $result->fetch_all(MYSQLI_ASSOC);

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
    <title>Quản lý đơn hàng - WShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 100px auto 50px;
            padding: 20px 40px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 28px;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .orders-table th,
        .orders-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .orders-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        .orders-table tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .btn {
            padding: 6px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-confirm {
            background: #28a745;
            color: white;
        }
        .btn-confirm:hover {
            background: #218838;
        }
        .btn-cancel {
            background: #dc3545;
            color: white;
        }
        .btn-cancel:hover {
            background: #c82333;
        }
        .btn-view {
            background: #007bff;
            color: white;
        }
        .btn-view:hover {
            background: #0056b3;
        }
        .btn-back {
            background: #6c757d;
            color: white;
            margin-bottom: 15px;
        }
        .order-code {
            font-weight: 600;
            color: #007bff;
        }
        .customer-info {
            font-size: 13px;
            color: #666;
        }
        .total-amount {
            font-weight: 600;
            color: #e74c3c;
        }
        .no-orders {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <div>
            <a href="index.php" class="btn btn-back">← Trang chủ</a>
            <h1>Quản lý đơn hàng</h1>
        </div>
        <div>
            <span style="color: #666;">Tổng số đơn hàng: <strong><?php echo count($orders); ?></strong></span>
        </div>
    </div>

    <?php if (empty($orders)): ?>
        <div class="no-orders">
            <h2>Chưa có đơn hàng nào</h2>
            <p>Hiện tại chưa có đơn hàng nào được đặt.</p>
        </div>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Khách hàng</th>
                    <th>Thông tin liên hệ</th>
                    <th>Số sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): 
                    $orderDate = date('d/m/Y H:i', strtotime($order['created_at']));
                    $statusLabel = $statusLabels[$order['status']] ?? $order['status'];
                    $statusColor = $statusColors[$order['status']] ?? '#666';
                ?>
                    <tr>
                        <td>
                            <span class="order-code"><?php echo htmlspecialchars($order['order_code']); ?></span>
                        </td>
                        <td>
                            <div><strong><?php echo htmlspecialchars($order['shipping_full_name']); ?></strong></div>
                            <?php if ($order['user_name']): ?>
                                <div class="customer-info">User: <?php echo htmlspecialchars($order['user_name']); ?></div>
                            <?php else: ?>
                                <div class="customer-info">Khách vãng lai</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="customer-info">
                                <?php echo htmlspecialchars($order['shipping_phone']); ?><br>
                                <?php echo htmlspecialchars($order['shipping_email']); ?>
                            </div>
                        </td>
                        <td>
                            <?php echo $order['item_count']; ?> sản phẩm
                        </td>
                        <td>
                            <span class="total-amount"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</span>
                        </td>
                        <td>
                            <span class="status-badge" style="background: <?php echo $statusColor; ?>; color: white;">
                                <?php echo $statusLabel; ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $orderDate; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <?php if ($order['status'] === 'pending'): ?>
                                    <button class="btn btn-confirm" onclick="confirmOrder(<?php echo $order['id']; ?>)">
                                        Xác nhận
                                    </button>
                                    <button class="btn btn-cancel" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                        Hủy
                                    </button>
                                <?php elseif ($order['status'] === 'confirmed'): ?>
                                    <button class="btn" style="background: #007bff; color: white;" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'processing')">
                                        Xử lý
                                    </button>
                                <?php elseif ($order['status'] === 'processing'): ?>
                                    <button class="btn" style="background: #17a2b8; color: white;" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'shipping')">
                                        Giao hàng
                                    </button>
                                <?php elseif ($order['status'] === 'shipping'): ?>
                                    <button class="btn" style="background: #28a745; color: white;" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'completed')">
                                        Hoàn thành
                                    </button>
                                <?php endif; ?>
                                <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-view">
                                    Xem chi tiết
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
async function confirmOrder(orderId) {
    if (!confirm('Bạn có chắc muốn xác nhận đơn hàng này?')) {
        return;
    }
    
    try {
        const response = await fetch('update_order_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                order_id: orderId,
                status: 'confirmed'
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Đã xác nhận đơn hàng thành công!');
            location.reload();
        } else {
            alert('Lỗi: ' + result.message);
        }
    } catch (error) {
        console.error('Lỗi:', error);
        alert('Đã xảy ra lỗi khi xác nhận đơn hàng.');
    }
}

async function cancelOrder(orderId) {
    if (!confirm('Bạn có chắc muốn hủy đơn hàng này?')) {
        return;
    }
    
    try {
        const response = await fetch('update_order_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                order_id: orderId,
                status: 'cancelled'
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Đã hủy đơn hàng thành công!');
            location.reload();
        } else {
            alert('Lỗi: ' + result.message);
        }
    } catch (error) {
        console.error('Lỗi:', error);
        alert('Đã xảy ra lỗi khi hủy đơn hàng.');
    }
}

async function updateOrderStatus(orderId, status) {
    const statusLabels = {
        'processing': 'xử lý',
        'shipping': 'giao hàng',
        'completed': 'hoàn thành'
    };
    
    if (!confirm(`Bạn có chắc muốn chuyển đơn hàng sang trạng thái "${statusLabels[status] || status}"?`)) {
        return;
    }
    
    try {
        const response = await fetch('update_order_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                order_id: orderId,
                status: status
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Cập nhật trạng thái thành công!');
            location.reload();
        } else {
            alert('Lỗi: ' + result.message);
        }
    } catch (error) {
        console.error('Lỗi:', error);
        alert('Đã xảy ra lỗi khi cập nhật trạng thái.');
    }
}
</script>

</body>
</html>

