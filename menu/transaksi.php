<?php if (cek_login_status()): ?>
<h1>Riwayat Transaksi Penjualan</h1>
<hr>

<div class="aksi">
    <a href="?page=tambah_data_transaksi">Tambah Transaksi</a>
    <button>Cetak</button>
</div>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Nama Unit</th>
            <th>Sales</th>
            <th>Tanggal</th>
            <th>Harga Beli (Rp)</th>
            <th>Pembayaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php ambil_data_transaksi($db) ?>
    </tbody>
</table>
<?php else: ?>
<p>Anda Belum Login silahkan login ke <a href="?page=login">Login Page</a></p>
<?php endif; ?>