<?php
header('Content-Type: application/json');
include 'koneksi.php';
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id_pasien'])) {
    $id_p = (int)$data['id_pasien']; // CAST INT
    $id_d = (int)$data['id_dokter']; // CAST INT
    $biaya = (int)$data['biaya'];

    // Cek Saldo
    $user = mysqli_fetch_assoc(mysqli_query($con, "SELECT saldo_wallet FROM tb_pasien WHERE id_pasien=$id_p"));
    
    if ($user['saldo_wallet'] >= $biaya) {
        // Cek Double Booking
        $cek = mysqli_query($con, "SELECT * FROM tb_konsultasi WHERE id_pasien=$id_p AND id_dokter=$id_d AND status_sesi IN ('Pending', 'Active')");
        if(mysqli_num_rows($cek) > 0) { echo json_encode(["status" => "error", "message" => "Sesi masih aktif!"]); exit; }

        // Potong Saldo & Insert
        mysqli_query($con, "UPDATE tb_pasien SET saldo_wallet = saldo_wallet - $biaya WHERE id_pasien=$id_p");
        
        // HANYA INSERT 3 KOLOM INI (ID KONSULTASI BIAR OTOMATIS)
        if(mysqli_query($con, "INSERT INTO tb_konsultasi (id_pasien, id_dokter, status_sesi) VALUES ($id_p, $id_d, 'Pending')")){
            echo json_encode(["status" => "success", "message" => "Booking Berhasil"]);
        } else {
            echo json_encode(["status" => "error", "message" => "DB Error"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Saldo Kurang"]);
    }
}
?>