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
else {
    http_response_code(404);
}
?>
