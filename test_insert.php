<?php
require "api/db.php";

$stmt = $pdo->prepare("INSERT INTO size_history (brand, model, gender, height, weight, waist, size_label, fit_type, note)
VALUES ('TestBrand', 'TestModel', 'male', 170, 60, 78, 'M', 'Regular Fit', 'Test berhasil')");
$stmt->execute();

echo "Insert OK. ID: " . $pdo->lastInsertId();
