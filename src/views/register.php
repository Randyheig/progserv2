<section class="list-section auth">
    <h1 class="map-title"><?= e($traductions['register_heading']) ?></h1>

    <?php if ($error) { ?>
        <p class="auth-error"><?= e($error) ?></p>
    <?php } ?>

    <?php if ($success) { ?>
        <p class="auth-success"><?= e($success) ?></p>
        <p><a class="btn" href="<?= e(url('login')) ?>"><?= e($traductions['login_now']) ?></a></p>
    <?php } ?>

    <form class="auth-form" method="post" action="<?= e(url('register')) ?>">
        <label for="nom">
            <?= e($traductions['field_nom']) ?>
            <input type="text" id="nom" name="nom" required>
        </label>

        <label for="prenom">
            <?= e($traductions['field_prenom']) ?>
            <input type="text" id="prenom" name="prenom" required>
        </label>

        <label for="mail_telephone">
            <?= e($traductions['field_mail_telephone']) ?>
            <input type="text" id="mail_telephone" name="mail_telephone" required>
        </label>

        <label for="npa">
            <?= e($traductions['field_npa']) ?>
            <input type="text" id="npa" name="npa" required>
        </label>

        <label for="password">
            <?= e($traductions['field_password_min']) ?>
            <input type="password" id="password" name="password" required minlength="8">
        </label>

        <label for="confirm_password">
            <?= e($traductions['field_confirm_password']) ?>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
        </label>

        <button class="btn" type="submit"><?= e($traductions['register_button']) ?></button>
    </form>

    <p><?= e($traductions['already_account']) ?> <a href="<?= e(url('login')) ?>"><?= e($traductions['login_link']) ?></a></p>
</section>
