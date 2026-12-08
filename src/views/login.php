<section class="list-section auth">
    <h1 class="map-title"><?= e($traductions['login_heading']) ?></h1>

    <?php if ($error) { ?>
        <p class="auth-error"><?= e($error) ?></p>
    <?php } ?>

    <form class="auth-form" method="post" action="<?= e(url('login')) ?>">
        <label for="mail_telephone">
            <?= e($traductions['field_mail_telephone']) ?>
            <input type="text" id="mail_telephone" name="mail_telephone" required autofocus>
        </label>

        <label for="password">
            <?= e($traductions['field_password']) ?>
            <input type="password" id="password" name="password" required>
        </label>

        <button class="btn" type="submit"><?= e($traductions['login_button']) ?></button>
    </form>

    <p><?= e($traductions['no_account']) ?> <a href="<?= e(url('register')) ?>"><?= e($traductions['register_link']) ?></a></p>
</section>
