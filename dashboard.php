<?php
// TODO : mulai session untuk melakukan pengecekan apakah client login sebagai admin
session_start();

// TODO : mengambil paramter (GET) contoh : (dashboard?page=dashboard)
$page = $_GET['page'] ?? 'dashboard';

// TODO : memanggil file koneksi db agar menampilkan data di dashboard (menu) 
include 'config/koneksi.php';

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