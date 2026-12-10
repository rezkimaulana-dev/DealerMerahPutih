<?php
function edit_data_unit(mysqli $db) {
    $hasil_query = $db->query("SELECT * FROM v_daftar_unit WHERE id_unit = '$_GET[id_unit]'");

	if(!$hasil_query)
		echo "Ada masalah : ".$db->error;
	$data_unit = $hasil_query->fetch_assoc();
	return array_change_key_case($data_unit, CASE_LOWER);
}
?>