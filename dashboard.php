<?php
session_start();
$page = $_GET['page'] ?? 'home';
include 'config/koneksi.php';
include 'config/functions.php';
$pesan_alert = null;
$jenis_error = $_GET['error'] ?? '';
$pesan_error = is_string($jenis_error) ? pesan_error($jenis_error) : null;

if ($page == 'cek_login') {
	$pesan_alert = login($db);
}

if ($page == 'logout') {
	$pesan_alert = logout();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Merah Putih | Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="config/styles/styles.css">
</head>
<body
    class="<?= $page === 'login' && !cek_login_status() ? 'login-page' : '' ?>"
    data-alert-message="<?= htmlspecialchars($pesan_alert ?? '', ENT_QUOTES, 'UTF-8') ?>"
>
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
    <?php if ($pesan_error !== null): ?>
        <dialog class="error-dialog" id="error-dialog" aria-labelledby="error-dialog-title" aria-describedby="error-dialog-message">
            <div class="error-dialog__icon" aria-hidden="true">!</div>
            <div class="error-dialog__content">
                <p class="error-dialog__eyebrow">Terjadi kesalahan</p>
                <h2 id="error-dialog-title">Permintaan tidak berhasil</h2>
                <p id="error-dialog-message"><?= htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <form method="dialog" class="error-dialog__actions">
                <button class="button button--primary" type="submit" autofocus>Dimengerti</button>
            </form>
        </dialog>
    <?php endif; ?>
    <dialog class="error-dialog confirm-dialog" id="confirm-dialog" aria-labelledby="confirm-dialog-title" aria-describedby="confirm-dialog-message">
        <button class="confirm-dialog__close" type="button" aria-label="Tutup konfirmasi">
            <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#close"></use></svg>
        </button>
        <div class="confirm-dialog__heading">
            <div class="error-dialog__icon confirm-dialog__icon" aria-hidden="true">
                <svg class="icon"><use href="config/assets/icons.svg#delete"></use></svg>
            </div>
            <div class="error-dialog__content">
                <p class="error-dialog__eyebrow confirm-dialog__eyebrow">Konfirmasi Penghapusan</p>
                <h2 id="confirm-dialog-title">Hapus data?</h2>
            </div>
        </div>
        <p class="confirm-dialog__message" id="confirm-dialog-message"></p>
        <div class="confirm-dialog__item" id="confirm-dialog-item" hidden>
            <div>
                <strong id="confirm-dialog-name"></strong>
                <p id="confirm-dialog-meta"></p>
            </div>
            <strong class="confirm-dialog__price" id="confirm-dialog-price"></strong>
        </div>
        <form method="dialog" class="error-dialog__actions confirm-dialog__actions">
            <button class="button button--secondary" type="submit" value="cancel">Batal</button>
            <button class="button button--danger" id="confirm-dialog-submit" type="submit" value="confirm">Hapus</button>
        </form>
    </dialog>
    <?php include 'footer.php' ?>
    <script src="config/js/dashboard.js"></script>
    <script src="config/js/format.js"></script>
    <script src="config/js/print.js"></script>
</body>
</html>