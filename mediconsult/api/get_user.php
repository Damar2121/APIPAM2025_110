<?php
header('Content-Type: application/json');
include 'koneksi.php';

if (isset($_GET['id_pasien'])) {
    $id = (int)$_GET['id_pasien']; // PAKSA JADI INT
    
    $query = mysqli_query($con, "SELECT * FROM tb_pasien WHERE id_pasien=$id");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        echo json_encode([
            "status" => "success",
            "data" => [
                "id_pasien" => (string)$user['id_pasien'], 
                "nama_lengkap" => $user['nama_lengkap'],
                "saldo_wallet" => (int)$user['saldo_wallet']
            ]
        ]);
    } else { echo json_encode(["status" => "error"]); }
}
?>