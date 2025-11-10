<?php  ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SKY STORE | APK Premium</title>


  <link href="Tampilan/bootsrap.min.css" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-light" style="font-family:'Poppins',sans-serif;">

  <?php $current = basename($_SERVER['PHP_SELF']); ?>


  <nav class="navbar navbar-expand-lg navbar-dark bg-danger bg-gradient shadow-sm sticky-top border-bottom border-3 border-light-subtle">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SKY STORE</a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-2">
          <li class="nav-item">
            <a class="nav-link <?= $current==='index.php' ? 'active bg-opacity-50 rounded-3' : '' ?>" href="index.php">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current==='pesanan.php' ? 'active bg-opacity-50 rounded-3' : '' ?>" href="pesanan.php">Data</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current==='login.php' ? 'active bg-opacity-50 rounded-3' : '' ?>" href="login.php">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="bg-danger bg-gradient text-white text-center py-4 shadow-sm position-relative">
    <div class="position-relative">
      <span class="position-absolute end-0 top-0 me-3 fs-3">📍</span>
      <h1 class="fw-bold mb-1">☁️ SKY STORE ☁️</h1>
      <p class="mb-0 opacity-75">APK Premium di Awan</p>
    </div>
  </header>

  <main class="container my-5">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">

      <div class="col">
        <div class="card border-0 shadow rounded-4 h-100 text-center">
          <img src="img/Spotify.png" class="card-img-top rounded-top-4" alt="Spotify Premium">
          <div class="card-body">
            <h5 class="card-title text-danger fw-semibold">Spotify Premium</h5>
            <p class="card-text small text-secondary">Nikmati musik tanpa batas, tanpa iklan, dan download offline!</p>
            <form action="Checkout.html" method="get">
              <input type="hidden" name="produk" value="Spotify Premium">
              <button type="submit" class="btn btn-danger rounded-3 text-white">Beli Sekarang</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card border-0 shadow rounded-4 h-100 text-center">
          <img src="img/netflix.jpg" class="card-img-top rounded-top-4" alt="Netflix Premium">
          <div class="card-body">
            <h5 class="card-title text-danger fw-semibold">Netflix Premium</h5>
            <p class="card-text small text-secondary">Tonton film & serial favoritmu kualitas HD tanpa batas!</p>
            <form action="Checkout.html" method="get">
              <input type="hidden" name="produk" value="Netflix Premium">
              <button type="submit" class="btn btn-danger rounded-3 text-white">Beli Sekarang</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card border-0 shadow rounded-4 h-100 text-center">
          <img src="img/canva.png" class="card-img-top rounded-top-4" alt="Canva Pro">
          <div class="card-body">
            <h5 class="card-title text-danger fw-semibold">Canva Pro</h5>
            <p class="card-text small text-secondary">Desain profesional dengan fitur lengkap Canva Pro.</p>
            <form action="Checkout.html" method="get">
              <input type="hidden" name="produk" value="Canva Pro">
              <button type="submit" class="btn btn-danger rounded-3 text-white">Beli Sekarang</button>
            </form>
          </div>
        </div>
      </div>

     
<div class="col">
  <div class="card border-0 shadow rounded-4 h-100 text-center">
    <div class="ratio ratio-16x9 bg-light rounded-top-4 overflow-hidden">
      <img src="img/capcut.png" alt="CapCut Premium" class="w-100 h-100 object-fit-cover">
    </div>
    <div class="card-body">
      <h5 class="card-title text-danger fw-semibold">CapCut Premium</h5>
      <p class="card-text small text-secondary">Edit video tanpa watermark dengan fitur eksklusif!</p>
      <form action="Checkout.html" method="get">
        <input type="hidden" name="produk" value="CapCut Premium">
        <button type="submit" class="btn btn-danger rounded-3">Beli Sekarang</button>
      </form>
    </div>
  </div>
</div>


    </div>
  </main>

  <footer class="bg-danger bg-gradient text-white text-center py-3 position-relative">
    <img src="https://cdn-icons-png.flaticon.com/512/414/414927.png" alt="Cloud" class="position-absolute top-0 start-50 translate-middle-x" width="80">
    <p class="mb-0 mt-4">© 2025 SKY STORE | Premium Apps in the Cloud</p>
  </footer>

  <script src="Tampilan/bootsrap.min.css"></script>
</body>
</html>
