<?php
function delete_transaksi(mysqli $db) {
    if (cek_login_status() && !empty($_GET['id_transaksi'])) {
        $id_transaksi = $_GET['id_transaksi'];
        
        if ($id_transaksi <= 0) {
            header("Location: dashboard.php?page=transaksi&error=invalid_id");
            exit;
        }

        $stmt = $db->prepare("DELETE FROM transaksi WHERE transaksi = ?");
        $stmt->bind_param("i", $id_transaksi);
       try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=transaksi");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            if ($e->getCode() === 1451) {
                header("Location: dashboard.php?page=transaksi&error=restrict_issue_transaction");
                exit;
            }
            throw $e;
        }
    }
}
?>