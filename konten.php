<?php
$page = $_GET['page'];
if($page == 'home') {
    include 'menu/home.php';
}
else if($page == 'unit') {
    include 'menu/unit.php';
}
?>
