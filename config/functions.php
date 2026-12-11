<?php
include 'koneksi.php';
include 'admin/controls/units/edit_unit.php';
include 'admin/controls/units/delete_unit.php';
include 'admin/controls/units/tambah_unit.php';
include 'admin/controls/categories/edit_kategori.php';
include 'admin/controls/categories/delete_kategori.php';
include 'admin/controls/categories/tambah_kategori.php';
include 'admin/controls/sales/edit_sales.php';
include 'admin/controls/sales/delete_sales.php';
include 'admin/controls/sales/tambah_sales.php';
include 'admin/controls/transactions/edit_transaksi.php';
include 'admin/controls/transactions/delete_transaksi.php';
include 'admin/controls/transactions/tambah_transaksi.php';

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

function list_kategori(mysqli $db, string $aktif) {
    $hasil_query = $db->query("SELECT id_kategori, nama_kategori FROM v_daftar_kategori");

    if (!$hasil_query) 
        echo "Ada masalah : " . $db->error;
    while ($data_kategori = $hasil_query->fetch_assoc()) {
        $id   = $data_kategori['id_kategori'];
        $nama = $data_kategori['nama_kategori'];
        $selected = ($id == $aktif) ? 'selected' : '';
        echo "<option value=\"$id\" $selected>$nama</option>";
    }
}

function status_unit(string $aktif) {
    $opsi = ['Tersedia', 'Terjual'];

    foreach ($opsi as $status) {
        $selected = ($aktif === $status) ? ' selected' : '';
        echo "<option value=\"{$status}\"{$selected}>{$status}</option>\n";
    }
}

function status_kondisi(string $aktif) {
    $opsi = ['Baru', 'Second'];

    foreach ($opsi as $status) {
        $selected = ($aktif === $status) ? ' selected' : '';
        echo "<option value=\"{$status}\"{$selected}>{$status}</option>\n";
    }
}

function status_pembayaran(string $aktif) {
    $opsi = ['Cash', 'Kredit'];

    foreach ($opsi as $status) {
        $selected = ($aktif === $status) ? ' selected' : '';
        echo "<option value=\"{$status}\"{$selected}>{$status}</option>\n";
    }
}

function ambil_data_unit(mysqli $db) {
	$nomor = 1; 
	$hasil_query = $db->query("SELECT * FROM v_daftar_unit");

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
		";
		if (cek_login_status()) {
			echo "<td>
				<a href=?page=form_edit_unit&id_unit=$data_unit[id_unit]>Edit</a> 
				<a href=?page=delete_unit&id_unit=$data_unit[id_unit] 
				onclick=\"return confirm('Yakin ingin Menghapus $data_unit[nama_unit]?');\">
				Delete
				</a> 
			</td>";
			echo "</tr>";
		};
	};
};

function ambil_data_kategori(mysqli $db) {
	$nomor = 1;
		$hasil_query = $db->query("SELECT * FROM v_daftar_kategori");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	while ( $data_kategori = $hasil_query->fetch_assoc() ) {
		echo "
		<tr>
			<td>".$nomor++."</td>
			<td>$data_kategori[id_kategori]</td>
			<td>$data_kategori[nama_kategori]</td>
		";
		if (cek_login_status()) {
			echo "<td>
				<a href=?page=form_edit_kategori&id_kategori=$data_kategori[id_kategori]>Edit</a> 
				<a href=?page=delete_kategori&id_kategori=$data_kategori[id_kategori] 
				onclick=\"return confirm('Yakin ingin Menghapus $data_kategori[nama_kategori]?');\">
				Delete
				</a> 
			</td>";
			echo "</tr>";
		};
	}
}

function ambil_data_sales(mysqli $db) {
	$nomor = 1;
		$hasil_query = $db->query("SELECT * FROM v_daftar_sales");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	while ( $data_sales = $hasil_query->fetch_assoc() ) {
		echo "
			<tr>
				<td>".$nomor++."</td>
				<td>$data_sales[id_sales]</td>
				<td>$data_sales[nama]</td>
				<td>$data_sales[kontak]</td>
		";
		if (cek_login_status()) {
			echo "<td>
				<a href=?page=form_edit_sales&id_sales=$data_sales[id_sales]>Edit</a> 
				<a href=?page=delete_sales&id_sales=$data_sales[id_sales] 
				onclick=\"return confirm('Yakin ingin Menghapus $data_sales[nama]?');\">
				Delete
				</a> 
			</td>";
			echo "</tr>";
		};
	}
}

function ambil_data_transaksi(mysqli $db) {
	$nomor = 1;
	$hasil_query = $db->query("SELECT * FROM v_daftar_transaksi");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;

	while ( $data_transaksi = $hasil_query->fetch_assoc() ) {
		echo "
			<tr>
				<td>".$nomor++."</td>
				<td>$data_transaksi[id_transaksi]</td>
				<td>$data_transaksi[nama_unit]</td>
				<td>$data_transaksi[nama]</td>
				<td>$data_transaksi[tgl_transaksi]</td>
				<td>$data_transaksi[harga_beli]</td>
				<td>$data_transaksi[jenis_pembayaran]</td>
		";
		if (cek_login_status()) {
			echo "<td>
				<a href=?page=form_edit_transaksi&id_transaksi=$data_transaksi[id_transaksi]>Edit</a> 
				<a href=?page=delete_transaksi&id_transaksi=$data_transaksi[id_transaksi] 
				onclick=\"return confirm('Yakin ingin Menghapus $data_transaksi[id_transaksi]?');\">
				Delete
				</a> 
			</td>";
			echo "</tr>";
		};
	}
}

function ambil_data_admin(mysqli $db) {
	if(!cek_login_status()) return;
	$hasil_query = $db->query("SELECT id_admin, nama FROM admin");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	while ( $data_admin = $hasil_query->fetch_assoc() ) {
		echo "<option value=$data_admin[id_admin]>$data_admin[id_admin] - $data_admin[nama]</option>";
	}
}

function ambil_data_sales_option(mysqli $db, string $aktif) {
	if (!cek_login_status()) return;
	$hasil_query = $db->query("SELECT id_sales, nama FROM sales");

	if (!$hasil_query) 
        echo "Ada masalah : " . $db->error;
    while ($data_sales = $hasil_query->fetch_assoc()) {
        $id   = $data_sales['id_sales'];
        $nama = $data_sales['nama'];
        $selected = ($id == $aktif) ? 'selected' : '';
        echo "<option value=\"$id\" $selected>$nama</option>";
    }
}

function ambil_data_unit_option(mysqli $db, string $aktif) {
	if (!cek_login_status()) return;
	$hasil_query = $db->query("SELECT id_unit, nama_unit FROM v_daftar_unit");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;

	while ($data_unit = $hasil_query->fetch_assoc()) {
			$id   = $data_unit['id_unit'];
			$nama = $data_unit['nama_unit'];
			$selected = ($id == $aktif) ? 'selected' : '';
			echo "<option value=\"$id\" $selected>$nama</option>";
	}
}
?>