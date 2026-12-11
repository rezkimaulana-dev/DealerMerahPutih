<nav>
    <hr>
    <a href="?page=home">Home</a>
    <a href="?page=unit">Unit</a>
    <a href="?page=kategori">Kategori</a>

    <?php if (cek_login_status()): ?>
        <a href="?page=sales">[Sales]</a>
        <a href="?page=transaksi">[Transaksi]</a>
        <a href="?page=login">[Logout]</a>
    <?php else: ?>
        <a href="?page=login">[Login]</a>
    <?php endif; ?>
    <hr>
</nav>