<?php if (cek_login_status()): ?>
<section class="page-card">
    <div class="page-heading">
        <div>
            <h1>Riwayat Transaksi</h1>
            <p>Catatan penjualan unit motor yang ditangani oleh tim sales.</p>
        </div>
        <div class="page-actions">
            <button class="button button--secondary" type="button" onclick="printData()">
                <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#print"></use></svg>
                Cetak
            </button>
            <a class="button button--primary" href="?page=tambah_data_transaksi">
                <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#add"></use></svg>
                Tambah Transaksi
            </a>
        </div>
    </div>
    <div class="table-toolbar">
        <label class="search-field">
            <span class="visually-hidden">Cari transaksi unit motor</span>
            <svg class="icon search-field__icon" aria-hidden="true"><use href="config/assets/icons.svg#search"></use></svg>
            <input type="search" data-table-search placeholder="Cari nama transaksi unit...">
        </label>
    </div>
    <div class="table-wrapper mobile-card-wrapper">
        <table class="data-table transaction-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Nama Unit</th>
                    <th>Sales</th>
                    <th>Tanggal</th>
                    <th>Harga Beli</th>
                    <th>Pembayaran</th>
                    <th class="actions-column">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php ambil_data_transaksi($db) ?>
            </tbody>
        </table>
    </div>
</section>
<?php else: ?>
<section class="page-card access-notice">
    <h1>Login diperlukan</h1>
    <p>Silakan masuk untuk melihat dan mengelola riwayat transaksi.</p>
    <a class="button button--primary" href="?page=login">
        <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#login"></use></svg>
        Login Admin
    </a>
</section>
<?php endif; ?>