<?php
try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;dbname=sizefinder;charset=utf8mb4",
        "root",
        "",  // kalau root kamu ada password → isi di sini
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    echo "Koneksi DB: 🔥 BERHASIL 🔥";
} catch (Exception $e) {
    echo "Koneksi GAGAL: " . $e->getMessage();
}
