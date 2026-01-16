<?php
session_start();
include '../api/koneksi.php';

// Kalau sudah login, lempar ke dashboard
if(isset($_SESSION['id_dokter'])){
    header("location: index.php");
    exit;
}

$error = "";

if(isset($_POST['login'])){
    $nama = mysqli_real_escape_string($con, $_POST['nama']); // Login pake Nama
    $pass = $_POST['pass'];

    $query = mysqli_query($con, "SELECT * FROM tb_dokter WHERE nama_dokter='$nama'");
    $cek = mysqli_fetch_assoc($query);

    // VERIFY HASH
    if($cek && password_verify($pass, $cek['password'])){
        $_SESSION['id_dokter'] = $cek['id_dokter'];
        $_SESSION['nama_dokter'] = $cek['nama_dokter'];
        header("location: index.php");
    } else {
        $error = "Nama atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dokter - Mediconsult</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #F3E5F5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(106, 27, 154, 0.1); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #4A148C; margin-bottom: 25px; font-weight: 700; }
        input[type=text], input[type=password] { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; transition: 0.3s; background: #FAFAFA; }
        input:focus { border-color: #AB47BC; outline: none; background: #fff; }
        button { width: 100%; padding: 15px; border: none; border-radius: 8px; background: linear-gradient(135deg, #6A1B9A, #8E24AA); color: white; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 10px rgba(106, 27, 154, 0.2); }
        button:hover { background: linear-gradient(135deg, #7B1FA2, #9C27B0); transform: translateY(-2px); }
        .alert-danger { background-color: #ffebee; color: #c62828; border: 1px solid #ffcdd2; padding: 15px; margin-bottom: 20px; border-radius: 8px; font-size: 14px; }
        a { color: #8E24AA; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>🔐 Login Area Dokter</h2>
    
    <?php if($error) echo "<div class='alert-danger'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="nama" placeholder="Masukkan Nama Lengkap Anda" required autocomplete="off">
        <input type="password" name="pass" placeholder="Password" required autocomplete="current-password">
        <button type="submit" name="login">MASUK KE PANEL</button>
    </form>
    
    <p style="margin-top: 20px; color: #666;">
        Belum terdaftar? <a href="register.php">Daftar Mitra Baru</a>
    </p>
</div>

</body>
</html>