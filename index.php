<!doctype html>
<!-- Menentukan tipe dokumen HTML5 -->
<html lang="id">
<head>
<meta charset="utf-8">
<!-- Encoding UTF-8 agar karakter bahasa Indonesia aman -->

<meta name="viewport" content="width=device-width,initial-scale=1">
<!-- Supaya tampilan responsif di HP dan tablet -->

<title>Kid SizeFinder — Temukan Ukuran Anak</title>
<!-- Judul halaman (muncul di tab browser) -->

<!-- Import font Google (Baloo 2) agar tampilan lebih ramah anak -->
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">

<style>
/* ======================
   Variabel warna global
   ====================== */
:root{
  --accent:#FFB88C;        /* warna utama (oranye pastel) */
  --accent-dark:#FF9E6C;   /* warna aksen lebih gelap */
  --card-bg:#FFFFFF;      /* warna kartu putih */
  --text:#4A3F35;         /* warna teks utama */
  --muted:#8B7A70;        /* warna teks sekunder */
  --page-bg:#FFFFFF;      /* background halaman */
}

/* Reset box sizing */
*{box-sizing:border-box}

/* ======================
   Styling body utama
   ====================== */
body{
  margin:0; 
  font-family:'Baloo 2', cursive;
  background: var(--page-bg);
  display:flex;
  justify-content:center;
  padding:28px;
  min-height:100vh;
  color:var(--text);
}

/* Wrapper utama agar konten di tengah */
.wrapper{
  width:100%;
  max-width:1100px;
  position:relative;
}

/* Blob background dimatikan agar halaman tetap putih */
.blob, .blob2{ display:none; }

/* ======================
   Card utama (kontainer)
   ====================== */
.card{
  position:relative;
  background:var(--card-bg);
  border-radius:28px;
  padding:32px;
  display:grid;
  grid-template-columns:420px 1fr; /* kiri gambar, kanan teks */
  gap:36px;
  box-shadow:0 22px 60px rgba(0,0,0,0.06);
  align-items:center;
}

/* Branding / judul kecil di pojok */
.brand{
  position:absolute;
  top:20px;
  left:28px;
  font-size:28px;
  font-weight:800;
  color:var(--text);
}

/* ======================
   Bagian ilustrasi
   ====================== */
.illustration{
  width:100%;
  border-radius:20px;
  overflow:hidden;
  background:white;
  box-shadow:0 10px 20px rgba(0,0,0,0.05);
}

.illustration img{
  width:100%;
  display:block;
}

/* ======================
   Bagian teks kanan
   ====================== */
.right h1{
  font-size:36px;
  margin:0 0 12px;
  color:var(--text);
}

.right p{
  margin:0 0 20px;
  color:var(--muted);
  font-size:16px;
}

/* Tombol utama */
.cta{
  padding:14px 22px;
  background:linear-gradient(90deg,var(--accent),var(--accent-dark));
  border:0;
  color:#fff;
  border-radius:14px;
  font-weight:800;
  cursor:pointer;
  box-shadow:0 10px 22px rgba(255,148,99,0.28);
}

/* Tombol alternatif (ghost button) */
.cta-ghost{
  background:transparent;
  color:var(--accent-dark);
  border:2px solid rgba(255,158,108,0.25);
  padding:10px 14px;
  border-radius:12px;
  font-weight:700;
  margin-left:12px;
}

/* ======================
   Responsive (HP)
   ====================== */
@media(max-width:900px){
  .card{grid-template-columns:1fr;padding:20px}
  .brand{left:18px;top:12px}
  .right h1{font-size:24px}
}
</style>
</head>

<body>
<div class="wrapper">

  <!-- Card utama sebagai konten utama halaman -->
  <div class="card" role="main">

    <!-- Nama aplikasi -->
    <div class="brand">Kid Size Finder</div>

    <!-- Ilustrasi halaman utama -->
    <div class="illustration" aria-hidden="true">
      <img src="assets/home-illustration.png" alt="Ilustrasi anak memegang pakaian">
    </div>

    <!-- Konten teks & tombol -->
    <div class="right">
      <h1>Temukan Ukuran Pakaian Anak yang Tepat</h1>

      <!-- Deskripsi singkat fungsi website -->
      <p>
        Rekomendasi untuk anak usia 1–10 tahun berdasarkan tinggi, berat,
        dan lingkar pinggang — cepat dan akurat.
      </p>

      <!-- Tombol menuju halaman berikutnya -->
      <div style="display:flex;align-items:center">
        <button class="cta" onclick="location.href='select-jeans.php'">
          Mulai Temukan Ukuran ➜
        </button>
      </div>
    </div>

  </div>
</div>
</body>
</html>
