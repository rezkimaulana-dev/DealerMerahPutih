<?php
include 'koneksi.php';

function cek_login_status() {
    if(empty($_SESSION['username']) || empty($_SESSION['password'])) {
		return false;
	}
    else {
		return true;
	}
}

function login(mysqli $db) {
	$pass  = md5($_POST['pass']);
	$user  = $_POST['user'];
	$hasil = $db->query("SELECT * FROM admin WHERE username = '$user'");
	$d     = $hasil ? $hasil->fetch_assoc() : null;

	if ($d && $d['password'] == $pass) {
		$_SESSION['username'] = $d['username'];
		$_SESSION['password'] = $pass;
		header('location:admin/dashboard.php?page=home');
		exit;
	}
};

function logout() {
	session_destroy();
};
?>