<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Pastikan parameter ada
if (isset($_GET['id_pasien']) && isset($_GET['id_dokter'])) {
    
    $id_p = (int)$_GET['id_pasien']; // Paksa jadi INT
    $id_d = (int)$_GET['id_dokter']; // Paksa jadi INT

    // Ambil data konsultasi TERAKHIR (Paling baru)
    // Kita urutkan berdasarkan id_konsultasi DESC (terbesar = terbaru)
    $query = "SELECT id_konsultasi, status_sesi FROM tb_konsultasi 
              WHERE id_pasien=$id_p AND id_dokter=$id_d 
              ORDER BY id_konsultasi DESC LIMIT 1";

    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        echo json_encode([
            "status" => "success",
            "session_status" => $row['status_sesi'], // Pending, Active, Done, Cancel
            "id_konsul" => (string)$row['id_konsultasi'] // Kirim sebagai String biar Android aman
        ]);
    } else {
        // Kalau belum pernah chat sama sekali
        echo json_encode([
            "status" => "success", 
            "session_status" => "none",
            "id_konsul" => null
        ]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Parameter kurang"]);
}
?>