<?php
$page = $_GET['page'];
if($page == 'home') {
    include 'menu/home.php';
}
else if($page == 'unit') {
    include 'menu/unit.php';
}
else if($page == 'kategori') {
    include 'menu/kategori.php';
}
else if($page == 'login') {
    include 'menu/login.php';
} 
else if($page == 'sales') {
    include 'menu/sales.php';
}
else if($page == 'transaksi') {
    include 'menu/transaksi.php';
}
else {
    http_response_code(404);
}
?>
