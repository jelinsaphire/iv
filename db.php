<?php
// ─────────────────────────────────────────────
//  Roriri Industrial Visit — DB Connection
//  File: db.php
// ─────────────────────────────────────────────

$host     = "localhost";
$user     = "root";       // XAMPP default username
$password = "";           // XAMPP default = empty password
$database = "roriri_iv";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "error"   => "DB connect ஆகல: " . $conn->connect_error
    ]));
}

$conn->set_charset("utf8");
?>