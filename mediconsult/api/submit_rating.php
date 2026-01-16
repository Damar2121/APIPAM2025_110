<?php
header('Content-Type: application/json');
error_reporting(0); // <-- PENTING: Matikan warning PHP
include 'koneksi.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['id_konsul']) && isset($data['rating'])) {
    $id = (int)$data['id_konsul'];
    $rate = (int)$data['rating'];
    $review = isset($data['review']) ? mysqli_real_escape_string($con, $data['review']) : '-';

    // Update Rating & Ulasan
    $query = "UPDATE tb_konsultasi SET rating=$rate, ulasan='$review' WHERE id_konsultasi=$id";
    
    if (mysqli_query($con, $query)) {
        echo json_encode(["status" => "success", "message" => "Rating tersimpan"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal DB: ".mysqli_error($con)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
?>