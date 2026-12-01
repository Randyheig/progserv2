<header class="site-header">
    <details class="menu">
        <summary aria-label="<?= e($traductions['menu']) ?>"><span></span><span></span><span></span></summary>
        <nav>
            <a href="<?= e(url('home')) ?>"><?= e($traductions['menu_home']) ?></a>
            <a href="<?= e(url('map')) ?>"><?= e($traductions['menu_map']) ?></a>
        </nav>
    </details>

    <a class="logo" href="<?= e(url('home')) ?>" aria-label="<?= e($traductions['logo_label']) ?>">
        <?php require APP_ROOT . '/views/partials/logo.php'; ?>
    </a>

    <!-- Emplacement du bouton de connexion (comptes pas encore actifs) -->
    <span class="login-circle" aria-hidden="true"></span>
</header>
