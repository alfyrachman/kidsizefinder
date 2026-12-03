<?php
// ===============================
// KONFIGURASI DATABASE INFINITYFREE
// ===============================

// Host database dari InfinityFree
$dbHost = "sql100.infinityfree.com";

// Nama database (HARUS LENGKAP)
$dbName = "if0_40747407_kidsizefinderkids";

// Username database
$dbUser = "if0_40747407";

// Password database
$dbPass = "y0smxA9G4RPR";

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
