<?php
function render_data_sales(mysqli $db) {
    if (empty($_GET['id_sales'])) return null;
    $hasil_query = $db->query("SELECT * FROM v_daftar_sales WHERE id_sales = '$_GET[id_sales]'");

    if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
    $data_sales = $hasil_query->fetch_assoc();
    return array_change_key_case($data_sales, CASE_LOWER);
};

function edit_data_sales(mysqli $db) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
      $id_sales = $_POST['id_sales'];
      $nama_sales = $_POST['nama_sales'] ?? '';
      $kontak = $_POST['kontak'] ?? '';

      if ($nama_sales === '' || $kontak === '' || $id_sales <= 0) {
          header("Location: dashboard.php?page=sales&error=invalid_request");
          exit;
      }

      $stmt = $db->prepare("UPDATE sales SET NAMA = ?, KONTAK = ? WHERE ID_SALES = ?");
      $stmt->bind_param("ssi", $nama_sales, $kontak, $id_sales);
      if (!$stmt->execute()) {
          die("Gagal update data: " . $stmt->error);
      }
      try {
          $stmt->execute();
          $stmt->close();
          header("Location: dashboard.php?page=form_edit_sales&id_sales={$id_sales}");
          exit;
      } catch (mysqli_sql_exception $e) {
          $stmt->close();
          header("Location: dashboard.php?page=form_edit_sales&id_sales={$id_sales}&error=update_failed");
          exit;
      }
  };
};
?>