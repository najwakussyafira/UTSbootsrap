<?php
require __DIR__ . '/koneksi.php';
$conn = get_pg_connection();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: pesanan.php');
    exit;
}

$data = pg_query($conn, "SELECT * FROM public.\"TB_pesanan\" WHERE id = '$id'");
$row = pg_fetch_assoc($data);

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['Nama'] ?? '');
    $email  = trim($_POST['Email'] ?? '');
    $metode = trim($_POST['Metode_Pembayaran'] ?? '');
    $produk = trim($_POST['Produk'] ?? '');

    if ($nama && $email && $metode && $produk) {
        try {
            pg_query($conn, "UPDATE public.\"TB_pesanan\"
                SET \"Nama\" = '$nama',
                    \"Email\" = '$email',
                    \"Metode_Pembayaran\" = '$metode',
                    \"Produk\" = '$produk'
                WHERE id = '$id'");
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
<title>Edit Pesanan</title>

<link href="Tampilan/bootsrap.min.css" rel="stylesheet">
</head>

<body class="bg-danger-subtle bg-gradient">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-7">
      <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4 p-md-5">
          <h2 class="h4 mb-3 text-center text-danger fw-semibold">Edit Pesanan</h2>

          <?php if($err): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
          <?php endif; ?>

          <form method="post" class="d-grid gap-3">
            <div>
              <label class="form-label">Nama</label>
              <input type="text" name="Nama" class="form-control" required
                     value="<?= htmlspecialchars($row['Nama']) ?>">
            </div>

            <div>
              <label class="form-label">Email</label>
              <input type="email" name="Email" class="form-control" required
                     value="<?= htmlspecialchars($row['Email']) ?>">
            </div>

            <div>
              <label class="form-label">Metode Pembayaran</label>
              <select name="Metode_Pembayaran" class="form-select" required>
                <option value="">Pilih</option>
                <option value="Dana" <?= $row['Metode_Pembayaran']=='Dana'?'selected':'' ?>>Dana</option>
                <option value="Gopay" <?= $row['Metode_Pembayaran']=='Gopay'?'selected':'' ?>>Gopay</option>
                <option value="Bank Transfer" <?= $row['Metode_Pembayaran']=='Bank Transfer'?'selected':'' ?>>Bank Transfer</option>
              </select>
            </div>

            <div>
              <label class="form-label">Produk</label>
              <input type="text" name="Produk" class="form-control" required
                     value="<?= htmlspecialchars($row['Produk']) ?>">
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2">
              <button type="submit" name="update" class="btn btn-danger">Update</button>
              <a href="pesanan.php" class="btn btn-outline-danger">Kembali</a>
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
