<header class="site-header">
    <details class="menu">
        <summary aria-label="<?= e($traductions['menu']) ?>"><span></span><span></span><span></span></summary>
        <nav>
            <a href="<?= e(url('home')) ?>"><?= e($traductions['menu_home']) ?></a>
            <a href="<?= e(url('map')) ?>"><?= e($traductions['menu_map']) ?></a>
            <a href="<?= e(url('contact')) ?>"><?= e($traductions['menu_contact']) ?></a>
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="<?= e(url('profile')) ?>"><?= e($traductions['menu_profile']) ?></a>
                <a href="<?= e(url('logout')) ?>"><?= e($traductions['menu_logout']) ?></a>
            <?php } else { ?>
                <a href="<?= e(url('login')) ?>"><?= e($traductions['menu_login']) ?></a>
                <a href="<?= e(url('register')) ?>"><?= e($traductions['menu_register']) ?></a>
            <?php } ?>
        </nav>
    </details>

    <a class="logo" href="<?= e(url('home')) ?>" aria-label="<?= e($traductions['logo_label']) ?>">
        <?php require APP_ROOT . '/views/partials/logo.php'; ?>
    </a>

    <!-- Bouton de connexion : mène à la connexion, ou au profil si on est connecté -->
    <?php if (isset($_SESSION['user_id'])) { ?>
        <a class="login-circle" href="<?= e(url('profile')) ?>" title="<?= e($traductions['menu_profile']) ?>">
            <?= e(mb_substr($_SESSION['prenom'], 0, 1)) ?>
        </a>
    <?php } else { ?>
        <a class="login-circle" href="<?= e(url('login')) ?>" title="<?= e($traductions['menu_login']) ?>"></a>
    <?php } ?>
</header>
