<?php
require __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id = (int) $_POST['id'];
    qparams('DELETE FROM public."TB_pesanan" WHERE id = $1', [$id]);
    header('Location: pesanan.php');
    exit;
} else {
    header('Location: pesanan.php');
    exit;
}
?>
