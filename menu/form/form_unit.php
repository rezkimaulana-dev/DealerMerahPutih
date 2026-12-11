<?php if (cek_login_status()): $data = render_data_unit($db); ?>

<section class="page-card form-card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Inventaris</span>
            <h1>Form Tambah / Ubah Unit</h1>
            <p>Lengkapi informasi unit motor yang akan disimpan ke inventaris dealer.</p>
        </div>
    </div>
<?php if (!empty($data['id_unit'])): ?>
<form action="?page=form_edit_unit_apply" method="POST">
<?php else: ?>
<form action="?page=form_tambah_unit_apply" method="POST">
<?php endif; ?>
    <table>
        <tbody>
            <?php if (!empty($data['id_unit'])): ?>
            <tr>
                <td>ID Unit</td>
                <td><input type="number" value="<?= $data['id_unit'] ?>" name="id_unit" readonly></td>
            </tr>
            <?php else: ?>
            <tr>
                <td>Admin as</td>
                <td><select name="id_admin">
                    <?php ambil_data_admin($db) ?>
                </select></td>
            </tr>
            <?php endif; ?>

            <tr>
                <td>Kategori</td>
                <td>
                    <select name="id_kategori">
                        <?php list_kategori($db, $data['id_kategori'] ?? '' ) ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nama Unit</td>
                <td><input type="text" value="<?= $data['nama_unit'] ?? '' ?>" name="nama_unit"></td>
            </tr>
            <tr>
                <td>Kondisi</td>
                <td>
                    <select name="kondisi">
                        <?php status_kondisi($data['kondisi'] ?? '') ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Spesifikasi</td>
                <td><textarea name="spesifikasi"><?= $data['spesifikasi'] ?? '' ?></textarea></td>
            </tr>
            <tr>
                <td>Harga (Rp)</td>
                <td><input type="number" value="<?= $data['harga'] ?? '' ?>" name="harga"></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <select name="status_unit">
                        <?php status_unit($data['status'] ?? '') ?>
                    </select>
                </td>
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
</section>
<?php endif; ?>