<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // XAMPP default
define('DB_PASS', '');           // XAMPP default = empty
define('DB_NAME', 'roriri_visits');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'DB Connection failed: ' . $conn->connect_error]);
    exit;
}
$conn->set_charset('utf8mb4');
?>