<?php
// select-jeans.php
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pilih Model - KidsizeFinder</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{
  --accent:#FFB88C;
  --accent-dark:#FF9E6C;
  --card-bg:#FFFFFF; /* putih */
  --text:#4A3F35;
  --muted:#8B7A70;
  --page-bg:#FFFFFF;
}

*{box-sizing:border-box}

body{
  margin:0;
  font-family:'Baloo 2', sans-serif;
  background:var(--page-bg); /* putih */
  display:flex;
  justify-content:center;
  padding:28px;
}

.wrap{width:100%;max-width:980px}

.card{
  background:var(--card-bg);
  padding:28px;
  border-radius:20px;
  box-shadow:0 18px 40px rgba(0,0,0,0.06);
  display:grid;
  grid-template-columns:260px 1fr;
  gap:24px;
  position:relative;
}

.logo{
  font-weight:800;
  font-size:24px;
  color:var(--text);
  position:absolute;
  top:18px;
  left:26px;
}

.illu{
  background:#fff;
  border-radius:12px;
  padding:16px;
  border:1px solid rgba(0,0,0,0.04);
  height:260px;
  display:flex;
  justify-content:center;
  align-items:center;
}

.title{
  font-size:26px;
  margin-top:6px;
  font-weight:800;
  color:var(--text);
}

.search{
  width:100%;
  padding:12px;
  border-radius:10px;
  border:1px solid rgba(0,0,0,0.06);
  background:#fff;
  margin-bottom:12px;
}

.actions{
  display:flex;
  gap:12px;
  margin-top:14px;
}

.btn{
  padding:10px 16px;
  border-radius:10px;
  font-weight:800;
  cursor:pointer;
  text-decoration:none;
}

.btn-ghost{
  background:#fff;
  border:1px solid rgba(0,0,0,0.08);
  color:var(--text);
}

.btn-primary{
  background:var(--accent);
  color:#fff;
  border:0;
}

@media(max-width:900px){
  .card{grid-template-columns:1fr}
}
</style>
</head>
<body>
<div class="wrap">
  <main class="card">
    <div class="logo">Kid Size Finder</div>

    <section class="illu" aria-hidden="true">
      <img src="assets/step2-illustration.png" alt="ilustrasi" style="max-width:100%;height:auto;border-radius:10px">
    </section>

    <section>
      <h1 class="title">Celana anak yang dicari?</h1>
      <form action="input-body.php" method="GET" id="chooseForm">
        <label style="font-weight:700">Merek (opsional)</label>
        <input class="search" name="brand" type="text" list="brands" placeholder="Contoh: Uniqlo Kids, H&M">
        <datalist id="brands"><option value="Uniqlo Kids"><option value="H&M Kids"><option value="Carters"></datalist>

        <label style="font-weight:700">Model (opsional)</label>
        <input class="search" name="model" type="text" placeholder="Contoh: jogger, denim, chino">

        <div class="actions">
          <button class="btn btn-primary" type="submit">Next</button>
        </div>
      </form>
    </section>

  </main>
</div>
</body>
</html>
