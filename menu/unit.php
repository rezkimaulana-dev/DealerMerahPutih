<h1>Daftar Unit Motor</h1>
<div class="aksi">
    <button>Cetak</button>
    <?php if (cek_login_status()): ?>
    <a href="?page=tambah_data_unit">Tambah Unit</a>
    <?php endif; ?>
    <input type="text" placeholder="Cari Nama unit...">
</div>
<hr>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Nama Unit</th>
            <th>Kondisi</th>
            <th>Spesifikasi</th>
            <th>Harga (Rp)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php ambil_data_unit($db) ?>
    </tbody>
</table>