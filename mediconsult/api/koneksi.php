<?php
// Matikan error PHP biar gak ngerusak format JSON
error_reporting(0);

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_mediconsult';

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    // 🔥 PERBAIKAN: Kirim JSON error, jangan die() biasa
    echo json_encode([
        "status" => "error", 
        "message" => "Database Connection Failed: " . mysqli_connect_error()
    ]);
    exit;
}
?>