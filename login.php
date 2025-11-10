<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login | SKY STORE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="Tampilan/bootsrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow border-0" style="max-width: 420px; width: 100%;">
      <div class="card-body p-4">
        <h2 class="h4 text-center mb-3 text-danger fw-semibold">Masuk ke SKY STORE</h2>

        <?php if (!empty($_GET['error'])): ?>
          <div class="alert alert-danger py-2 mb-3"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form action="authenticate.php" method="post" autocomplete="off" class="d-grid gap-3">
          <div>
            <label for="username" class="form-label fw-semibold">Username</label>
            <input id="username" name="username" type="text" class="form-control" required autofocus>
          </div>

          <div>
            <label for="password" class="form-label fw-semibold">Password</label>
            <input id="password" name="password" type="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-danger w-100 fw-semibold">Login</button>

          <div class="d-flex justify-content-between mt-2">
            <a href="index.php" class="btn btn-outline-danger">Kembali</a>
            <a href="register.php" class="btn btn-light border">Register</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
