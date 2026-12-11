<?php if (!cek_login_status()): ?>
<div class="login-layout">
    <header class="login-brand">
        <img class="login-brand__logo" src="config/assets/logo_dealer.png" alt="Logo Dealer Motor Merah Putih">
        <h1>Dealer Motor Merah Putih</h1>
        <p>Masuk ke panel administrasi dealer</p>
    </header>

    <section class="page-card login-card">
        <h2 class="login-card__title">Login Admin</h2>
        <form class="login-form" action="?page=cek_login" method="POST">
            <div class="login-field">
                <label for="login-user">Nama</label>
                <input id="login-user" type="text" name="user" placeholder="Masukkan nama admin" autocomplete="username">
            </div>
            <div class="login-field">
                <label for="login-password">Password</label>
                <div class="password-field">
                    <input id="login-password" type="password" name="pass" placeholder="Masukkan password" autocomplete="current-password">
                    <button class="password-toggle" type="button" data-password-toggle aria-controls="login-password" aria-label="Tampilkan password" aria-pressed="false">
                        <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#visibility"></use></svg>
                    </button>
                </div>
            </div>
            <button class="login-submit" type="submit">
                <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#login"></use></svg>
                Login
            </button>
        </form>
        <hr class="login-card__divider">
        <a class="login-back" href="?page=home">
            <svg class="icon" aria-hidden="true"><use href="config/assets/icons.svg#arrow_back"></use></svg>
            Kembali ke Home
        </a>
    </section>
</div>
<?php else:
    header('Location: dashboard.php?page=logout');
    exit;
endif; ?>