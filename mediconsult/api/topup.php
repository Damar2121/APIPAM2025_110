<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data JSON dari Android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['id_pasien']) && isset($data['jumlah'])) {
    
    $id = mysqli_real_escape_string($con, $data['id_pasien']);
    $jumlah = (int)$data['jumlah']; // Pastikan jadi angka

    // 1. UPDATE SALDO
    // Kita tambahkan saldo lama dengan jumlah baru
    $query = "UPDATE tb_pasien SET saldo_wallet = saldo_wallet + $jumlah WHERE id_pasien = '$id'";
    
    if (mysqli_query($con, $query)) {
        echo json_encode([
            "status" => "success", 
            "message" => "Top Up Berhasil Sebesar Rp $jumlah"
        ]);
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "Gagal Update Database"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error", 
        "message" => "Data tidak lengkap (Butuh id_pasien & jumlah)"
    ]);
}
?>