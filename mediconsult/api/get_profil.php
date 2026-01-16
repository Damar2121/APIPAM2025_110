<?php
header('Content-Type: application/json');
include 'koneksi.php';

if (isset($_GET['id_pasien'])) {
    $id = mysqli_real_escape_string($con, $_GET['id_pasien']);

    $q = mysqli_query($con, "SELECT * FROM tb_pasien WHERE id_pasien='$id'");
    $user = mysqli_fetch_assoc($q);

    if ($user) {
        echo json_encode([
            "status" => "success",
            "data" => [
                "id_pasien" => $user['id_pasien'],
                "nama_lengkap" => $user['nama_lengkap'],
                "email" => $user['email'],
                "no_hp" => $user['no_hp'],
                "alamat" => $user['alamat'],
                // Ini yang paling penting biar sinkron:
                "saldo_wallet" => (int)$user['saldo_wallet'] 
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "User tidak ditemukan"]);
    }
}
?>