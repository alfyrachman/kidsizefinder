<?php
// Mengambil parameter brand dari URL (GET)
// htmlspecialchars digunakan untuk mencegah XSS / script injection
$brand = htmlspecialchars($_GET['brand'] ?? '', ENT_QUOTES);

// Mengambil parameter model dari URL (GET)
$model = htmlspecialchars($_GET['model'] ?? '', ENT_QUOTES);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<!-- Encoding UTF-8 agar karakter Indonesia aman -->

<meta name="viewport" content="width=device-width,initial-scale=1">
<!-- Membuat tampilan responsif di perangkat mobile -->

<title>Input Data Anak</title>

<!-- Import Google Font Baloo 2 (ramah anak & friendly UI) -->
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">

<style>
/* ======================
   Variabel warna global
   ====================== */
:root{
  --accent:#FFB88C;        /* warna utama */
  --accent-dark:#FF9E6C;   /* aksen lebih gelap */
  --card-bg:#FFFFFF;      /* background card */
  --text:#4A3F35;         /* warna teks utama */
  --muted:#8B7A70;        /* warna teks sekunder */
  --page-bg:#FFFFFF;      /* background halaman */
}

/* Reset box sizing */
*{box-sizing:border-box}

/* ======================
   Styling body
   ====================== */
body{
  margin:0;
  font-family:'Baloo 2';
  background:var(--page-bg);
  display:flex;
  justify-content:center;
  padding:28px;
}

/* Wrapper agar konten di tengah */
.wrap{
  width:100%;
  max-width:420px;
}

/* Card utama */
.card{
  background:var(--card-bg);
  padding:24px;
  border-radius:20px;
  box-shadow:0 14px 40px rgba(0,0,0,0.06);
}

/* Logo / nama aplikasi */
.logo{
  font-size:22px;
  font-weight:800;
  color:var(--text);
  margin-bottom:8px;
}

/* Judul halaman */
.title{
  font-size:22px;
  font-weight:800;
  color:var(--text);
}

/* Deskripsi singkat */
.desc{
  color:var(--muted);
  font-size:14px;
  margin-bottom:12px;
}

/* Style input dan select */
.input, select{
  width:100%;
  padding:12px;
  border-radius:10px;
  border:1px solid rgba(0,0,0,0.06);
  margin-bottom:12px;
  background:#fff;
}

/* Layout dua kolom (tinggi & berat) */
.row{display:flex;gap:10px}
.col{flex:1}

/* Tombol aksi */
.actions{
  display:flex;
  justify-content:space-between;
  margin-top:12px;
}

/* Tombol kembali */
.btn-ghost{
  padding:10px 14px;
  border-radius:10px;
  background:#fff;
  border:1px solid rgba(0,0,0,0.08);
  font-weight:700;
  color:var(--text);
  text-decoration:none;
}

/* Tombol submit */
.btn-primary{
  padding:10px 16px;
  border-radius:10px;
  background:var(--accent);
  color:#fff;
  font-weight:800;
  border:0;
}

/* Kotak peringatan validasi */
.warn{
  background:#fff6e9;
  color:#b45309;
  padding:10px;
  border-radius:10px;
  border:1px solid #f7d9b5;
  display:none;
  margin-bottom:12px;
}
</style>
</head>

<body>
<div class="wrap">
  <div class="card">

    <!-- Nama aplikasi -->
    <div class="logo">Kid Size Finder</div>

    <!-- Judul halaman -->
    <h1 class="title">Masukkan data anak</h1>

    <!-- Deskripsi -->
    <p class="desc">
      Isi data yang akurat supaya rekomendasi tepat (usia opsional).
    </p>

    <!-- 
      Form input data anak
      method POST → data sensitif lebih aman
      onsubmit → validasi JavaScript sebelum dikirim
    -->
    <form id="kidForm" action="result.php" method="POST" onsubmit="return validateAndClamp()">

      <!-- Hidden input untuk membawa data brand & model -->
      <input type="hidden" name="brand" value="<?= $brand ?>">
      <input type="hidden" name="model" value="<?= $model ?>">

      <!-- Nama anak (opsional) -->
      <label style="font-weight:700">Nama Anak (opsional)</label>
      <input name="child_name" class="input" type="text" placeholder="Mis: Budi">

      <!-- Usia anak -->
      <label style="font-weight:700">Usia (tahun) (1–10)</label>
      <input id="age" name="age" class="input" type="number" min="1" max="10" placeholder="Mis: 4">

      <!-- Jenis kelamin (WAJIB) -->
      <label style="font-weight:700">Jenis Kelamin</label>
      <select id="gender" name="gender" class="input" required>
        <option value="">Pilih</option>
        <option value="male">Laki-laki</option>
        <option value="female">Perempuan</option>
      </select>

      <!-- Tinggi & berat badan -->
      <div class="row">
        <div class="col">
          <label style="font-weight:700">Tinggi Badan (cm)</label>
          <input id="height" name="height" class="input" type="number" min="50" max="150" placeholder="108" required>
        </div>
        <div class="col">
          <label style="font-weight:700">Berat Badan (kg)</label>
          <input id="weight" name="weight" class="input" type="number" min="3" max="60" placeholder="18" required>
        </div>
      </div>

      <!-- Lingkar pinggang -->
      <label style="font-weight:700">Lingkar Pinggang (cm)</label>
      <input id="waist" name="waist" class="input" type="number" min="30" max="80" placeholder="54" required>

      <!-- Kotak peringatan -->
      <div id="warnBox" class="warn"></div>

      <!-- Tombol aksi -->
      <div class="actions">
        <a class="btn-ghost" href="select-jeans.php">Previous</a>
        <button class="btn-primary" type="submit">CEK SIZE</button>
      </div>

      <p class="note">
        Catatan: sistem menolak input di luar rentang yang ditentukan.
      </p>
    </form>
  </div>
</div>

<script>
// Menampilkan pesan peringatan
function showWarn(msg){
  const box = document.getElementById('warnBox');
  box.style.display='block';
  box.innerText = msg;
}

// Menyembunyikan pesan peringatan
function hideWarn(){
  const box = document.getElementById('warnBox');
  box.style.display='none';
  box.innerText='';
}

// Fungsi validasi sebelum submit
function validateAndClamp(){
  hideWarn();

  let age    = document.getElementById('age').value;
  let height = document.getElementById('height').value;
  let weight = document.getElementById('weight').value;
  let waist  = document.getElementById('waist').value;

  // Validasi gender
  if(!document.getElementById('gender').value){
    showWarn('Pilih jenis kelamin dulu.');
    return false;
  }

  // Validasi field wajib
  if(!height || !weight || !waist){
    showWarn('Isi semua field angka yang diwajibkan.');
    return false;
  }

  // Konversi ke number
  age = Number(age); height = Number(height);
  weight = Number(weight); waist = Number(waist);

  // Tidak boleh negatif
  if(age < 0 || height < 0 || weight < 0 || waist < 0){
    showWarn('Nilai tidak boleh negatif.');
    return false;
  }

  // Validasi rentang logis
  if(age && (age < 1 || age > 10)){
    showWarn('Usia harus antara 1–10 tahun.');
    return false;
  }
  if(height < 50 || height > 150){
    showWarn('Tinggi harus 50–150 cm.');
    return false;
  }
  if(weight < 3 || weight > 60){
    showWarn('Berat harus 3–60 kg.');
    return false;
  }
  if(waist < 30 || waist > 80){
    showWarn('Lingkar pinggang harus 30–80 cm.');
    return false;
  }

  // Jika semua valid, form dikirim
  return true;
}
</script>
</body>
</html>
