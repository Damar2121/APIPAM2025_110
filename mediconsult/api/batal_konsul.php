<?php
header('Content-Type: application/json');
include 'koneksi.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['id_konsul'])) {
    $id_k = (int)$data['id_konsul'];

    // 1. CEK DULU: Statusnya beneran 'Pending' gak?
    // Sekalian ambil harga konsultasi buat nominal refund
    $q = mysqli_query($con, "SELECT k.id_pasien, d.harga_konsul, k.status_sesi 
                             FROM tb_konsultasi k 
                             JOIN tb_dokter d ON k.id_dokter = d.id_dokter 
                             WHERE k.id_konsultasi = $id_k");
    $row = mysqli_fetch_assoc($q);

    if ($row && $row['status_sesi'] == 'Pending') {
        $id_p = $row['id_pasien'];
        $refund = $row['harga_konsul'];

        // 2. REFUND DUIT PASIEN
        mysqli_query($con, "UPDATE tb_pasien SET saldo_wallet = saldo_wallet + $refund WHERE id_pasien=$id_p");

        // 3. UBAH STATUS JADI 'CANCEL'
        mysqli_query($con, "UPDATE tb_konsultasi SET status_sesi='Cancel' WHERE id_konsultasi=$id_k");

        echo json_encode(["status" => "success", "message" => "Konsultasi dibatalkan. Saldo telah dikembalikan."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal membatalkan. Dokter mungkin sudah menerima."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data kurang"]);
}
?>