<?php
function tambah_transaksi(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $id_unit = $_POST['id_unit'] ?? '';
        $id_sales = $_POST['id_sales'] ?? '';
        $tgl_transaksi = $_POST['tgl_transaksi'] ?? '';
        $harga_beli = $_POST['harga_beli'] ?? '';
        $jenis_pembayaran = $_POST['jenis_pembayaran'] ?? '';

        if ($id_unit <= 0 || $id_sales <= 0 || $tgl_transaksi === '' || $harga_beli <= 0 || $jenis_pembayaran === '') {
            header("Location: dashboard.php?page=transaksi&error=invalid_request");
            exit;
        }
        $hasil_query = "INSERT INTO transaksi (ID_UNIT, ID_SALES, TGL_TRANSAKSI, HARGA_BELI, JENIS_PEMBAYARAN) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($hasil_query);
        if (!$stmt) {
            header("Location: dashboard.php?page=unit&error=query_prepare");
            exit;
        }
        $stmt->bind_param( "iisis", $id_unit, $id_sales, $tgl_transaksi, $harga_beli, $jenis_pembayaran );
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=transaksi");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            header("Location: dashboard.php?page=transaksi&error=insert_failed");
            exit;
        }
    }
}
?>