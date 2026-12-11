    <?php $page = $page ?? ''; ?>
    <nav class="primary-nav" id="primary-navigation" aria-label="Navigasi utama">
    <a class="nav-link <?= $page === 'home' ? 'is-active' : '' ?>" href="?page=home" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
    <a class="nav-link <?= $page === 'unit' ? 'is-active' : '' ?>" href="?page=unit" <?= $page === 'unit' ? 'aria-current="page"' : '' ?>>Unit</a>
    <a class="nav-link <?= $page === 'kategori' ? 'is-active' : '' ?>" href="?page=kategori" <?= $page === 'kategori' ? 'aria-current="page"' : '' ?>>Kategori</a>
    <?php if (cek_login_status()): ?>
        <a class="nav-link <?= $page === 'sales' ? 'is-active' : '' ?>" href="?page=sales" <?= $page === 'sales' ? 'aria-current="page"' : '' ?>>Sales</a>
        <a class="nav-link <?= $page === 'transaksi' ? 'is-active' : '' ?>" href="?page=transaksi" <?= $page === 'transaksi' ? 'aria-current="page"' : '' ?>>Transaksi</a>
        <span class="admin-badge">Admin</span>
        <a class="nav-link nav-link--logout" href="?page=logout">
            <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#logout"></use></svg>
            Keluar
        </a>
    <?php else: ?>
        <a class="nav-link nav-link--login <?= $page === 'login' ? 'is-active' : '' ?>" href="?page=login" <?= $page === 'login' ? 'aria-current="page"' : '' ?>>
            <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#login"></use></svg>
            Login
        </a>
    <?php endif; ?>
</nav>