<?php
// Meng-include file koneksi dan data handler
require_once '../aplikasi_db/koneksi.php';
require_once '../aplikasi_db/data/data_komentar.php';

// Konstanta nama tabel
define('token', 'token');

// Pesan hasil verifikasi
$verification_result = '';

// Jika ada token yang terkirim
if (isset($_POST['token'])) {
    // Ambil token dari formulir
    $input_token = $_POST['token'];

    // Query untuk memeriksa apakah token ada di database
    $sql = "SELECT COUNT(*) AS count FROM token WHERE kode_token = '$input_token'"; // Ganti nama_tabel dengan nama tabel Anda
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row["count"] > 0) {
            $verification_result = 'Token Valid. Komentar dapat diproses.';
        } else {
            $verification_result = 'Token Tidak Valid. Silakan coba lagi.';
        }
    } else {
        $verification_result = 'Terjadi kesalahan dalam memeriksa token.';
    }
}

// Mengarahkan kembali ke index.php setelah proses verifikasi selesai
header("Location: ../index.php?verification_result=" . urlencode($verification_result)."&token={$_POST['token']}");
exit();
?>
