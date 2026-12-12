<?php
session_start();
$page = $_GET['page'] ?? 'home';
include 'config/koneksi.php';
include 'config/functions.php';
$jenis_error = $_GET['error'] ?? '';
$pesan_error = is_string($jenis_error) ? pesan_error($jenis_error) : null;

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
    <script>
        const navToggle = document.querySelector('.mobile-nav-toggle');
        const primaryNav = document.querySelector('.primary-nav');
        const errorDialog = document.querySelector('#error-dialog');
        const confirmDialog = document.querySelector('#confirm-dialog');
        const confirmMessage = document.querySelector('#confirm-dialog-message');
        const confirmTitle = document.querySelector('#confirm-dialog-title');
        const confirmItem = document.querySelector('#confirm-dialog-item');
        const confirmName = document.querySelector('#confirm-dialog-name');
        const confirmMeta = document.querySelector('#confirm-dialog-meta');
        const confirmPrice = document.querySelector('#confirm-dialog-price');
        const confirmSubmit = document.querySelector('#confirm-dialog-submit');
        const confirmClose = document.querySelector('.confirm-dialog__close');
        let pendingConfirmationUrl = null;

        if (errorDialog instanceof HTMLDialogElement) {
            errorDialog.showModal();
        }

        if (
            confirmDialog instanceof HTMLDialogElement
            && confirmMessage
            && confirmTitle
            && confirmItem
            && confirmName
            && confirmMeta
            && confirmPrice
            && confirmSubmit
            && confirmClose
        ) {
            document.querySelectorAll('[data-confirm]').forEach((link) => {
                link.addEventListener('click', (event) => {
                    event.preventDefault();
                    pendingConfirmationUrl = link.href;
                    confirmMessage.textContent =
                        link.getAttribute('data-confirm-message')
                        ?? link.getAttribute('data-confirm')
                        ?? '';
                    confirmTitle.textContent = link.getAttribute('data-confirm-title') ?? 'Hapus data?';
                    confirmName.textContent = link.getAttribute('data-confirm-name') ?? '';
                    confirmMeta.textContent = link.getAttribute('data-confirm-meta') ?? '';
                    confirmPrice.textContent = link.getAttribute('data-confirm-price') ?? '';
                    confirmItem.hidden = !confirmName.textContent;
                    confirmPrice.hidden = !confirmPrice.textContent;
                    confirmSubmit.textContent = link.getAttribute('data-confirm-action') ?? 'Hapus';
                    confirmDialog.returnValue = '';
                    confirmDialog.showModal();
                });
            });

            confirmDialog.addEventListener('close', () => {
                const shouldProceed = confirmDialog.returnValue === 'confirm';
                const targetUrl = pendingConfirmationUrl;
                pendingConfirmationUrl = null;

                if (shouldProceed && targetUrl) {
                    window.location.assign(targetUrl);
                }
            });

            confirmClose.addEventListener('click', () => confirmDialog.close('cancel'));
        }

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

        document.querySelectorAll('[data-image-preview]').forEach((input) => {
            const preview = document.getElementById(input.getAttribute('data-image-preview'));
            if (!preview) return;

            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file || !file.type.startsWith('image/')) return;

                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    if (typeof reader.result === 'string') {
                        preview.src = reader.result;
                        preview.classList.remove('unit-image-preview--placeholder');
                    }
                });
                reader.readAsDataURL(file);
            });
        });
    </script>
</body>
</html>