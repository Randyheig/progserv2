<footer class="site-footer">
    <div class="footer-text">
        <!-- Choix de la langue : le formulaire envoie la langue choisie, index.php la garde dans un cookie -->
        <form class="lang" method="post" action="index.php?<?= e(http_build_query($_GET)) ?>" aria-label="<?= e($traductions['choose_language']) ?>">
            <button type="submit" name="language" value="fr" class="<?= $lang === 'fr' ? 'lang-active' : '' ?>">FR</button>
            <span class="lang-sep"></span>
            <button type="submit" name="language" value="en" class="<?= $lang === 'en' ? 'lang-active' : '' ?>">EN</button>
        </form>
        <p class="legal"><span><?= e($traductions['legal_cgv']) ?></span></p>
        <p class="legal"><span><?= e($traductions['legal_privacy']) ?></span></p>
    </div>
    <span class="footer-logo"><?php require APP_ROOT . '/views/partials/logo.php'; ?></span>
</footer>
