<?php
include 'koneksi.php';
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['id_pengirim']) && isset($data['id_penerima']) && isset($data['pesan'])) {
    $pengirim = (int)$data['id_pengirim'];
    $penerima = (int)$data['id_penerima'];
    $pesan    = mysqli_real_escape_string($con, $data['pesan']);

    // 🔥 LOGIKA BARU: CEK STATUS SESI DULU 🔥
    // Kita cari di tabel konsultasi, apakah pasangan ini statusnya 'Active'?
    // (Cek bolak-balik id_pasien/id_dokter biar aman)
    $cek_sesi = mysqli_query($con, "
        SELECT * FROM tb_konsultasi 
        WHERE ((id_pasien = $pengirim AND id_dokter = $penerima) 
           OR (id_pasien = $penerima AND id_dokter = $pengirim))
        AND status_sesi = 'Active'
    ");

    // Kalau TIDAK ADA sesi active, tolak!
    if (mysqli_num_rows($cek_sesi) == 0) {
        echo json_encode(["status" => "error", "message" => "Sesi belum aktif! Tunggu konfirmasi dokter."]);
        exit;
    }

    // Kalau AMAN (Active), baru simpan chat
    $sql = "INSERT INTO tb_chat (id_pengirim, id_penerima, pesan, tipe_pengirim) VALUES ($pengirim, $penerima, '$pesan', 'pasien')";
    
    if (mysqli_query($con, $sql)) {
        echo json_encode(["status" => "success", "message" => "Pesan terkirim"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal kirim"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
?>