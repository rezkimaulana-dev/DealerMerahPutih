<?php $data = edit_data_unit_form($db); ?>

<h1>Form Tambah / Ubah Unit</h1>
<hr>
<form action="?page=form_edit_unit_apply" method="POST">
    <table>
        <tbody>
            <tr>
                <td>Kategori</td>
                <td>
                    <select name="kategori" id="kategori_set">
                        <option value="<?php echo "$data[nama_kategori]"; ?>"><?php echo "$data[nama_kategori]"; ?></option>
                        <?php list_kategori($db) ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nama Unit</td>
                <td><input type="text" value="<?php echo "$data[nama_unit]"; ?>"></td>
            </tr>
            <tr>
                <td>Kondisi</td>
                <td><input type="text" value="<?php echo "$data[kondisi]"; ?>"></td>
            </tr>
            <tr>
                <td>Spesifikasi</td>
                <td><textarea><?php echo "$data[spesifikasi]"; ?></textarea>
            </tr>
            <tr>
                <td>Harga (Rp)</td>
                <td><input type="text" value="<?php echo "$data[harga]"; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button>Simpan</button>
                    <button>Batal</button>
                </td>
            </tr>
        </tbody>
    </table>
</form>