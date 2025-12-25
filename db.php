<?php
// Kết nối MySQL dùng mysqli, dùng chung cho login/register
// Cập nhật thông tin kết nối theo môi trường XAMPP của bạn
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'shop_db';

function get_db_connection(): mysqli
{
    static $conn = null;
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');

    return $conn;
}

