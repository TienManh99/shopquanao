<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo json_encode([
        'success' => true,
        'user' => [
            'id' => $_SESSION['user_id'],
            'full_name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'phone_number' => $_SESSION['user_phone'],
            'role' => $_SESSION['user_role'],
        ],
    ]);
} else {
    echo json_encode(['success' => false]);
}
?>

