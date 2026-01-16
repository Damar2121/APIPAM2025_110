<?php
include 'koneksi.php';

$user1 = (int)$_GET['id_user1']; // REVISI: Int
$user2 = (int)$_GET['id_user2']; // REVISI: Int

$query = mysqli_query($con, "SELECT * FROM tb_chat 
    WHERE (id_pengirim = $user1 AND id_penerima = $user2) 
    OR (id_pengirim = $user2 AND id_penerima = $user1) 
    ORDER BY waktu ASC");

$chats = [];
while ($row = mysqli_fetch_assoc($query)) {
    $chats[] = $row;
}

echo json_encode(["status" => "success", "data" => $chats]);
?>