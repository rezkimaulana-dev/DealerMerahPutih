<?php
function render_data_kategori(mysqli $db) {
    if(empty($_GET['id_kategori'])) return null;
    $hasil_query = $db->query("SELECT * FROM v_daftar_kategori WHERE id_kategori = '$_GET[id_kategori]'");

    if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	$data_kategori = $hasil_query->fetch_assoc();
	return array_change_key_case($data_kategori, CASE_LOWER);
}

function edit_data_kategori(mysqli $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
        $id_kategori = (int) $_POST['id_kategori'];
        $nama_kategori = (string) $_POST['nama_kategori'] ?? '';

        if ($nama_kategori === '' || $id_kategori <= 0) {
            header("Location: dashboard.php?page=kategori&error=invalid_request");
            exit;
        }

        $stmt = $db->prepare("UPDATE kategori SET NAMA_KATEGORI = ? WHERE ID_KATEGORI = ?");
        $stmt->bind_param("si", $nama_kategori, $id_kategori);
        if (!$stmt->execute()) {
            die("Gagal update data: " . $stmt->error);
        }
        try {
            $stmt->execute();
            $stmt->close();
            header("Location: dashboard.php?page=form_edit_kategori&id_kategori={$id_kategori}");
            exit;
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            header("Location: dashboard.php?page=form_edit_kategori&id_kategori={$id_kategori}&error=update_failed");
            exit;
        }
    };
}
?>