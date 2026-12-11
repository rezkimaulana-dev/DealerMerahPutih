<?php
function delete_kategori(mysqli $db) {
    if (cek_login_status() && !empty($_GET['id_kategori'])) {
        $id_kategori = $_GET['id_kategori'];
        
        $stmt = $db->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id_kategori);
       try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=kategori");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            if ($e->getCode() === 1451) {
                header("Location: dashboard.php?page=kategori&error=kategori_dipakai_unit");
                exit;
            }
            throw $e;
        }
    }
}
?>