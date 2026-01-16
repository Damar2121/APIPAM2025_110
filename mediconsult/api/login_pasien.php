<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data JSON dari Android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['email']) && isset($data['password'])) {
    
    // Bersihkan email dari karakter aneh (SQL Injection Prevention)
    $email = mysqli_real_escape_string($con, $data['email']);
    
    // Ambil password mentah dari inputan user
    $pass = $data['password']; 

    // 1. CARI USER BERDASARKAN EMAIL SAJA
    // (Jangan pakai AND password=... di query, karena password di DB itu Hash)
    $query = mysqli_query($con, "SELECT * FROM tb_pasien WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    // 2. VERIFIKASI PASSWORD
    // Fungsi ini otomatis mengecek apakah $pass cocok dengan Hash di database
    if ($user && password_verify($pass, $user['password'])) {
        
        // LOGIN SUKSES
        echo json_encode([
            "status" => "success",
            "message" => "Login Berhasil",
            "data" => [
                // Pastikan tipe datanya aman buat Android
                "id_pasien" => (string)$user['id_pasien'], 
                "nama_lengkap" => $user['nama_lengkap'],
                "saldo_wallet" => (int)$user['saldo_wallet']
            ]
        ]);
        
    } else {
        // LOGIN GAGAL (Email gak ketemu ATAU Password salah)
        echo json_encode(["status" => "error", "message" => "Email atau Password Salah!"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
?>