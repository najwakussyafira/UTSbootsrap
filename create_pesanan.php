<?php
require __DIR__ . '/koneksi.php'; 

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['Nama'] ?? '');
    $email  = trim($_POST['Email'] ?? '');
    $metode = trim($_POST['Metode_Pembayaran'] ?? '');
    $produk = trim($_POST['Produk'] ?? '');

    if ($nama && $email && $metode && $produk) {
        try {
            qparams(
                'INSERT INTO public."TB_pesanan" ("Nama","Email","Metode_Pembayaran","Produk") VALUES ($1,$2,$3,$4)',
                [$nama, $email, $metode, $produk]
            );
            header('Location: pesanan.php');
            exit;
        } catch (Throwable $e) {
            $err = $e->getMessage();
        }
    } else {
        $err = "Semua field wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pesanan | SKY STORE</title>

<link href="Tampilan/bootsrap.min.css" rel="stylesheet">
</head>
<body class="bg-danger-subtle bg-gradient" style="min-height:100vh;">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-7">
      <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4 p-md-5">

          <h2 class="h4 mb-3 text-center text-danger fw-semibold">Tambah Pesanan</h2>

          <?php if($err): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
          <?php endif; ?>

          <form method="post" class="d-grid gap-3">
            <div>
              <label class="form-label fw-semibold">Nama</label>
              <input type="text" name="Nama" class="form-control" placeholder="Masukkan nama" required>
            </div>

            <div>
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="Email" class="form-control" placeholder="contoh@email.com" required>
            </div>

            <div>
              <label class="form-label fw-semibold">Metode Pembayaran</label>
              <select name="Metode_Pembayaran" class="form-select" required>
                <option value="">Pilih</option>
                <option value="Dana">Dana</option>
                <option value="Gopay">Gopay</option>
                <option value="Bank Transfer">Bank Transfer</option>
              </select>
            </div>

            <div>
              <label class="form-label fw-semibold">Produk</label>
              <input type="text" name="Produk" class="form-control" placeholder="Nama produk" required>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2">
              <button class="btn btn-danger" type="submit">Simpan</button>
              <a class="btn btn-outline-danger" href="pesanan.php">Kembali</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="Tampilan/bootsrap.min.css"></script>
</body>
</html>
