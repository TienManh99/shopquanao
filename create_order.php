<?php
session_start();
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

// Chỉ chấp nhận POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Lấy dữ liệu JSON từ request body
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

// Validate dữ liệu đầu vào
if (empty($data['shipping']['fullName']) || 
    empty($data['shipping']['phone']) || 
    empty($data['shipping']['email']) || 
    empty($data['shipping']['address']) ||
    empty($data['cart']) || 
    !is_array($data['cart']) || 
    count($data['cart']) === 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Thiếu thông tin bắt buộc']);
    exit;
}

try {
    $conn = get_db_connection();
    $conn->begin_transaction();
    
    // Lấy user_id nếu đã đăng nhập
    $user_id = null;
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        $user_id = $_SESSION['user_id'];
    }
    
    // Tạo mã đơn hàng (format: ORD + YYYYMMDD + số thứ tự 3 chữ số)
    $order_code = generateOrderCode($conn);
    
    // Tính tổng tiền
    $total_amount = 0;
    foreach ($data['cart'] as $item) {
        if (isset($item['price']) && isset($item['quantity'])) {
            $total_amount += floatval($item['price']) * intval($item['quantity']);
        }
    }
    
    // Lấy thông tin từ form
    $shipping = $data['shipping'];
    $payment_method = $data['payment'] ?? 'cod';
    $use_coolcash = isset($data['useCoolcash']) && $data['useCoolcash'] ? 1 : 0;
    $coolcash_used = isset($data['coolcashUsed']) ? floatval($data['coolcashUsed']) : 0;
    $is_gift = isset($data['isGift']) && $data['isGift'] ? 1 : 0;
    $referral_code = $data['referralCode'] ?? null;
    
    // Tính CoolCash được tích lũy (1% tổng tiền)
    $coolcash_earned = floor($total_amount * 0.01);
    
    // Giảm giá nếu sử dụng CoolCash
    if ($use_coolcash && $coolcash_used > 0) {
        $total_amount = max(0, $total_amount - $coolcash_used);
    }
    
    // Lưu đơn hàng
    $stmt = $conn->prepare("
        INSERT INTO orders (
            user_id, order_code, 
            shipping_full_name, shipping_phone, shipping_email, 
            shipping_address, shipping_province, shipping_note, shipping_salutation,
            total_amount, payment_method, 
            call_other_recipient, require_vat_invoice, 
            is_gift, use_coolcash, coolcash_used, coolcash_earned,
            referral_code, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    
    $call_other = isset($shipping['callOther']) && $shipping['callOther'] ? 1 : 0;
    $require_vat = isset($shipping['requireVatInvoice']) && $shipping['requireVatInvoice'] ? 1 : 0;
    $salutation = $shipping['salutation'] ?? null;
    
    // Prepare bind parameters (18 parameters total)
    $province = $shipping['province'] ?? null;
    $note = $shipping['note'] ?? null;
    
    // Format: i=1, s=9, d=1, s=1, i=4, d=2, s=1 = 19 chars but we need 18 params
    // Let me count: i(1) + s(9) + d(1) + s(1) + i(4) + d(2) + s(1) = 19 chars, 18 params
    // Actually: i + 9s + d + s + 4i + 2d + s = 1+9+1+1+4+2+1 = 19
    // Wait, let me recount the format string: "issssssssdssiiidds"
    // Position: 1i, 2-10s (9s), 11d, 12-13s (2s), 14-17i (4i), 18-19d (2d), 20s = 20 chars!
    // But we have 18 params, so format should be 18 chars
    // Let me recount params: 1-9 (9), 10-11 (2), 12-15 (4), 16-17 (2), 18 (1) = 18
    // Format should match: i + 8s + d + s + 4i + 2d + s = issssssssdssiiidds (wait, that's 19)
    // Let me just use the correct format: "isssssssssdssiiidds" - no wait
    
    // Correct format: 18 parameters
    // 1. user_id (i)
    // 2-10. 9 strings (s): order_code, fullName, phone, email, address, province, note, salutation, payment_method  
    // 11. total_amount (d)
    // 12-13. 2 ints (i): call_other, require_vat
    // 14-15. 2 ints (i): is_gift, use_coolcash
    // 16-17. 2 doubles (d): coolcash_used, coolcash_earned
    // 18. referral_code (s)
    
    // Format: issssssssdssiiidds (18 chars = 1i + 8s + 1d + 1s + 4i + 2d + 1s)
    $stmt->bind_param(
        "issssssssdssiiidds",
        $user_id,
        $order_code,
        $shipping['fullName'],
        $shipping['phone'],
        $shipping['email'],
        $shipping['address'],
        $province,
        $note,
        $salutation,
        $total_amount,
        $payment_method,
        $call_other,
        $require_vat,
        $is_gift,
        $use_coolcash,
        $coolcash_used,
        $coolcash_earned,
        $referral_code
    );
    
    $stmt->execute();
    $order_id = $conn->insert_id;
    $stmt->close();
    
    // Lưu chi tiết đơn hàng (order_items)
    $stmt = $conn->prepare("
        INSERT INTO order_items (
            order_id, product_id, product_name, product_image, 
            product_price, quantity, size, subtotal
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($data['cart'] as $item) {
        if (!isset($item['id']) || !isset($item['price']) || !isset($item['quantity'])) {
            continue;
        }
        
        $product_id = intval($item['id']);
        $product_name = $item['name'] ?? 'Sản phẩm';
        $product_image = $item['image'] ?? null;
        $product_price = floatval($item['price']);
        $quantity = intval($item['quantity']);
        $size = $item['size'] ?? null;
        $subtotal = $product_price * $quantity;
        
        // Validate product_id tồn tại
        $check_stmt = $conn->prepare("SELECT id FROM products WHERE id = ? AND status = 1");
        $check_stmt->bind_param("i", $product_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $check_stmt->close();
        
        if ($result->num_rows === 0) {
            continue; // Bỏ qua sản phẩm không tồn tại
        }
        
        $stmt->bind_param(
            "iissdisd",
            $order_id,
            $product_id,
            $product_name,
            $product_image,
            $product_price,
            $quantity,
            $size,
            $subtotal
        );
        
        $stmt->execute();
    }
    
    $stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Đặt hàng thành công!',
        'order_id' => $order_id,
        'order_code' => $order_code,
        'total_amount' => $total_amount
    ]);
    
} catch (Exception $e) {
    if ($conn->in_transaction()) {
        $conn->rollback();
    }
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi khi tạo đơn hàng: ' . $e->getMessage()
    ]);
    
    error_log("Error creating order: " . $e->getMessage());
}

// Hàm tạo mã đơn hàng tự động
function generateOrderCode($conn) {
    $date = date('Ymd');
    $prefix = 'ORD' . $date;
    
    // Tìm mã đơn hàng lớn nhất trong ngày
    $stmt = $conn->prepare("
        SELECT order_code FROM orders 
        WHERE order_code LIKE ? 
        ORDER BY order_code DESC 
        LIMIT 1
    ");
    
    $like_pattern = $prefix . '%';
    $stmt->bind_param("s", $like_pattern);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    
    if ($result->num_rows === 0) {
        // Chưa có đơn hàng nào trong ngày, bắt đầu từ 001
        $sequence = 1;
    } else {
        $last_code = $result->fetch_assoc()['order_code'];
        // Lấy 3 chữ số cuối và tăng lên 1
        $last_sequence = intval(substr($last_code, -3));
        $sequence = $last_sequence + 1;
    }
    
    // Format: ORD + YYYYMMDD + số thứ tự 3 chữ số (ví dụ: ORD20250101001)
    return $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);
}
?>

