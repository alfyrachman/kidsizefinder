<?php
// api/history.php
// File ini berfungsi sebagai API endpoint
// Tugasnya: mengirim data riwayat size dalam format JSON

// Menentukan response sebagai JSON dengan encoding UTF-8
header('Content-Type: application/json; charset=utf-8');

// Memanggil file koneksi database (PDO)
// __DIR__ memastikan path tetap aman walau file dipanggil dari folder lain
require __DIR__.'/db.php';

// Query SQL:
// Mengambil 50 data terbaru dari tabel size_history
// Data diurutkan berdasarkan waktu pembuatan (terbaru dulu)
$stmt = $pdo->query(
    "SELECT 
        id, 
        brand, 
        model, 
        gender, 
        height, 
        weight, 
        waist, 
        size, 
        description, 
        created_at 
     FROM size_history 
     ORDER BY created_at DESC 
     LIMIT 50"
);

// Mengambil seluruh hasil query ke dalam array associative
$rows = $stmt->fetchAll();

// Mengubah data array menjadi format JSON
// Data ini nantinya dikonsumsi oleh frontend (JS / fetch / AJAX)
echo json_encode($rows);
