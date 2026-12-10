<?php if (cek_login_status()): ?>
<h1>Kelola Data Sales</h1>
<hr>

<div class="aksi">
    <a href="?page=tambah_data_sales">Tambah Sales</a>
    <input type="text" placeholder="Cari Sales...">
</div>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Id Sales</th>
            <th>Nama</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
        <tbody>
            <?php ambil_data_sales($db) ?>
        </tbody>
    </thead>
</table>
<?php else: ?>
<p>Anda Belum Login silahkan login ke <a href="?page=login">Login Page</a></p>
<?php endif; ?>