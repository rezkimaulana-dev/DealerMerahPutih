<?php $data = edit_data_unit_form($db); ?>

<h1>Form Tambah / Ubah Unit</h1>
<hr>
<form action="?page=form_edit_unit_apply" method="POST">
    <table>
        <tbody>
            <tr>
                <td>ID Unit</td>
                <td><input type="number" value="<?php echo "$data[id_unit]"; ?>" name="id_unit" readonly></td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>
                    <select name="id_kategori">
                        <option value="<?php echo "$data[id_kategori]"; ?>">(<?php echo "$data[id_kategori]"; ?>) - <?php echo "$data[nama_kategori]"; ?></option>
                        <?php list_kategori($db, $data['nama_kategori']) ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nama Unit</td>
                <td><input type="text" value="<?php echo "$data[nama_unit]"; ?>" name="nama_unit"></td>
            </tr>
            <tr>
                <td>Kondisi</td>
                <td><select name="kondisi">
                    <?php status_kondisi($data['kondisi']) ?>
                </select></td>
            </tr>
            <tr>
                <td>Spesifikasi</td>
                <td><textarea name="spesifikasi"><?php echo "$data[spesifikasi]"; ?></textarea>
            </tr>
            <tr>
                <td>Harga (Rp)</td>
                <td><input type="number" value="<?php echo "$data[harga]"; ?>" name="harga"></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><select name="status_unit">
                    <?php status_unit($data['status']) ?>
                </select></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button>Simpan</button>
                    <a href="?page=unit">Back</a>
                </td>
            </tr>
        </tbody>
    </table>
</form>