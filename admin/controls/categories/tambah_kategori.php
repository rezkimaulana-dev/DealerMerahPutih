<?php
function tambah_kategori(mysqli $db) {
     if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $nama_kategori = $_POST['nama_kategori'] ?? '';

        if ($nama_kategori === '') {
            header("Location: dashboard.php?page=kategori&error=invalid_request");
            exit;
        }

        $hasil_query = "INSERT INTO kategori (NAMA_KATEGORI) VALUES (?)";
        $stmt = $db->prepare($hasil_query);
        if (!$stmt) {
            header("Location: dashboard.php?page=kategori&error=query_prepare");
            exit;
        }
        $stmt->bind_param( "s", $nama_kategori );
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=kategori");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            header("Location: dashboard.php?page=kategori&error=insert_failed");
            exit;
        }
    };
}
?>