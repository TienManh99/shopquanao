<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$input = json_decode(file_get_contents('php://input'), true);

$email_phone = trim($input['email_phone'] ?? '');
$password    = $input['password'] ?? '';

if ($email_phone === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập email/số điện thoại và mật khẩu.']);
    exit;
}

try {
    $conn = get_db_connection();

    // Cho phép đăng nhập bằng email hoặc số điện thoại
    $stmt = $conn->prepare('SELECT id, full_name, phone_number, email, password_hash, role FROM users WHERE email = ? OR phone_number = ? LIMIT 1');
    $stmt->bind_param('ss', $email_phone, $email_phone);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Sai thông tin đăng nhập.']);
        exit;
    }

    // Lưu thông tin vào session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_phone'] = $user['phone_number'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['logged_in'] = true;

    echo json_encode([
        'success' => true,
        'message' => 'Đăng nhập thành công!',
        'user' => [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'phone_number' => $user['phone_number'],
            'role' => $user['role'],
        ],
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi server: ' . $e->getMessage()]);
}

