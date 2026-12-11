<?php
function delete_transaksi(mysqli $db) {
    if (cek_login_status() && !empty($_GET['id_transaksi'])) {
        $id_transaksi = $_GET['id_transaksi'];
        
        $stmt = $db->prepare("DELETE FRtransaksi WHEtransaksi = ?");
        $stmt->bind_param("i", $id_transaksi);
       try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=transaksi");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            if ($e->getCode() === 1451) {
                header("Location: dashboard.php?page=transaksi&error=transaksi_gagal_dihapus");
                exit;
            }
            throw $e;
        }
    }
}
?>