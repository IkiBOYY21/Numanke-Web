<?php
// includes/db.php

$http_host = $_SERVER['HTTP_HOST'] ?? '';
$is_local = (php_sapi_name() === 'cli' || stripos($http_host, 'localhost') !== false || stripos($http_host, '127.0.0.1') !== false || $http_host === '');

if ($is_local) {
    // Konfigurasi Lokal (XAMPP)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "db_numanke";
} else {
    // Konfigurasi Produksi (Hostinger - numanke.id)
    $host = "localhost";
    $user = "u226777494_numanke";
    $pass = "kata_sandi_database";
    $dbname = "u226777494_numanke";
}

// Dukungan file .env di root project (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
$env_file = __DIR__ . '/../.env';
if (file_exists($env_file)) {
    $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) continue;
        list($k, $v) = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if ($k === 'DB_HOST') $host = $v;
        elseif ($k === 'DB_DATABASE') $dbname = $v;
        elseif ($k === 'DB_USERNAME') $user = $v;
        elseif ($k === 'DB_PASSWORD') $pass = $v;
    }
}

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
    } else {
        // Pastikan tabel dasar otomatis tersedia jika DB baru dibuat di hosting
        $conn->query("CREATE TABLE IF NOT EXISTS `menu` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `kategori` varchar(100) NOT NULL DEFAULT 'Geprek Series',
            `description` text DEFAULT NULL,
            `price` decimal(10,2) NOT NULL DEFAULT 0.00,
            `image_url` varchar(255) DEFAULT 'default.png',
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->query("CREATE TABLE IF NOT EXISTS `orders` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `customer_name` varchar(100) NOT NULL,
            `customer_phone` varchar(20) NOT NULL,
            `customer_address` text DEFAULT NULL,
            `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
            `status` varchar(50) DEFAULT 'Menunggu',
            `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->query("CREATE TABLE IF NOT EXISTS `order_items` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `order_id` int(11) NOT NULL,
            `menu_id` int(11) DEFAULT NULL,
            `menu_name` varchar(255) DEFAULT NULL,
            `quantity` int(11) NOT NULL DEFAULT 1,
            `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
            PRIMARY KEY (`id`),
            KEY `order_id` (`order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
} catch (Throwable $e) {
    error_log("Exception koneksi database: " . $e->getMessage());
    $conn = null;
}
?>