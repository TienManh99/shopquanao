<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

// Nhận dữ liệu JSON từ fetch
$input = json_decode(file_get_contents('php://input'), true);

$full_name = trim($input['full_name'] ?? '');
$phone     = trim($input['phone_number'] ?? '');
$email     = trim($input['email'] ?? '');
$password  = $input['password'] ?? '';

if ($full_name === '' || $phone === '' || $email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đủ thông tin.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email không hợp lệ.']);
    exit;
}

try {
    $conn = get_db_connection();

    // Kiểm tra email đã tồn tại
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email đã được đăng ký.']);
        exit;
    }
    $stmt->close();

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    $insert = $conn->prepare('INSERT INTO users (full_name, phone_number, email, password_hash, role) VALUES (?, ?, ?, ?, "user")');
    $insert->bind_param('ssss', $full_name, $phone, $email, $passwordHash);
    $insert->execute();

    echo json_encode(['success' => true, 'message' => 'Đăng ký thành công! Hãy đăng nhập.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi server: ' . $e->getMessage()]);
}

