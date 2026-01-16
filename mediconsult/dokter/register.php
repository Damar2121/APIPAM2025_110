<?php
include '../api/koneksi.php';

$sukses = ""; $error = "";

if(isset($_POST['daftar'])){
    $nama = mysqli_real_escape_string($con, $_POST['nama']); 
    $spes = mysqli_real_escape_string($con, $_POST['spes']); 
    $pass = $_POST['pass'];

    // VALIDASI PASSWORD
    if (strlen($pass) < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/[0-9]/', $pass)) {
        echo "<script>alert('Password minimal 8 karakter dan harus ada angka & huruf!');</script>";
    } else {
        // HASHING
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        $q = mysqli_query($con, "INSERT INTO tb_dokter (nama_dokter, spesialisasi, harga_konsul, status_online, password) VALUES ('$nama', '$spes', 50000, 1, '$hashed_pass')");
        
        if($q) echo "<script>alert('Berhasil! Silakan Login.'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Dokter - Mediconsult</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #e9eff5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #333; margin-bottom: 25px; }
        input[type=text], input[type=password] { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; transition: 0.3s; }
        input:focus { border-color: #007bff; outline: none; }
        button { width: 100%; padding: 15px; border: none; border-radius: 8px; background-color: #007bff; color: white; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #0056b3; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-size: 14px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        a { color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>👨‍⚕️ Daftar Mitra Dokter</h2>
    
    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if($sukses) echo "<div class='alert alert-success'>$sukses</div>"; ?>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap + Gelar (sebagai Username)" required autocomplete="off">
        <input type="text" name="spes" placeholder="Spesialisasi (cth: Umum, Anak)" required autocomplete="off">
        <input type="password" name="pass" placeholder="Password" required autocomplete="new-password">
        <button type="submit" name="daftar">DAFTAR SEKARANG</button>
    </form>
    
    <p style="margin-top: 20px; color: #666;">
        Sudah punya akun mitra? <a href="login.php">Login di sini</a>
    </p>
</div>

</body>
</html>