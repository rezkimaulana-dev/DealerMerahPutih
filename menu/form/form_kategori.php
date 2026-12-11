<?php $data = render_data_kategori($db) ?>

<h1>Form Tambah Kategori</h1>
<hr>

<form action="?page=form_edit_kategori_apply" method="POST">
    <table>
        <tbody>
            <tr>
                <td>ID Kategori</td>
                <td><input type="number" value="<?= $data['id_kategori'] ?? '' ?>" name="id_kategori" readonly></td>
            </tr>
            <tr>
                <td>Nama Kategori</td>
                <td><input type="text" value="<?= $data['nama_kategori'] ?? '' ?>" name="nama_kategori"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button>Simpan</button>
                    <a href="?page=kategori">Back</a>
                </td>
            </tr>
        </tbody>
    </table>
</form>