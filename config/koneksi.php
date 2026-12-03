<?php
// TODO : membangun koneksi ke database MySQL
$db = new mysqli("localhost","root","","dealer_db");
if($db->connect_errno > 0) echo "Ada Masalah dengan database atau koneksi";
?>