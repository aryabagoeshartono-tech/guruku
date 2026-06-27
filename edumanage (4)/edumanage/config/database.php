<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "edumanage";

// Mengaktifkan error reporting agar jika ada query salah langsung ketahuan
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($conn, "utf8mb4");
} catch (Exception $e) {
    die("Koneksi ke database EduManage gagal: " . $e->getMessage());
}
?>