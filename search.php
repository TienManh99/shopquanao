<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

$query = $_GET['q'] ?? '';
$query = trim($query);

if (empty($query)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập từ khóa tìm kiếm']);
    exit;
}

try {
    $conn = get_db_connection();
    $searchTerm = '%' . $query . '%';

    $sql = "
        SELECT p.*, c.name AS category_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.status = 1
          AND (p.name LIKE ? OR p.description LIKE ?)
        ORDER BY p.id DESC
        LIMIT 20
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'products' => $products,
        'count' => count($products)
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi tìm kiếm. Vui lòng thử lại sau.',
        'products' => [],
        'count' => 0
    ]);
}

