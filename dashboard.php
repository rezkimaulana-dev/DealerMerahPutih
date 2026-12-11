<?php
session_start();
$page = $_GET['page'] ?? 'home';
include 'config/koneksi.php';
include 'config/functions.php';

if ($page == 'cek_login') {
	$pesan = login($db);
    echo "<script>alert('$pesan');</script>";
}

if ($page == 'logout') {
	$pesan = logout();
    echo "<script>alert('$pesan');</script>";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Merah Putih | Dashboard</title>
    <link rel="stylesheet" href="config/styles/styles.css">
</head>
<body class="<?= $page === 'login' && !cek_login_status() ? 'login-page' : '' ?>">
    <header class="site-header">
        <div class="site-header__inner">
            <a class="brand-header" href="?page=home">
                <span class="brand-mark">
                    <img class="brand-logo" src="config/assets/logo_dealer.png" alt="">
                </span>
                <span class="brand-info">
                    <strong>Dealer Motor Merah Putih</strong>
                    <span class="brand-tagline--desktop">Sistem Informasi &amp; Administrasi Dealer Motor</span>
                    <span class="brand-tagline--mobile">Motor Baru &amp; Bekas</span>
                </span>
            </a>
            <button class="mobile-nav-toggle" type="button" aria-label="Buka navigasi" aria-controls="primary-navigation" aria-expanded="false">
                <svg class="icon icon--menu" aria-hidden="true"><use href="config/assets/icons.svg#menu"></use></svg>
            </button>
            <?php include 'menu.php'; ?>
        </div>
    </header>
    <main>
        <?php include 'konten.php' ?>
    </main>
    <?php include 'footer.php' ?>
    <script>
        const navToggle = document.querySelector('.mobile-nav-toggle');
        const primaryNav = document.querySelector('.primary-nav');

        if (navToggle && primaryNav) {
            navToggle.addEventListener('click', () => {
                const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
                navToggle.setAttribute('aria-expanded', String(!isExpanded));
                navToggle.setAttribute('aria-label', isExpanded ? 'Buka navigasi' : 'Tutup navigasi');
                primaryNav.classList.toggle('is-open', !isExpanded);
            });
        }

        document.querySelectorAll('[data-table-search]').forEach((searchInput) => {
            const table = searchInput.closest('.page-card')?.querySelector('.data-table');
            if (!table) return;

            searchInput.addEventListener('input', () => {
                const query = searchInput.value.trim().toLocaleLowerCase('id');
                table.querySelectorAll('tbody tr').forEach((row) => {
                    row.hidden = !row.textContent.toLocaleLowerCase('id').includes(query);
                });
            });
        });

        document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
            const passwordInput = document.getElementById(toggle.getAttribute('aria-controls'));
            const iconUse = toggle.querySelector('use');
            if (!passwordInput || !iconUse) return;

            toggle.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(isPassword));
                toggle.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
                iconUse.setAttribute(
                    'href',
                    isPassword
                        ? 'config/assets/icons.svg#visibility_off'
                        : 'config/assets/icons.svg#visibility'
                );
            });
        });
    </script>
</body>
</html>