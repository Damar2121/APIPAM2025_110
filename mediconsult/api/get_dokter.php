<?php
// Matikan error reporting biar gak ngerusak format JSON kalau ada warning kecil
error_reporting(0); 

header('Content-Type: application/json');
include 'koneksi.php';

// Cek koneksi dulu
if (!$con) {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal koneksi database"
    ]);
    exit;
}

// Query ambil data dokter
$query = "SELECT * FROM tb_dokter";
$result = mysqli_query($con, $query);

if (!$result) {
    // Kalau query error, kirim pesan error JSON (Bukan teks PHP)
    echo json_encode([
        "status" => "error", 
        "message" => "Query Error: " . mysqli_error($con)
    ]);
    exit;
}

$response = array();

while($row = mysqli_fetch_assoc($result)){
    $response[] = array(
        "id_dokter" => $row['id_dokter'],
        "nama_dokter" => $row['nama_dokter'],
        
        // PENTING: Sesuaikan dengan nama kolom di Database kamu!
        "spesialisasi" => $row['spesialisasi'], 
        "harga_konsul" => $row['harga_konsul'], 
        
        "foto" => $row['foto'],
        "status_online" => $row['status_online']
    );
}

// Kirim hasil akhir
echo json_encode(array("status" => "success", "data" => $response));
?>