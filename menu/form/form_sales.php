<?php if (cek_login_status()): $data = render_data_sales($db) ?>

<section class="page-card form-card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Administrasi</span>
            <h1>Form Tambah / Ubah Data Sales</h1>
            <p>Lengkapi identitas dan informasi kontak tenaga penjual.</p>
        </div>
    </div>
<?php if(!empty($_GET['id_sales'])): ?>
<form action="?page=form_edit_sales_apply" method="POST">
<?php else: ?>
<form action="?page=form_tambah_sales_apply" method="POST">
<?php endif; ?>
    <table>
        <tbody>
            <?php if(!empty($_GET['id_sales'])): ?>
            <tr>
                <td>ID Sales</td>
                <td><input type="number" value="<?= $data['id_sales'] ?? '' ?>" name="id_sales" readonly></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td>Nama Sales</td>
                <td><input type="text" value="<?= $data['nama'] ?? '' ?>" name="nama_sales"></td>
            </tr>
            <tr>
                <td>Kontak</td>
                <td><input type="text" value="<?= $data['kontak'] ?? '' ?>" name="kontak"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button>Simpan</button>
                    <a href="?page=sales">Back</a>
                </td>
            </tr>
        </tbody>
    </table>
</form>
</section>
<?php endif; ?>