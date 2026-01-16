<?php
header('Content-Type: application/json');
include 'koneksi.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['nama_lengkap']) && isset($data['email']) && isset($data['password'])) {
    
    $nama = mysqli_real_escape_string($con, $data['nama_lengkap']);
    $email = mysqli_real_escape_string($con, $data['email']);
    $hp = isset($data['no_hp']) ? $data['no_hp'] : '-';
    $alamat = isset($data['alamat']) ? $data['alamat'] : '-';
    
    // Password mentah dari Android
    $pass = $data['password']; 

    // 1. VALIDASI KEAMANAN (Backend juga harus ngecek)
    // Minimal 8 char, ada huruf & angka
    if (strlen($pass) < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/[0-9]/', $pass)) {
        echo json_encode(["status" => "error", "message" => "Password tidak aman (Min 8 char, Huruf + Angka)!"]);
        exit;
    }

    // 2. ENKRIPSI PASSWORD (WAJIB ADA INI) 🔥
    // Mengubah "rahasia123" jadi "$2y$10$eK7..."
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // 3. CEK EMAIL DUPLIKAT
    $cek = mysqli_query($con, "SELECT * FROM tb_pasien WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        echo json_encode(["status" => "error", "message" => "Email sudah terdaftar!"]);
        exit;
    }

    // 4. INSERT DATA (Simpan $hashed_pass, BUKAN $pass)
    $query = "INSERT INTO tb_pasien (nama_lengkap, email, no_hp, alamat, password, saldo_wallet) 
              VALUES ('$nama', '$email', '$hp', '$alamat', '$hashed_pass', 0)";
    
    if (mysqli_query($con, $query)) {
        echo json_encode(["status" => "success", "message" => "Register Berhasil"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal Register"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
?>