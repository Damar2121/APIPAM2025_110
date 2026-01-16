<?php
// Matikan error warning
error_reporting(0);
header('Content-Type: application/json');
include 'koneksi.php';

$id_pasien = (int)$_GET['id_pasien']; 

// 🔥 PERBAIKAN: Tambahkan 'd.harga_konsul' di query
$query = mysqli_query($con, "
    SELECT DISTINCT d.id_dokter, d.nama_dokter, d.spesialisasi, d.status_online, d.harga_konsul
    FROM tb_dokter d
    JOIN tb_chat c ON (c.id_pengirim = d.id_dokter OR c.id_penerima = d.id_dokter)
    WHERE c.id_pengirim = $id_pasien OR c.id_penerima = $id_pasien
");

$data = [];
while($row = mysqli_fetch_assoc($query)) {
    // Convert ID Dokter ke string biar Android aman
    $row['id_dokter'] = (string)$row['id_dokter'];
    
    // Pastikan harga ada isinya, kalau null kasih "0"
    $row['harga_konsul'] = $row['harga_konsul'] ?? "0"; 
    
    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);
?>  