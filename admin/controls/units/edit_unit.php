<?php
function render_data_unit(mysqli $db) {
    if (empty($_GET['id_unit'])) return null;
    $hasil_query = $db->query("SELECT * FROM v_daftar_unit WHERE id_unit = '$_GET[id_unit]'");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	$data_unit = $hasil_query->fetch_assoc();
	return array_change_key_case($data_unit, CASE_LOWER);
}

function edit_data_unit(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $id_kategori = $_POST['id_kategori'];
        $id_unit = $_POST['id_unit'];
        $nama_unit = $_POST['nama_unit'] ?? '';
        $kondisi = $_POST['kondisi'] ?? '';
        $spesifikasi = $_POST['spesifikasi'] ?? '';
        $harga = $_POST['harga'];
        $status = $_POST['status_unit'] ?? '';
        $file      = $_FILES['gambar'] ?? null;

        if ($id_kategori <= 0 || $nama_unit === '' || $kondisi === '' || $status === '' || !$file || $file['error'] !== UPLOAD_ERR_OK) {
            header("Location: dashboard.php?page=unit&error=invalid_id");
            exit;
        }

        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $max_size = 2 * 1024 * 1024; // 2 MB

        if (!in_array($ext, $allowed_ext, true)) {
            die('Format gambar tidak didukung.');
        }
        if ($file['size'] > $max_size) {
            die('Ukuran gambar maksimal 2 MB.');
        }
        $folder = 'config/assets/';
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        $gambar = uniqid('unit_', true) . '.' . $ext;
        $tujuan    = $folder . $gambar;

        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            die('Gagal memindahkan file gambar.');
        }

        $stmt = $db->prepare("UPDATE unit SET ID_KATEGORI = ?, NAMA_UNIT = ?, KONDISI = ?, SPESIFIKASI = ?, HARGA = ?, STATUS = ?, GAMBAR = ? WHERE ID_UNIT = ?");
        $stmt->bind_param("isssissi", $id_kategori, $nama_unit, $kondisi, $spesifikasi, $harga, $status, $gambar, $id_unit);
        if (!$stmt->execute()) {
            die("Gagal update data: " . $stmt->error);
        }
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=form_edit_unit&id_unit={$id_unit}");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            header("Location: dashboard.php?page=form_edit_unit&id_unit={$id_unit}&error=update_failed");
            exit;
        }
    }
}
?>