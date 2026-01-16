<?php
session_start();
// 1. Cek Login
if (!isset($_SESSION['id_dokter'])) {
    header("location: login.php");
    exit;
}

include '../api/koneksi.php';
$id_dokter = $_SESSION['id_dokter'];

// ============================================================
// 🔥 LOGIC TOMBOL AKSI (TERIMA / TOLAK / SELESAI) + REFUND DANA
// ============================================================
if(isset($_GET['aksi']) && isset($_GET['id_konsul'])){
    $id_k = (int)$_GET['id_konsul']; 
    $status = $_GET['aksi']; // 'Active', 'Done', 'Cancel'
    
    // --- 💰 LOGIKA REFUND DANA (KALAU DITOLAK) ---
    if ($status == 'Cancel') {
        // 1. Ambil ID Pasien & Harga Dokter dari data konsultasi ini
        // Kita JOIN tb_konsultasi sama tb_dokter buat dapet harganya
        $query_cek = "SELECT k.id_pasien, d.harga_konsul 
                      FROM tb_konsultasi k 
                      JOIN tb_dokter d ON k.id_dokter = d.id_dokter 
                      WHERE k.id_konsultasi = $id_k";
                      
        $hasil_cek = mysqli_query($con, $query_cek);
        $data_refund = mysqli_fetch_assoc($hasil_cek);

        if ($data_refund) {
            $id_pasien_refund = $data_refund['id_pasien'];
            $jumlah_refund = $data_refund['harga_konsul'];

            // 2. Balikin duit ke dompet pasien (saldo + harga)
            $query_refund = "UPDATE tb_pasien 
                             SET saldo_wallet = saldo_wallet + $jumlah_refund 
                             WHERE id_pasien = $id_pasien_refund";
            mysqli_query($con, $query_refund);
        }
    }
    // -----------------------------------------------------

    // Update status konsultasi jadi Active/Done/Cancel
    mysqli_query($con, "UPDATE tb_konsultasi SET status_sesi='$status' WHERE id_konsultasi=$id_k");
    
    // Refresh halaman
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Dokter - MediConsult</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #FAFAFA; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: auto; }
        
        /* Style Kartu */
        .card { background: white; padding: 20px; margin-bottom: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border: 1px solid #f0f0f0; transition: 0.3s; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(106, 27, 154, 0.1); border-color: #E1BEE7; }
        
        /* Style Tombol */
        .btn { padding: 10px 16px; text-decoration: none; border-radius: 8px; color: white; margin-left: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s; display: inline-block; }
        .btn:hover { opacity: 0.9; }
        .btn-acc { background: linear-gradient(135deg, #4CAF50, #66BB6A); box-shadow: 0 4px 10px rgba(76, 175, 80, 0.3); }   /* Hijau Segar */
        .btn-reject { background: #e57373; color: white; } /* Merah Soft */
        .btn-chat { background: linear-gradient(135deg, #AB47BC, #8E24AA); box-shadow: 0 4px 10px rgba(171, 71, 188, 0.3); }   /* Violet */
        .btn-harga { background: #7B1FA2; }  /* Ungu Tua */
        
        h3 { border-bottom: 2px solid #F3E5F5; padding-bottom: 10px; margin-top: 40px; color: #6A1B9A; font-weight: 700; }
        
        .dashboard-header { 
            background: linear-gradient(135deg, #6A1B9A, #8E24AA); 
            color: white; 
            padding: 25px 30px; 
            border-radius: 15px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
            box-shadow: 0 10px 20px rgba(106, 27, 154, 0.2);
        }
        .dashboard-header h2 { margin: 0; font-size: 24px; }
    </style>
</head>
<body>

<div class="container">
    <div class="dashboard-header">
        <h2>👨‍⚕️ Panel Dr. <?php echo $_SESSION['nama_dokter']; ?></h2>
        <div>
            <a href="atur_harga.php" class="btn btn-harga">💰 Atur Harga</a>
            <a href="logout.php" class="btn btn-reject">Logout</a>
        </div>
    </div>

    <h3>⏳ Permintaan Konsultasi Baru</h3>
    <?php
    $q_pending = mysqli_query($con, "SELECT k.*, p.nama_lengkap 
        FROM tb_konsultasi k 
        JOIN tb_pasien p ON k.id_pasien = p.id_pasien 
        WHERE k.id_dokter=$id_dokter AND k.status_sesi='Pending' 
        ORDER BY k.tgl_booking DESC");
    
    if(mysqli_num_rows($q_pending) > 0) {
        while($row = mysqli_fetch_assoc($q_pending)){
            echo "<div class='card'>
                    <div>
                        <b>".$row['nama_lengkap']."</b><br>
                        <small>Booking Masuk: ".$row['tgl_booking']."</small>
                    </div>
                    <div>
                        <a href='?aksi=Active&id_konsul=".$row['id_konsultasi']."' class='btn btn-acc'>TERIMA</a>
                        <a href='?aksi=Cancel&id_konsul=".$row['id_konsultasi']."' class='btn btn-reject' onclick=\"return confirm('Tolak pasien ini? Saldo akan dikembalikan.')\">TOLAK</a>
                    </div>
                  </div>";
        }
    } else {
        echo "<p style='color:gray'>Belum ada booking baru.</p>";
    }
    ?>

    <h3>💬 Konsultasi Aktif</h3>
    <?php
    $q_active = mysqli_query($con, "SELECT k.*, p.nama_lengkap 
        FROM tb_konsultasi k 
        JOIN tb_pasien p ON k.id_pasien = p.id_pasien 
        WHERE k.id_dokter=$id_dokter AND k.status_sesi='Active' 
        ORDER BY k.tgl_booking DESC");
    
    if(mysqli_num_rows($q_active) > 0) {
        while($row = mysqli_fetch_assoc($q_active)){
            echo "<div class='card'>
                    <div><b>".$row['nama_lengkap']."</b></div>
                    <div>
                        <a href='chat_room.php?id_pasien=".$row['id_pasien']."' class='btn btn-chat'>CHAT</a>
                        <a href='?aksi=Done&id_konsul=".$row['id_konsultasi']."' class='btn btn-reject' onclick=\"return confirm('Akhiri sesi ini?')\">SELESAI</a>
                    </div>
                  </div>";
        }
    } else {
        echo "<p style='color:gray'>Tidak ada sesi aktif.</p>";
    }
    ?>
</div>

</body>
</html>