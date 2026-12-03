<?php
// api/save.php
// File ini berfungsi sebagai API untuk MENYIMPAN data hasil perhitungan size ke database

// Menentukan bahwa response API berupa JSON dengan encoding UTF-8
header('Content-Type: application/json; charset=utf-8');

// Mengecek apakah request menggunakan metode POST
// Jika bukan POST, tolak request (best practice REST API)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Status HTTP 405 = Method Not Allowed
    http_response_code(405);
    echo json_encode(['error'=>'Method not allowed']);
    exit;
}

// Memanggil koneksi database (PDO)
require __DIR__.'/db.php';

// Mengambil data yang dikirim dari frontend melalui metode POST
// Operator ?? digunakan untuk mencegah error jika data tidak dikirim
$brand  = $_POST['brand'] ?? '';
$model  = $_POST['model'] ?? '';
$gender = $_POST['gender'] ?? '';

// Validasi sederhana: memastikan nilai berupa angka
// Jika bukan angka, diisi null agar tidak merusak database
$height = is_numeric($_POST['height'] ?? null) ? (int)$_POST['height'] : null;
$weight = is_numeric($_POST['weight'] ?? null) ? (int)$_POST['weight'] : null;
$waist  = is_numeric($_POST['waist']  ?? null) ? (int)$_POST['waist']  : null;

// Hasil ukuran baju/celana yang telah dihitung sistem
$size = $_POST['size'] ?? '-';

// Deskripsi tambahan (opsional)
$desc = $_POST['description'] ?? '';

// Menyiapkan query INSERT menggunakan prepared statement
// Prepared statement mencegah SQL Injection
$stmt = $pdo->prepare(
    "INSERT INTO size_history 
    (brand, model, gender, height, weight, waist, size, description) 
    VALUES 
    (:brand, :model, :gender, :height, :weight, :waist, :size, :desc)"
);

// Menjalankan query dengan mengirimkan data ke parameter
$stmt->execute([
  ':brand'  => $brand,
  ':model'  => $model,
  ':gender' => $gender,
  ':height' => $height,
  ':weight' => $weight,
  ':waist'  => $waist,
  ':size'   => $size,
  ':desc'   => $desc
]);

// Mengembalikan response JSON ke frontend
// lastInsertId() digunakan untuk me
