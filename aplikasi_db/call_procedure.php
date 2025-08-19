<?php
if (isset($_POST['call_procedure'])) {
    // Koneksi ke database
    $servername = "localhost";
    $username = "root"; // Sesuaikan dengan username database Anda
    $password = ""; // Sesuaikan dengan password database Anda
    $dbname = "web_php"; // Sesuaikan dengan nama database Anda

    // Membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Memanggil prosedur tersimpan
    $sql = "CALL getToken()";

    if ($conn->query($sql) === TRUE) {
        echo "Token berhasil dihasilkan.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Menutup koneksi
    $conn->close();
}
?>
