<?php
session_start();
$page = $_GET['page'] ?? 'home';
include 'config/koneksi.php';
include 'config/functions.php';

if ($page == 'cek_login') {
	$pesan = login($db);
    echo "<script>alert('$pesan');</script>";
}

if ($page == 'logout') {
	$pesan = logout();
    echo "<script>alert('$pesan');</script>";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Merah Putih | Dashboard</title>
    <link rel="stylesheet" href="config/styles/styles.css">
</head>
<body>
    <div class="judul">
        <h2>Dealer Motor Merah Putih</h2>
        <p>Sistem Informasi dan Administrasi Dealer Motor</p>
    </div>
    <?php include 'menu.php'; ?>
    <?php include 'konten.php' ?>
    <?php include 'footer.php' ?>
</body>
</html>