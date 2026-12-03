<?php
// Menghubungkan file ini ke database MySQL
// Menggunakan PDO
// Semua query INSERT & SELECT di bawah bergantung ke baris ini
require "api/db.php";

// Mengambil data dari form input-body.php
// trim() → buang spasi berlebih
// (int) → pastikan data angka, bukan string / script
$brand      = trim($_POST['brand'] ?? '');
$model      = trim($_POST['model'] ?? '');
$child_name = trim($_POST['child_name'] ?? '');
$gender     = $_POST['gender'] ?? '';
$age        = isset($_POST['age']) ? (int)$_POST['age'] : null;
$height     = isset($_POST['height']) ? (int)$_POST['height'] : 0;
$weight     = isset($_POST['weight']) ? (int)$_POST['weight'] : 0;
$waist      = isset($_POST['waist']) ? (int)$_POST['waist'] : 0;

// Mengecek ulang data di backend
// Mencegah user bypass validasi JavaScript
// Menjamin data masuk ke algoritma masuk akal)
$errors = [];
if ($age !== null && ($age < 1 || $age > 10)) $errors[] = "Usia harus antara 1–10 tahun.";
if ($height < 50 || $height > 150) $errors[] = "Tinggi harus 50–150 cm.";
if ($weight < 3 || $weight > 60) $errors[] = "Berat harus 3–60 kg.";
if ($waist < 30 || $waist > 80) $errors[] = "Lingkar pinggang harus 30–80 cm.";
if (!in_array($gender, ['male','female'])) $errors[] = "Jenis kelamin tidak valid.";
// Menampilkan error dalam HTML sederhana
// Menghentikan eksekusi kode
// Mencegah data salah diproses & disimpan
if (!empty($errors)){
    echo "<!doctype html><html lang='id'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Error</title></head><body style='font-family:Arial,sans-serif;padding:24px;line-height:1.6;'><h2>Terjadi Kesalahan</h2>";
    foreach($errors as $e) echo "<p style='color:#b91c1c;font-weight:700;'>".htmlspecialchars($e)."</p>";
    echo "<a href='input-body.php' style='display:inline-block;margin-top:12px;padding:8px 12px;background:#eee;border-radius:8px;text-decoration:none;'>Kembali</a></body></html>";
    exit;
}

/* -----------------------------
   KIDS SIZE LOGIC (numeric)
------------------------------*/
// Menentukan ukuran dasar
// Parameter utama: tinggi badan
// Tinggi = faktor paling stabil untuk size anak
function sizeByHeight($h){
    if ($h < 90)  return 2;
    if ($h < 100) return 3;
    if ($h < 110) return 4;
    if ($h < 120) return 5;
    if ($h < 130) return 6;
    if ($h < 135) return 7;
    if ($h < 140) return 8;
    return 10;
}
// Menyesuaikan size berdasarkan postur tubuh
// Menggunakan rasio berat / tinggi
// Kurus → size turun
// Berisi → size naik
function adjustByWeight($n,$weight,$height){
    if ($height<=0) return $n;
    $ratio = $weight / ($height * 0.42);
    if ($ratio < 1.25) $n -= 1;
    else if ($ratio > 1.55) $n += 1;
    return max(2,min(10,$n));
}
// Koreksi akhir berdasarkan lingkar pinggang
// Pinggang kecil → size turun
// Pinggang besar → size naik
function adjustByWaist($n,$waist){
    if ($waist < 48) $n -= 1;
    if ($waist > 60) $n += 1;
    return max(2,min(10,$n));
}
// Mengubah angka size → teks ramah user
// Contoh: 6 → Size 6 (6–7 tahun)
function sizeLabel($n){
    $map = [
        2=>"Size 2 (1–2 tahun)", 3=>"Size 3 (2–3 tahun)",
        4=>"Size 4 (3–4 tahun)", 5=>"Size 5 (4–6 tahun)",
        6=>"Size 6 (6–7 tahun)", 7=>"Size 7 (7–8 tahun)",
        8=>"Size 8 (8–9 tahun)", 10=>"Size 10 (9–10 tahun)"
    ];
    return $map[$n] ?? "Size ?";
}
// Memberikan rekomendasi jenis celana
function recommendPants($sizeNum, $weight, $height, $waist) {
    $ratio = $height > 0 ? $weight / ($height * 0.42) : 1.4;
    $build = 'normal';
    if ($ratio < 1.25) $build = 'slim';
    if ($ratio > 1.55) $build = 'chubby';

    if ($sizeNum <= 3) {
        $type = "Celana pendek (shorts) dengan pinggang elastis — nyaman untuk bermain.";
    } elseif ($sizeNum <= 5) {
        $type = "Jogger anak / chino elastis dengan pinggang karet + tali.";
    } elseif ($sizeNum <= 8) {
        $type = "Denim ringan / cargo anak — kuat untuk aktivitas sehari-hari.";
    } else {
        $type = "Jeans regular atau chino regular dengan opsi waistband adjustable.";
    }

    $notes = [];
    if ($build === 'slim')   $notes[] = "Cenderung kurus — pilih potongan ramping.";
    if ($build === 'chubby') $notes[] = "Cenderung berisi — pilih pinggang elastis atau adjustable.";
    if ($waist > 60)         $notes[] = "Lingkar pinggang besar — pilih waistband adjustable.";
    if ($waist < 44)         $notes[] = "Lingkar pinggang kecil — pilih tali pinggang atau karet kecil.";

    return [
        'type' => $type,
        'notes' => implode(" ", $notes)
    ];
}

/* Final size */
// Menggabungkan seluruh algoritma
// Menghasilkan 1 ukuran final
$base = sizeByHeight($height);
$afterW = adjustByWeight($base,$weight,$height);
$finalNum = adjustByWaist($afterW,$waist);
$finalLabel = sizeLabel($finalNum);

$rec = recommendPants($finalNum, $weight, $height, $waist);

$note = "Rekomendasi: {$finalLabel}. Cocok untuk tinggi {$height} cm & lingkar pinggang {$waist} cm.";

// Menyimpan hasil rekomendasi
// Menggunakan prepared statement
// Aman dari SQL Injection
$stmt = $pdo->prepare("
    INSERT INTO size_history 
    (brand, model, child_name, gender, height, weight, waist, size_label, fit_type, note)
    VALUES (:brand,:model,:child_name,:gender,:height,:weight,:waist,:size_label,'Kids Fit',:note)
");

$stmt->execute([
  ':brand'=>$brand,
  ':model'=>$model,
  ':child_name'=>$child_name,
  ':gender'=>$gender,
  ':height'=>$height,
  ':weight'=>$weight,
  ':waist'=>$waist,
  ':size_label'=>$finalLabel,
  ':note'=>$note
]);

$id = $pdo->lastInsertId();

// Menampilkan 10 data terakhir
// Membuktikan sistem benar-benar menyimpan data
$history = $pdo->query("SELECT * FROM size_history ORDER BY id DESC LIMIT 10")->fetchAll();

/* helper to extract short size safely */
// Mengambil angka size saja dari label
// Dipakai di bagian “Recent”
// Biar tampilan ringkas
function extractSize($label) {
    if (preg_match('/\d+/', $label, $m)) return $m[0];
    if (preg_match('/[A-Z]/', $label, $m)) return $m[0];
    return $label;
}

/* choose illustration based on gender */
// Menampilkan ilustrasi sesuai gender
$illustration = "assets/home-illustration.png"; // fallback
if ($gender === "male")  $illustration = "assets/boy.png";
if ($gender === "female") $illustration = "assets/girl.png";
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Hasil — Kid Size Finder</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{
  --accent:#FFB88C;
  --accent-dark:#FF9E6C;
  --card-bg:#FFFFFF;
  --text:#4A3F35;
  --muted:#8B7A70;
}
*{box-sizing:border-box}
body{
  margin:0;
  font-family:'Baloo 2', cursive;
  background: linear-gradient(180deg, #FFF8F2 0%, #FFF2E8 100%);
  display:flex;
  justify-content:center;
  padding:32px;
}
.wrapper{width:100%;max-width:1100px}
.result-card{
  background:var(--card-bg);
  border-radius:24px;
  padding:28px;
  box-shadow:0 22px 40px rgba(0,0,0,0.06);
  display:grid;
  grid-template-columns: 1fr 420px; /* kiri content, kanan image */
  gap:28px;
  align-items:start;
}
.brand{font-weight:800;font-size:26px;color:var(--text);margin-bottom:8px}
.left .title{font-size:20px;font-weight:800;color:var(--text);text-align:left}
.avatar{width:84px;height:84px;border-radius:50%;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;margin:14px 0}
.box{background:#fff;border-radius:12px;padding:14px;border:1px solid rgba(0,0,0,0.04);margin-top:12px}
.row{display:flex;justify-content:space-between;padding:6px 0}
.actions{display:flex;gap:12px;margin-top:12px}
.btn{padding:10px 14px;border-radius:12px;font-weight:800;text-decoration:none;display:inline-block}
.btn-ghost{background:#fff;border:1px solid rgba(0,0,0,0.06);color:var(--text)}
.btn-primary{background:var(--accent);color:#fff;border:0}
.recommend{background:#fff;border-radius:12px;padding:12px;border:1px solid rgba(0,0,0,0.04);margin-top:12px}
.recent-list{margin-top:18px}
.history-item{background:#fff;border:1px solid rgba(0,0,0,0.04);padding:10px;border-radius:10px;margin-bottom:10px}
.right-illustration{display:flex;align-items:center;justify-content:center}
.right-illustration img{width:100%;border-radius:14px;object-fit:contain;box-shadow:0 12px 30px rgba(0,0,0,0.06);}

/* responsive */
@media(max-width:980px){
  .result-card{grid-template-columns:1fr; padding:20px}
  .right-illustration{order:-1} /* image on top for small screens */
}
.small{font-size:13px;color:var(--muted)}
</style>
</head>
<body>
<div class="wrapper">
  <div class="result-card">

    <!-- LEFT: content -->
    <div class="left">
      <div class="brand">Kid Size Finder</div>

      <div class="title">HASIL REKOMENDASI</div>

      <div class="avatar"><?= htmlspecialchars($finalNum) ?></div>

      <div class="box">
        <strong>DATA ANAK</strong>
        <div class="row"><span>Nama</span><span><?= htmlspecialchars($child_name ?: '-') ?></span></div>
        <div class="row"><span>Usia</span><span><?= $age !== null ? htmlspecialchars($age).' th' : '-' ?></span></div>
        <div class="row"><span>Tinggi</span><span><?= htmlspecialchars($height) ?> cm</span></div>
        <div class="row"><span>Berat</span><span><?= htmlspecialchars($weight) ?> kg</span></div>
        <div class="row"><span>Lingkar pinggang</span><span><?= htmlspecialchars($waist) ?> cm</span></div>
      </div>

      <div class="recommend">
        <strong>COCOK UNTUK</strong>
        <p style="margin:8px 0 0;"><?= htmlspecialchars($note) ?></p>
      </div>

      <div class="recommend">
        <strong>REKOMENDASI CELANA</strong>
        <p style="margin:8px 0 0;"><?= htmlspecialchars($rec['type']) ?></p>
        <?php if(!empty($rec['notes'])): ?>
          <div class="small" style="margin-top:8px;color:var(--muted)"><?= htmlspecialchars($rec['notes']) ?></div>
        <?php endif; ?>
      </div>

      <div class="actions">
        <a class="btn btn-ghost" href="input-body.php?brand=<?= urlencode($brand) ?>&model=<?= urlencode($model) ?>">Previous</a>
        <a class="btn btn-primary" href="index.php">Home</a>
      </div>

      <div class="recent-list">
        <h4 style="margin:14px 0 8px;color:var(--text)">Recent</h4>
        <?php foreach($history as $h):
            $short = extractSize($h['size_label']);
        ?>
          <div class="history-item">
    <?php
        // konversi gender dari DB
        $g = $h['gender'] === 'male' ? 'Laki-laki' : 'Perempuan';
    ?>
    <strong><?= htmlspecialchars($h['child_name'] ?: '-') ?> (<?= $g ?>)</strong><br>

    <span class="small">
        Size <?= htmlspecialchars($short) ?> • 
        <?= htmlspecialchars($h['height']) ?> cm • 
        <?= htmlspecialchars($h['weight']) ?> kg • 
        <?= htmlspecialchars($h['waist']) ?> cm
    </span><br>

    <small class="small" style="color:#999">
        <?= htmlspecialchars($h['created_at']) ?>
    </small>
</div>

        <?php endforeach; ?>
      </div>
    </div>

    <!-- RIGHT: illustration -->
    <div class="right-illustration">
      <img src="<?= htmlspecialchars($illustration) ?>" alt="Ilustrasi anak" />
    </div>

  </div>
</div>
</body>
</html>
