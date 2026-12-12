<?php
function tambah_unit(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $id_kategori = $_POST['id_kategori'];
        $id_admin = $_POST['id_admin'];
        $nama_unit = $_POST['nama_unit'] ?? '';
        $kondisi = $_POST['kondisi'] ?? '';
        $spesifikasi = $_POST['spesifikasi'] ?? '';
        $harga = $_POST['harga'];
        $status = $_POST['status_unit'] ?? '';
        
        $file      = $_FILES['gambar'] ?? null;

        if ($id_admin <= 0 || $id_kategori <= 0 || $nama_unit === '' || $kondisi === '' || $status === '' || !$file || $file['error'] !== UPLOAD_ERR_OK) {
            header("Location: dashboard.php?page=unit&error=invalid_request");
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

        $hasil_query = "INSERT INTO unit (ID_ADMIN, ID_KATEGORI, NAMA_UNIT, KONDISI, SPESIFIKASI, HARGA, STATUS, GAMBAR) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($hasil_query);
        if (!$stmt) {
            header("Location: dashboard.php?page=unit&error=query_prepare");
            exit;
        }
        $stmt->bind_param( "iisssdss", $id_admin, $id_kategori, $nama_unit, $kondisi, $spesifikasi, $harga, $status, $gambar );
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=unit");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            header("Location: dashboard.php?page=unit&error=insert_failed");
            exit;
        }
    }
}
?>