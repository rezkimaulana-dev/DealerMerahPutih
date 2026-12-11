<?php
function tambah_unit(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $id_kategori = $_POST['id_kategori'];
        $id_admin = $_POST['id_admin'];
        $nama_unit = $_POST['nama_unit'] ?? '';
        $kondisi = $_POST['kondisi'] ?? '';
        $spesifikasi = $_POST['spesifikasi'] ?? '';
        $harga = $_POST['harga'] ?? '';
        $status = $_POST['status_unit'] ?? '';

        if ($id_admin <= 0 || $id_kategori <= 0 || $nama_unit === '' || $kondisi === '' || $status === '') {
            header("Location: dashboard.php?page=unit&error=invalid_request");
            exit;
        }
        $hasil_query = "INSERT INTO unit (ID_ADMIN, ID_KATEGORI, NAMA_UNIT, KONDISI, SPESIFIKASI, HARGA, STATUS) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($hasil_query);
        if (!$stmt) {
            header("Location: dashboard.php?page=unit&error=query_prepare");
            exit;
        }
        $stmt->bind_param( "iisssds", $id_admin, $id_kategori, $nama_unit, $kondisi, $spesifikasi, $harga, $status );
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