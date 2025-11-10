<?php
require __DIR__ . '/koneksi.php';
$conn = get_pg_connection();
$result = @pg_query($conn, 'SELECT * FROM public."TB_pesanan" ORDER BY id ASC');
if (!$result) die("Gagal mengambil data: " . pg_last_error($conn));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar Pesanan | SKY STORE</title>
  <link href="Tampilan/bootsrap.min.css" rel="stylesheet">

<body class="bg-light" style="font-family:'Poppins',sans-serif;">

  <nav class="navbar navbar-expand-lg bg-danger bg-gradient shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand fw-bold text-white" href="#">☁ SKY STORE | Admin Pesanan</a>
    </div>
  </nav>


  <div class="container">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
      <h1 class="h4 text-danger fw-semibold">Daftar Pesanan</h1>
      <div class="d-flex gap-2">
        <a href="create_pesanan.php" class="btn btn-danger">+ Tambah Pesanan</a>
        <a href="index.php" class="btn btn-outline-danger">Kembali</a>
      </div>
    </div>

    <div class="card border-0 shadow rounded-4">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle text-center">
            <thead class="table-danger">
              <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Metode</th>
                <th>Produk</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no=1; while($row=pg_fetch_assoc($result)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['Nama']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['Metode_Pembayaran']) ?></td>
                <td><?= htmlspecialchars($row['Produk']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_pesan'] ?? '-') ?></td>
                <td class="d-flex justify-content-center gap-2">
                  <a href="edit_pesanan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger">Edit</a>
                  <form action="delete_pesanan.php" method="post" onsubmit="return confirm('Yakin hapus pesanan ini?')" class="d-inline">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="Tampilan/bootsrap.min.css"></script>
</body>
</html>
