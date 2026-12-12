<section class="page-card">
    <div class="page-heading">
        <div>
            <h1>Data Kategori</h1>
            <p>Kelompokkan unit motor agar daftar inventaris lebih mudah dikelola.</p>
        </div>
        <?php if (cek_login_status()): ?>
            <a class="button button--primary" href="?page=tambah_data_kategori">
                <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#add"></use></svg>
                Tambah Kategori
            </a>
        <?php endif; ?>
    </div>

    <div class="table-wrapper mobile-card-wrapper">
        <table class="data-table category-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Kategori</th>
                    <th>Nama Kategori</th>
                    <?php if (cek_login_status()): ?>
                        <th class="actions-column">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php ambil_data_kategori($db) ?>
            </tbody>
        </table>
    </div>
</section>