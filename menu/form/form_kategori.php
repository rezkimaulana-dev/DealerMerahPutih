<?php if (cek_login_status()): $data = render_data_kategori($db) ?>

<section class="page-card form-card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Inventaris</span>
            <h1>Form Tambah / Ubah Kategori</h1>
            <p>Masukkan nama kategori untuk mengelompokkan unit motor.</p>
        </div>
    </div>

<?php if (!empty($data['id_kategori'])): ?>
<form action="?page=form_edit_kategori_apply" method="POST">
<?php else: ?>
<form action="?page=form_tambah_kategori_apply" method="POST">
<?php endif; ?>
    <table>
        <tbody>
            <?php if (!empty($data['id_kategori'])): ?>
            <tr>
                <td>ID Kategori</td>
                <td><input type="number" value="<?= $data['id_kategori'] ?? '' ?>" name="id_kategori" readonly></td>
            </tr>
            <?php endif; ?>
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
</section>
<?php endif; ?>