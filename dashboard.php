<?php
session_start();
$page = $_GET['page'] ?? 'home';
include 'config/koneksi.php';
include 'config/functions.php';

if ($page == 'cek_login') {
	login($db);
	$pesan = "Username Password anda Salah.";
}

if ($page == 'logout') {
	logout();
	$pesan = "Logout Berhasil";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Merah Putih | Dashboard</title>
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