<?php
session_start();
include '../api/koneksi.php'; 

// 1. Cek Login
if (!isset($_SESSION['id_dokter'])) {
    die("Harap login sebagai dokter terlebih dahulu.");
}

$id_dokter = $_SESSION['id_dokter'];
$pesan = "";

// 2. LOGIKA UPDATE HARGA
if (isset($_POST['update_harga'])) {
    $harga_baru = $_POST['harga'];
    
    // Update ke Database
    $queryUpdate = "UPDATE tb_dokter SET harga_konsul = '$harga_baru' WHERE id_dokter = '$id_dokter'";
    
    if (mysqli_query($con, $queryUpdate)) {
        $pesan = "✅ Harga berhasil diubah jadi Rp " . number_format($harga_baru);
    } else {
        $pesan = "❌ Gagal update: " . mysqli_error($con);
    }
}

// 3. AMBIL DATA DOKTER
$queryGet = "SELECT * FROM tb_dokter WHERE id_dokter = '$id_dokter'";
$result = mysqli_query($con, $queryGet);
$data = mysqli_fetch_assoc($result);
$harga_sekarang = $data['harga_konsul']; // Pastikan nama kolom sesuai DB (harga_konsul)
?>

<!DOCTYPE html>
<html>
<head>
    <title>Atur Harga Konsultasi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Atur Tarif Konsultasi</h4>
                </div>
                <div class="card-body">
                    
                    <?php if($pesan) { echo "<div class='alert alert-info'>$pesan</div>"; } ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Nama Dokter</label>
                            <input type="text" class="form-control" value="<?php echo $data['nama_dokter']; ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label>Harga Saat Ini</label>
                            <input type="text" class="form-control" value="Rp <?php echo number_format($harga_sekarang); ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Patok Harga Baru (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="Contoh: 150000" required>
                        </div>

                        <button type="submit" name="update_harga" class="btn btn-success w-100">SIMPAN HARGA BARU</button>
                    </form>
                    
                    <br>
                    <a href="index.php" class="btn btn-secondary w-100">⬅ Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>