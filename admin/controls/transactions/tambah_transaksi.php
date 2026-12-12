<?php
function tambah_transaksi(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $id_unit = filter_input(INPUT_POST, 'id_unit');
        $id_sales = filter_input(INPUT_POST, 'id_sales');
        $tgl_transaksi = $_POST['tgl_transaksi'] ?? '';
        $harga_beli = filter_input(INPUT_POST, 'harga_beli');
        $jenis_pembayaran = $_POST['jenis_pembayaran'] ?? '';

        if ( $id_unit <= 0 || $id_sales <= 0 || $tgl_transaksi === '' || $harga_beli <= 0 ) {
            header("Location: dashboard.php?page=transaksi&error=invalid_request");
            exit;
        }

        try {
            $db->begin_transaction();
            $unit_stmt = $db->prepare("SELECT STATUS FROM unit WHERE ID_UNIT = ? FOR UPDATE");
            if (!$unit_stmt) {
                header("Location: dashboard.php?page=transaksi&error=query_prepare");
                exit;
            }
            $unit_stmt->bind_param('i', $id_unit);
            $unit_stmt->execute();
            $unit_result = $unit_stmt->get_result();
            $unit = $unit_result->fetch_assoc();
            $unit_stmt->close();

            if (!$unit || $unit['STATUS'] !== 'Tersedia') {
                $db->rollback();
                header("Location: dashboard.php?page=transaksi&error=invalid_request");
                exit;
            }

            $stmt = $db->prepare("INSERT INTO transaksi (ID_UNIT, ID_SALES, TGL_TRANSAKSI, HARGA_BELI, JENIS_PEMBAYARAN) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                header("Location: dashboard.php?page=transaksi&error=query_prepare");
                exit;
            }
            $stmt->bind_param('iisds', $id_unit, $id_sales, $tgl_transaksi, $harga_beli, $jenis_pembayaran );
            $stmt->execute();
            $stmt->close();

            $unit_status_stmt = $db->prepare(
                "UPDATE unit SET STATUS = 'Terjual' WHERE ID_UNIT = ?"
            );
            if (!$unit_status_stmt) {
                header("Location: dashboard.php?page=transaksi&error=query_prepare");
                exit;
            }
            $unit_status_stmt->bind_param('i', $id_unit);
            $unit_status_stmt->execute();
            $unit_status_stmt->close();

            $db->commit();
            header("Location: dashboard.php?page=transaksi");
            exit;
        } catch (mysqli_sql_exception $e) {
            $db->rollback();
            header("Location: dashboard.php?page=transaksi&error=insert_failed");
            exit;
        } catch (RuntimeException $e) {
            $db->rollback();
            header("Location: dashboard.php?page=transaksi&error=insert_failed");
            exit;
        }
    }
}
?>
