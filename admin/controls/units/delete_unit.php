<?php
function delete_unit(mysqli $db): void {
    if (cek_login_status() && !empty($_GET['id_unit'])) {
        $id_unit = $_GET['id_unit'];
        
        $stmt = $db->prepare("DELETE FROM unit WHERE id_unit = ?");
        $stmt->bind_param("i", $id_unit);
       try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=unit");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            if ($e->getCode() === 1451) {
                header("Location: dashboard.php?page=unit&error=unit_dipakai_transaksi");
                exit;
            }
            throw $e;
        }
    }
}
?>