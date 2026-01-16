<?php
include 'koneksi.php';
$id_pasien = (int)$_GET['id_pasien']; // REVISI: Int

$query = mysqli_query($con, "SELECT r.id_resep, r.daftar_obat as isi_resep, r.tanggal, d.nama_dokter 
                             FROM tb_resep r 
                             JOIN tb_dokter d ON r.id_dokter = d.id_dokter 
                             WHERE r.id_pasien = $id_pasien 
                             ORDER BY r.tanggal DESC");

$data = [];
while($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}
echo json_encode(["status" => "success", "data" => $data]);
?>