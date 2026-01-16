<?php
session_start();

// 1. CEK LOGIN (KEAMANAN)
if (!isset($_SESSION['id_dokter'])) {
    header("location: login.php");
    exit;
}

include '../api/koneksi.php';

// 2. AMBIL ID DOKTER DARI SESSION
$id_dokter = $_SESSION['id_dokter'];

// Ambil ID Pasien dari URL
$id_pasien = isset($_GET['id_pasien']) ? (int)$_GET['id_pasien'] : 0;

// ==========================================
// LOGIC AJAX (HANDLE REQUEST DARI JAVASCRIPT)
// ==========================================

// A. KIRIM PESAN BIASA
if (isset($_POST['ajax_kirim'])) {
    $pesan = mysqli_real_escape_string($con, $_POST['pesan']);
    if (!empty($pesan)) {
        // REVISI: Tambahkan kolom 'tipe_pengirim' dengan nilai 'dokter'
        // Biar di Android terbaca sebagai chat LAWAN (Kiri)
        $sql = "INSERT INTO tb_chat (id_pengirim, id_penerima, pesan, tipe_pengirim) 
                VALUES ($id_dokter, $id_pasien, '$pesan', 'dokter')";
        mysqli_query($con, $sql);
    }
    echo "success";
    exit;
}

// B. KIRIM RESEP
if (isset($_POST['ajax_resep'])) {
    $resep = mysqli_real_escape_string($con, $_POST['resep']);
    if (!empty($resep)) {
        // 1. Simpan ke tabel resep
        $q_resep = "INSERT INTO tb_resep (id_pasien, id_dokter, daftar_obat, catatan) 
                    VALUES ($id_pasien, $id_dokter, '$resep', '-')";
        
        if(mysqli_query($con, $q_resep)){
            // 2. Kirim notif chat otomatis
            $chat_msg = "📋 [RESEP DOKTER]\n" . $resep;
            
            // REVISI: Tambahkan 'dokter' di sini juga!
            $sql_chat = "INSERT INTO tb_chat (id_pengirim, id_penerima, pesan, tipe_pengirim) 
                         VALUES ($id_dokter, $id_pasien, '$chat_msg', 'dokter')";
            
            mysqli_query($con, $sql_chat);
            echo "success";
        } else {
            echo "error: " . mysqli_error($con);
        }
    }
    exit;
}

// C. LOAD CHAT (POLLING)
if (isset($_GET['ajax_load'])) {
    // Ambil chat dua arah
    $chats = mysqli_query($con, "SELECT * FROM tb_chat 
        WHERE (id_pengirim=$id_dokter AND id_penerima=$id_pasien) 
        OR (id_pengirim=$id_pasien AND id_penerima=$id_dokter) 
        ORDER BY waktu ASC");

    while($c = mysqli_fetch_assoc($chats)){
        // Logika Tampilan di Web (Dokter)
        // Kalau pengirimnya SAYA (Dokter), taruh kanan (keluar)
        // Kalau tipe_pengirim 'dokter', berarti itu SAYA.
        $isMe = ($c['tipe_pengirim'] == 'dokter'); 
        
        $class = $isMe ? 'keluar' : 'masuk';
        $time = date('H:i', strtotime($c['waktu']));
        
        $msg = htmlspecialchars($c['pesan']);
        // Highlight kalau itu pesan resep
        if(strpos($msg, '[RESEP DOKTER]') !== false) {
            $msg = "<b>$msg</b>"; 
        }
        echo "<div class='bubble $class'>$msg<div class='time'>$time</div></div>";
    }
    exit;
}

// ==========================================
// TAMPILAN HTML UTAMA
// ==========================================

$q_pasien = mysqli_query($con, "SELECT nama_lengkap FROM tb_pasien WHERE id_pasien=$id_pasien");
$pasien = mysqli_fetch_assoc($q_pasien);
$nama_pasien = $pasien ? $pasien['nama_lengkap'] : 'Pasien';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat: <?php echo $nama_pasien; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #E1BEE7; margin: 0; display: flex; justify-content: center; height: 100vh; }
        .chat-container { width: 100%; max-width: 500px; background: #F3E5F5; display: flex; flex-direction: column; height: 100%; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        
        .header { 
            background: linear-gradient(135deg, #6A1B9A, #8E24AA); 
            color: white; 
            padding: 15px 20px; 
            font-weight: bold; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 10;
        }
        .header a { color: white; text-decoration: none; font-size: 24px; margin-right: 15px; }
        .header span { font-size: 18px; }
        
        .chat-box { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 10px; background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); /* Pattern halus opsional */ background-blend-mode: soft-light; background-color: #F3E5F5; }
        
        .bubble { padding: 12px 18px; border-radius: 12px; max-width: 75%; font-size: 15px; line-height: 1.4; word-wrap: break-word; box-shadow: 0 1px 3px rgba(0,0,0,0.1); position: relative; }
        .masuk { align-self: flex-start; background: white; border-bottom-left-radius: 2px; }
        .keluar { align-self: flex-end; background: #E1BEE7; border-bottom-right-radius: 2px; color: #4A148C; }
        .time { font-size: 10px; color: #999; text-align: right; margin-top: 5px; }
        
        .input-area { background: white; padding: 10px; display: flex; align-items: center; border-top: 1px solid #ddd; }
        input[type=text] { flex: 1; padding: 12px 20px; border-radius: 25px; border: 1px solid #ddd; outline: none; background: #FAFAFA; transition: 0.3s; }
        input[type=text]:focus { background: white; border-color: #AB47BC; }
        
        button { background: #6A1B9A; color: white; border: none; padding: 10px; margin-left: 10px; border-radius: 50%; cursor: pointer; width: 45px; height: 45px; transition: 0.2s; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        button:hover { transform: scale(1.1); background: #8E24AA; }

        /* MODAL RESEP */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 100;backdrop-filter: blur(2px); }
        .modal-content { background: white; padding: 25px; border-radius: 15px; width: 85%; max-width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        textarea { width: 100%; height: 100px; margin-bottom: 15px; padding: 15px; resize: none; border-radius: 8px; border: 1px solid #ddd; box-sizing: border-box; font-family: inherit; }
        .btn-resep { background: #FF9800; color: white; border: none; padding: 8px 15px; border-radius: 20px; cursor: pointer; font-size: 13px; margin-left: auto; width: auto; height: auto; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn-resep:hover { background: #F57C00; transform: none; }
    </style>
</head>
<body>

<div class="chat-container">
    <div class="header">
        <div>
            <a href="index.php">⬅</a>
            <span style="margin-left:10px;">👤 <?php echo $nama_pasien; ?></span>
        </div>
        <button class="btn-resep" onclick="openResep()">💊 Tulis Resep</button>
    </div>

    <div class="chat-box" id="box"></div>

    <form class="input-area" id="formChat">
        <input type="text" id="pesanInput" placeholder="Ketik pesan..." autocomplete="off" required>
        <button type="submit">➤</button>
    </form>
</div>

<div class="modal" id="modalResep">
    <div class="modal-content">
        <h3>💊 Tulis Resep Dokter</h3>
        <textarea id="inputResep" placeholder="Contoh: Paracetamol 3x1 sesudah makan..."></textarea>
        <div style="text-align: right;">
            <button onclick="closeResep()" style="background:gray; border-radius:5px; width:auto; height:auto; padding:8px; cursor:pointer; color:white; border:none;">Batal</button>
            <button onclick="kirimResep()" style="background:#008069; border-radius:5px; width:auto; height:auto; padding:8px; cursor:pointer; color:white; border:none;">Kirim Resep</button>
        </div>
    </div>
</div>

<script>
    const idPasien = "<?php echo $id_pasien; ?>";
    const chatBox = document.getElementById('box');
    
    // 1. Polling Chat (Update tiap 1 detik)
    function loadChat() {
        fetch(`chat_room.php?id_pasien=${idPasien}&ajax_load=1`)
            .then(r => r.text())
            .then(d => { 
                if(chatBox.innerHTML !== d) { 
                    chatBox.innerHTML = d; 
                    chatBox.scrollTop = chatBox.scrollHeight; 
                } 
            });
    }
    setInterval(loadChat, 1000);

    // 2. Kirim Chat Biasa
    document.getElementById('formChat').addEventListener('submit', function(e) {
        e.preventDefault();
        const p = document.getElementById('pesanInput').value;
        const fd = new FormData(); fd.append('ajax_kirim', 1); fd.append('pesan', p);
        
        fetch(`chat_room.php?id_pasien=${idPasien}`, { method:'POST', body:fd }).then(() => {
            document.getElementById('pesanInput').value = ''; 
            loadChat();
        });
    });

    // 3. Logic Modal Resep
    function openResep() { document.getElementById('modalResep').style.display = 'flex'; }
    function closeResep() { document.getElementById('modalResep').style.display = 'none'; }
    
    function kirimResep() {
        const r = document.getElementById('inputResep').value;
        if(!r) return alert("Isi resep dulu!");
        
        const fd = new FormData(); 
        fd.append('ajax_resep', 1); 
        fd.append('resep', r);
        
        fetch(`chat_room.php?id_pasien=${idPasien}`, { method:'POST', body:fd })
        .then(response => response.text())
        .then(result => {
            if(result.trim() == "success"){
                closeResep();
                document.getElementById('inputResep').value = '';
                loadChat();
                alert("Resep berhasil dikirim!");
            } else {
                alert("Gagal kirim resep: " + result);
            }
        });
    }
</script>

</body>
</html>