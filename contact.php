<?php
// Include koneksi database
require_once 'datasheet.php';

// Inisialisasi variabel
$status = "";
$message_text = "";

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = bersihkan_input($_POST['nama']);
    $email = bersihkan_input($_POST['email']);
    $pesan = bersihkan_input($_POST['message']);

    if (empty($nama) || empty($email) || empty($pesan)) {
        $status = "error";
        $message_text = "Semua field harus diisi!";
    } else {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $sql = "INSERT INTO contact (nama, email, pesan) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);

            if (mysqli_stmt_execute($stmt)) {
                $status = "success";
                $message_text = "Pesan berhasil dikirim! Terima kasih.";
            } else {
                $status = "error";
                $message_text = "Terjadi kesalahan: " . mysqli_error($koneksi);
            }
            mysqli_stmt_close($stmt);
        } else {
            $status = "error";
            $message_text = "Format email tidak valid!";
        }
    }
} else {
    $status = "error";
    $message_text = "Invalid request method!";
}

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notification</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* Notif bubble di pojok kanan bawah */
#notifBubble {
    position: fixed;
    bottom: 20px;
    right: 20px;
    min-width: 250px;
    max-width: 300px;
    padding: 15px 20px;
    border-radius: 12px;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    font-family: Arial, sans-serif;
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.5s ease;
    z-index: 9999;
}

#notifBubble.show {
    opacity: 1;
    transform: translateY(0);
}

.success-bubble { background-color: #28a745; }
.error-bubble { background-color: #dc3545; }

#notifBubble i {
    font-size: 24px;
}
#notifBubble p {
    margin: 0;
    font-size: 14px;
    line-height: 1.2;
}
</style>
</head>
<body>

<!-- Notif Bubble -->
<div id="notifBubble" class="<?php echo ($status === 'success') ? 'success-bubble' : 'error-bubble'; ?>">
    <i class="<?php echo ($status === 'success') ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'; ?>"></i>
    <p><?php echo $message_text; ?></p>
</div>

<script>
const bubble = document.getElementById('notifBubble');
// Tampilkan notif
setTimeout(() => {
    bubble.classList.add('show');
}, 100);

// Sembunyikan otomatis setelah 5 detik
setTimeout(() => {
    bubble.classList.remove('show');
}, 5100);

// Redirect ke halaman utama setelah 5 detik
setTimeout(() => {
    window.location.href = 'index.php#contact';
}, 5200);
</script>

</body>
</html>
