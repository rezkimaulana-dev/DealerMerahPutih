<?php
function delete_sales(mysqli $db) {
    if (cek_login_status() && !empty($_GET['id_sales'])) {
        $id_sales = $_GET['id_sales'];
        
        if ($id_sales <= 0) {
            header("Location: dashboard.php?page=sales&error=invalid_id");
            exit;
        }

        $stmt = $db->prepare("DELETE FROM sales WHERE id_sales = ?");
        $stmt->bind_param("i", $id_sales);
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=sales");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            if ($e->getCode() === 1451) {
                header("Location: dashboard.php?page=sales&error=restrict_issue_sales");
                exit;
            }
            throw $e;
        }
    }
}
?>