<?php
// includes/db.php

$host = "localhost";
$user = "root";     // Username default XAMPP
$pass = "";         // Password default XAMPP (kosong)
$dbname = "db_numanke";

// Opsional: timpa kredensial khusus server produksi jika file db.config.php ada
if (file_exists(__DIR__ . '/db.config.php')) {
    include __DIR__ . '/db.config.php';
}

// Nonaktifkan exception ketat mysqli (PHP 8.1+) agar halaman tetap aman & memakai fallback jika DB offline
mysqli_report(MYSQLI_REPORT_OFF);

$conn = null;
try {
    $conn = @new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        error_log("Koneksi ke database gagal: " . $conn->connect_error);
    }
} catch (Throwable $e) {
    error_log("Exception koneksi database: " . $e->getMessage());
    $conn = null;
}
?>