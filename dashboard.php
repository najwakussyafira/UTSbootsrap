<?php
session_start();
require __DIR__ . '/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = get_pg_connection();

$result = @pg_query($conn, 'SELECT * FROM public."TB_pesanan" ORDER BY id ASC');
if (!$result) die("Gagal mengambil data: " . pg_last_error($conn));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard | SKY STORE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="Tampilan/bootsrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger bg-gradient shadow-sm mb-4">
  <div class="container">
    <span class="navbar-brand fw-semibold">☁ SKY STORE | Dashboard</span>
    <div>
      <a href="index.php" class="btn btn-light btn-sm text-danger fw-semibold">Home</a>
      <a href="logout.php" class="btn btn-light btn-sm text-danger fw-semibold">Logout</a>
    </div>
  </div>
</nav>

<div class="container mb-5">
  <h2 class="text-danger fw-bold mb-3">
    Selamat Datang, <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?>
  </h2>
  <p class="text-secondary mb-4">Berikut data pesanan yang telah masuk:</p>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-semibold text-danger">Data Pesanan</h4>
    <a href="create_pesanan.php" class="btn btn-danger">+ Tambah Data</a>
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead class="table-danger">
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Metode Pembayaran</th>
              <th>Produk</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (pg_num_rows($result) > 0): ?>
              <?php $no = 1; while ($row = pg_fetch_assoc($result)): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['Nama']) ?></td>
                  <td><?= htmlspecialchars($row['Email']) ?></td>
                  <td><?= htmlspecialchars($row['Metode_Pembayaran']) ?></td>
                  <td><?= htmlspecialchars($row['Produk']) ?></td>
                  <td><?= htmlspecialchars($row['tanggal_pesan'] ?? '-') ?></td>
                  <td class="d-flex justify-content-center gap-2">
                    <a href="edit_pesanan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger">Edit</a>
                    <form action="delete_pesanan.php" method="post" 
                          onsubmit="return confirm('Yakin hapus pesanan ini?')" 
                          class="d-inline">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-secondary fst-italic">Belum ada pesanan.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<footer class="bg-danger bg-gradient text-white text-center py-3 mt-5">
  <p class="mb-0 small">© 2025 SKY STORE | Dashboard Admin</p>
</footer>

<script src="Tampilan/bootsrap.min.css"></script>
</body>
</html>
