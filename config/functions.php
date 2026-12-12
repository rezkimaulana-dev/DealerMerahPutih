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
    if((empty($_SESSION['username']) || empty($_SESSION['password']))) return false;
	else return true;
};

function login(mysqli $db) {
	if (cek_login_status()) {
		return "Anda Sudah Login!";
	}
	else {
		$pass  = md5($_POST['pass']);
		$user  = $_POST['user'];
		$hasil = $db->query("SELECT username, password FROM admin WHERE username = '$user'");
		$data  = $hasil ? $hasil->fetch_assoc() : null;

		if ($data && $data['password'] == $pass) {
			$_SESSION['username'] = $data['username'];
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
	$is_admin = cek_login_status();
	$hasil_query = $db->query("SELECT * FROM v_daftar_unit");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	while( $data_unit = $hasil_query->fetch_assoc() ) {
		$condition_class = strtolower((string) $data_unit['kondisi']) === 'baru'
			? 'unit-badge--new'
			: 'unit-badge--used';
		$status_class = match (strtolower((string) $data_unit['status'])) {
			'tersedia' => 'unit-badge--available',
			'terjual' => 'unit-badge--sold',
			default => 'unit-badge--neutral',
		};
		$formatted_price = number_format((float) $data_unit['harga'], 0, ',', '.');

		echo "
		<tr class='unit-row".($is_admin ? " unit-row--admin" : "")."'>
			<td>".$nomor++."</td>
			<td>$data_unit[nama_kategori]</td>
			<td class='unit-name'><strong>$data_unit[nama_unit]</strong></td>
			<td><span class='unit-badge $condition_class'>$data_unit[kondisi]</span></td>
			<td class='unit-spec'>$data_unit[spesifikasi]</td>
			<td class='unit-price'><span>Rp</span> <span>$formatted_price</span></td>
			<td><span class='unit-badge $status_class'>$data_unit[status]</span></td>
		";
		if ($is_admin) {
			echo "<td class='actions-cell'>
				<a href=?page=form_edit_unit&id_unit=$data_unit[id_unit] aria-label='Edit unit' title='Edit unit'><svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#edit'></use></svg></a>
				<a href=?page=delete_unit&id_unit=$data_unit[id_unit] aria-label='Hapus unit' title='Hapus unit'
				onclick=\"return confirm('Yakin ingin Menghapus $data_unit[nama_unit]?');\">
				<svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#delete'></use></svg>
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
			<td class='category-id'>$data_kategori[id_kategori]</td>
			<td class='category-name'><strong>$data_kategori[nama_kategori]</strong></td>
		";
		if (cek_login_status()) {
			echo "<td class='actions-cell'>
				<a href=?page=form_edit_kategori&id_kategori=$data_kategori[id_kategori] aria-label='Edit kategori' title='Edit kategori'><svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#edit'></use></svg></a>
				<a href=?page=delete_kategori&id_kategori=$data_kategori[id_kategori] aria-label='Hapus kategori' title='Hapus kategori'
				onclick=\"return confirm('Yakin ingin Menghapus $data_kategori[nama_kategori]?');\">
				<svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#delete'></use></svg>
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
		$contact = (string) $data_sales['kontak'];
		$contact_digits = preg_replace('/\D+/', '', $contact);
		$whatsapp_number = $contact_digits;
		if (str_starts_with($whatsapp_number, '0')) {
			$whatsapp_number = '62' . substr($whatsapp_number, 1);
		} elseif (str_starts_with($whatsapp_number, '8')) {
			$whatsapp_number = '62' . $whatsapp_number;
		}
		$contact_html = htmlspecialchars($contact, ENT_QUOTES, 'UTF-8');
		$contact_tag = $whatsapp_number !== '' ? 'a' : 'span';
		$contact_href = $whatsapp_number !== ''
			? " href='https://wa.me/$whatsapp_number' target='_blank' rel='noopener noreferrer'"
			: '';
		$contact_label = $whatsapp_number !== ''
			? " aria-label='Hubungi sales melalui WhatsApp: $contact_html'"
			: '';
		$contact_icon = $whatsapp_number !== ''
			? "<svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#phone'></use></svg>"
			: '';
		echo "
			<tr>
				<td>".$nomor++."</td>
				<td class='sales-id'>$data_sales[id_sales]</td>
				<td class='sales-name'><strong>$data_sales[nama]</strong></td>
				<td><$contact_tag class='sales-whatsapp'$contact_href$contact_label>
					$contact_icon
					<span>$contact_html</span>
				</$contact_tag></td>
		";
		if (cek_login_status()) {
			echo "<td class='actions-cell'>
				<a href=?page=form_edit_sales&id_sales=$data_sales[id_sales] aria-label='Edit sales' title='Edit sales'><svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#edit'></use></svg></a>
				<a href=?page=delete_sales&id_sales=$data_sales[id_sales] aria-label='Hapus sales' title='Hapus sales'
				onclick=\"return confirm('Yakin ingin Menghapus $data_sales[nama]?');\">
				<svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#delete'></use></svg>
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
		$formatted_price = number_format((float) $data_transaksi['harga_beli'], 0, ',', '.');
		$payment_class = match (strtolower((string) $data_transaksi['jenis_pembayaran'])) {
			'cash', 'tunai' => 'payment-badge--cash',
			'kredit' => 'payment-badge--credit',
			default => 'payment-badge--neutral',
		};

		echo "
			<tr>
				<td>".$nomor++."</td>
				<td class='transaction-id'><strong>$data_transaksi[id_transaksi]</strong></td>
				<td class='transaction-unit'><strong>$data_transaksi[nama_unit]</strong></td>
				<td>$data_transaksi[nama]</td>
				<td class='transaction-date'>$data_transaksi[tgl_transaksi]</td>
				<td class='transaction-price'>Rp $formatted_price</td>
				<td><span class='payment-badge $payment_class'>$data_transaksi[jenis_pembayaran]</span></td>
		";
		if (cek_login_status()) {
			echo "<td class='actions-cell'>
				<a href=?page=form_edit_transaksi&id_transaksi=$data_transaksi[id_transaksi] aria-label='Edit transaksi' title='Edit transaksi'><svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#edit'></use></svg></a>
				<a href=?page=delete_transaksi&id_transaksi=$data_transaksi[id_transaksi] aria-label='Hapus transaksi' title='Hapus transaksi'
				onclick=\"return confirm('Yakin ingin Menghapus $data_transaksi[id_transaksi]?');\">
				<svg class='icon' aria-hidden='true'><use href='config/assets/icons.svg#delete'></use></svg>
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