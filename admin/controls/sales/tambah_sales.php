<?php
function tambah_sales(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $nama_sales = $_POST['nama_sales'] ?? '';
        $kontak = $_POST['kontak'] ?? '';

        if ($nama_sales === '' || $kontak === '') {
            header("Location: dashboard.php?page=sales&error=invalid_request");
            exit;
        }
        $hasil_query = "INSERT INTO sales (NAMA, KONTAK) VALUES (?, ?)";
        $stmt = $db->prepare($hasil_query);
        if (!$stmt) {
            header("Location: dashboard.php?page=sales&error=query_prepare");
            exit;
        }
        $stmt->bind_param( "ss", $nama_sales, $kontak);
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=sales");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            header("Location: dashboard.php?page=sales&error=insert_failed");
            exit;
        }
    }
}
?>