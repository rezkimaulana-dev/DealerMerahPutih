<section class="page-card">
    <div class="page-heading">
        <div>
            <h1>Daftar Unit Motor</h1>
            <p>Katalog unit tersedia</p>
        </div>
        <div class="page-actions">
            <button class="button button--secondary" type="button" onclick="window.print()">
                <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#print"></use></svg>
                Cetak
            </button>
            <?php if (cek_login_status()): ?>
                <a class="button button--primary" href="?page=tambah_data_unit">
                    <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#add"></use></svg>
                    Tambah Unit
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-toolbar">
        <label class="search-field">
            <span class="visually-hidden">Cari unit motor</span>
            <svg class="icon search-field__icon" aria-hidden="true"><use href="config/assets/icons.svg#search"></use></svg>
            <input type="search" data-table-search placeholder="Cari nama unit atau kategori...">
        </label>
    </div>

    <div class="table-wrapper mobile-card-wrapper">
        <table class="data-table unit-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Nama Unit</th>
                    <th>Kondisi</th>
                    <th>Spesifikasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <?php if (cek_login_status()): ?>
                        <th class="actions-column">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php ambil_data_unit($db) ?>
            </tbody>
        </table>
    </div>
</section>