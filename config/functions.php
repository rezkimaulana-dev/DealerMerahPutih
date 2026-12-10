<?php
include 'koneksi.php';

function cek_login_status() {
	error_reporting(E_ALL);
    if(empty($_SESSION['username']) || empty($_SESSION['password'])) {
		return false;
	}
    else {
		return true;
	}
};

function login(mysqli $db) {
	if (cek_login_status()) {
		return "Anda Sudah Login!";
	}
	else {
		$pass  = md5($_POST['pass']);
		$user  = $_POST['user'];
		$hasil = $db->query("SELECT username, password FROM admin WHERE username = '$user'");
		$d     = $hasil ? $hasil->fetch_assoc() : null;

		if ($d && $d['password'] == $pass) {
			$_SESSION['username'] = $d['username'];
			$_SESSION['password'] = $pass;
			header('Location: dashboard.php?page=home');
			exit;
		}
		else {
			return "Username Password anda Salah.";
		}
	}
};

function logout() {
	if (cek_login_status()) {
		session_destroy();
		header('Location: dashboard.php?page=home');
		return "Berhasil Logout!";
	}
	else {
		return "Anda sudah Logout sebelumnya!";
	}
};

function ambil_data_unit(mysqli $db) {
	$nomor = 1; 
	$hasil_query = $db->query("
SELECT k.nama_kategori, u.nama_unit, u.kondisi, u.spesifikasi, u.harga, u.status
FROM unit AS u
LEFT JOIN kategori AS k ON k.id_kategori = u.id_kategori
ORDER BY u.nama_unit;
");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	while( $data_unit = $hasil_query->fetch_assoc() ) {
		echo "
		<tr>
			<td>".$nomor++."</td>
			<td>$data_unit[nama_kategori]</td>
			<td>$data_unit[nama_unit]</td>
			<td>$data_unit[kondisi]</td>
			<td>$data_unit[spesifikasi]</td>
			<td>$data_unit[harga]</td>
			<td>$data_unit[status]</td>
		</tr>
		";
	};
};

function ambil_data_kategori(mysqli $db) {
	$nomor = 1;
		$hasil_query = $db->query("
SELECT id_kategori, nama_kategori FROM kategori;
");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	while ( $data_kategori = $hasil_query->fetch_assoc() ) {
		echo "
		<tr>
			<td>".$nomor++."</td>
			<td>$data_kategori[id_kategori]</td>
			<td>$data_kategori[nama_kategori]</td>
		</tr>
		";
	}
}
?>