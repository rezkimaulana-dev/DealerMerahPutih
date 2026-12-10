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
    <?php include 'menu.php'; ?>
    <p>Dashboard</p>
</body>
</html>