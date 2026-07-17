<?php
// ADD THIS AT THE VERY TOP for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
// ... rest of your code
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db_config.php';

// Read JSON body
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Invalid request data']);
    exit;
}

// Package details
$packages = [
    '1' => ['name' => 'Basic Campus Tour',            'price' => 5000],
    '2' => ['name' => 'Full Day Technical Visit',      'price' => 10000],
    '3' => ['name' => 'Overnight Stay + Workshop',     'price' => 15000],
    '4' => ['name' => 'Custom Industrial Training',    'price' => 20000],
    '5' => ['name' => 'Group Package (10+ students)',  'price' => 8000],
];

$pkg_id    = $data['package'] ?? '';
$pkg_name  = $packages[$pkg_id]['name']  ?? 'Unknown';
$pkg_price = $packages[$pkg_id]['price'] ?? 0;
$students  = intval($data['students'] ?? 1);
$total     = $pkg_price * $students;

// Sanitize
$name       = $conn->real_escape_string(trim($data['name']       ?? ''));
$email      = $conn->real_escape_string(trim($data['email']      ?? ''));
$phone      = $conn->real_escape_string(trim($data['phone']      ?? ''));
$college    = $conn->real_escape_string(trim($data['college']    ?? ''));
$year       = $conn->real_escape_string(trim($data['year']       ?? ''));
$meal       = $conn->real_escape_string(trim($data['meal']       ?? 'veg'));
$visit_date = $conn->real_escape_string(trim($data['visit_date'] ?? ''));
$message    = $conn->real_escape_string(trim($data['message']    ?? ''));

// Insert
$sql = "INSERT INTO registrations 
        (full_name, email, phone, college_name, year_of_study,
         package_id, package_name, num_students, meal_pref,
         visit_date, total_amount, special_message)
        VALUES 
        ('$name','$email','$phone','$college','$year',
         '$pkg_id','$pkg_name','$students','$meal',
         '$visit_date','$total','$message')";

if ($conn->query($sql)) {
    $new_id = $conn->insert_id;
    echo json_encode([
        'success' => true,
        'registration' => [
            'id'           => $new_id,
            'full_name'    => $name,
            'college_name' => $college,
            'package_name' => $pkg_name,
            'num_students' => $students,
            'total_amount' => number_format($total, 2),
            'visit_date'   => $visit_date,
            'meal_pref'    => $meal
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'DB Insert failed: ' . $conn->error]);
}

$conn->close();
?>