<?php
// register.php
session_start();

// jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// buat CSRF token sederhana jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ambil pesan error/sukses dari query string (opsional)
$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = isset($_GET['success']) ? $_GET['success'] : '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar Akun</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="Tampilan/bootsrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="row w-100 justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow border-0">
          <div class="card-body p-4">
            <h2 class="h4 mb-3 text-center text-danger">Buat Akun Baru</h2>

            <?php if ($error): ?>
              <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
              <div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form action="register_process.php" method="post" autocomplete="off" novalidate class="d-grid gap-3">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

              <div>
                <label for="username" class="form-label">Username</label>
                <input id="username" name="username" type="text" class="form-control" required minlength="3" maxlength="100" placeholder="Username">
              </div>

              <div>
                <label for="full_name" class="form-label">Nama Lengkap</label>
                <input id="full_name" name="full_name" type="text" class="form-control" maxlength="200" placeholder="Nama lengkap (opsional)">
              </div>

              <div>
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
              </div>

              <div>
                <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                <input id="password_confirm" name="password_confirm" type="password" class="form-control" required minlength="6" placeholder="Ulangi password">
              </div>

              <small class="text-muted">Minimal 6 karakter untuk password.</small>

              <div class="d-flex gap-2 pt-1">
                <button type="submit" class="btn btn-danger">Daftar</button>
                <a href="login.php" class="btn btn-outline-danger">Kembali ke Login</a>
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