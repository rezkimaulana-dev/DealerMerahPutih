<?php if (cek_login_status()): ?>
<section class="page-card">
    <div class="page-heading">
        <div>
            <h1>Kelola Sales</h1>
            <p>Daftar tenaga penjual yang terdaftar pada sistem dealer.</p>
        </div>
        <a class="button button--primary" href="?page=tambah_data_sales">
            <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#person_add"></use></svg>
            Tambah Sales
        </a>
    </div>

    <div class="table-toolbar">
        <label class="search-field">
            <span class="visually-hidden">Cari sales</span>
            <svg class="icon search-field__icon" aria-hidden="true"><use href="config/assets/icons.svg#search"></use></svg>
            <input type="search" data-table-search placeholder="Cari ID sales, nama, atau kontak...">
        </label>
    </div>

    <div class="table-wrapper mobile-card-wrapper">
        <table class="data-table sales-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Sales</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th class="actions-column">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php ambil_data_sales($db) ?>
            </tbody>
        </table>
    </div>
</section>
<?php else: ?>
<section class="page-card access-notice">
    <h1>Login diperlukan</h1>
    <p>Silakan masuk untuk mengelola data sales.</p>
    <a class="button button--primary" href="?page=login">
        <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#login"></use></svg>
        Login Admin
    </a>
</section>
<?php endif; ?>