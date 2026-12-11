<?php
function render_data_transaksi(mysqli $db) {
    if(empty($_GET['id_transaksi'])) return null;
    $hasil_query = $db->query("SELECT * FROM v_daftar_transaksi WHERE id_transaksi = '$_GET[id_transaksi]'");

    if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
    $data_transaksi = $hasil_query->fetch_assoc();
    return array_change_key_case($data_transaksi, CASE_LOWER);
}

function edit_data_transaksi(mysqli $db) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && cek_login_status()) {
    $id_transaksi = $_POST['id_transaksi'];
    $id_unit = $_POST['id_unit'];
    $id_sales = $_POST['id_sales'];
    $tgl_transaksi = $_POST['tgl_transaksi'] ?? '';
    $harga_beli = $_POST['harga_beli'];
    $jenis_pembayaran = $_POST['jenis_pembayaran'] ?? '';

    if ($id_unit <= 0 || $id_sales <= 0 || $tgl_transaksi === '' || $harga_beli <= 0 || $jenis_pembayaran === '') {
        header("Location: dashboard.php?page=transaksi&error=invalid_id");
        exit;
    }

    $stmt = $db->prepare("UPDATE transaksi SET ID_UNIT = ?, ID_SALES = ?, TGL_TRANSAKSI = ?, HARGA_BELI = ?, JENIS_PEMBAYARAN = ? WHERE ID_TRANSAKSI = ?");
    $stmt->bind_param("iisisi", $id_unit, $id_sales, $tgl_transaksi, $harga_beli, $jenis_pembayaran, $id_transaksi);
    if (!$stmt->execute()) {
        die("Gagal update data: " . $stmt->error);
    }
    try {
        $stmt->execute();
        $stmt->close();
        header("Location: dashboard.php?page=form_edit_transaksi&id_transaksi={$id_transaksi}");
         exit;
    } catch (mysqli_sql_exception $e) {
         $stmt->close();
         header("Location: dashboard.php?page=form_edit_transaksi&id_transaksi={$id_transaksi}&error=update_failed");
         exit;
    }
  }
}
?>