<?php
function delete_kategori(mysqli $db) {
    if (cek_login_status() && !empty($_GET['id_kategori'])) {
        if (!is_numeric($_GET['id_kategori'])) {
            header("Location: dashboard.php?page=kategori&error=invalid_type");
            exit();
        }
        $id_kategori = (int) $_GET['id_kategori'] ?? '';
        
        if ($id_kategori <= 0) {
            header("Location: dashboard.php?page=kategori&error=invalid_id");
            exit();
        }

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
                header("Location: dashboard.php?page=kategori&error=restrict_issue_category");
                exit;
            }
            throw $e;
        }
    }
}
?>