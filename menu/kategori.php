<h1>Data Kategori</h1>
<hr>
<div class="aksi">
    <?php if (cek_login_status()): ?>
    <a href="?page=tambah_data_kategori">Tambah Kategori</a>
    <?php endif; ?>
</div>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Id Kategori</th>
            <th>Nama Kategori</th>
            <?php if (cek_login_status()): ?>
            <th>Aksi</th>
            <?php endif; ?>
        </tr>
        <tbody>
            <?php ambil_data_kategori($db) ?>
        </tbody>
    </thead>
</table>