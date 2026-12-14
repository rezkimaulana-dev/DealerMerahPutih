<?php
function delete_transaksi(mysqli $db) {
    if (cek_login_status() && !empty($_GET['id_transaksi'])) {
        $id_transaksi = $_GET['id_transaksi'];
        if ($id_transaksi <= 0) {
            header("Location: dashboard.php?page=transaksi&error=invalid_id");
            exit;
        }
        
        $stmt_cek = $db->prepare("SELECT id_unit FROM v_daftar_transaksi WHERE id_transaksi = ?");
        if (!$stmt_cek) {
            header("Location: dashboard.php?page=form_edit_transaksi&id_transaksi={$id_transaksi}&error=query_prepare");
            exit;
        }

        $stmt_cek->bind_param("i", $id_transaksi);
        $stmt_cek->execute();
        $data = $stmt_cek->get_result()->fetch_assoc();
        $stmt_cek->close();

        if (!$data) {
            header("Location: dashboard.php?page=transaksi&error=invalid_id");
            exit;
        }

        $id_unit = $data['id_unit'];

        try {
            $db->begin_transaction();
            $stmt_delete = $db->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
            $stmt_delete->bind_param("i", $id_transaksi);
            $stmt_delete->execute();
            $stmt_delete->close();

            $stmt_update = $db->prepare("UPDATE unit SET STATUS = 'Tersedia' WHERE ID_UNIT = ?");
            $stmt_update->bind_param("i", $id_unit);
            $stmt_update->execute();
            $stmt_update->close();

            $db->commit();
            header("Location: dashboard.php?page=transaksi");
            exit;
        } catch (mysqli_sql_exception $e) {
            $db->rollback();
            if ($e->getCode() === 1451) {
                header("Location: dashboard.php?page=transaksi&error=restrict_issue_transaction");
                exit;
            }
            throw $e;
        }
    }
}
?>