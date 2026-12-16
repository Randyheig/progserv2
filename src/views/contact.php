<section class="list-section auth">
    <h1 class="map-title"><?= e($traductions['contact_heading']) ?></h1>

    <?php if ($error) { ?>
        <p class="auth-error"><?= e($error) ?></p>
    <?php } ?>

    <?php if ($success) { ?>
        <p class="auth-success"><?= e($success) ?></p>
    <?php } ?>

    <form class="auth-form" method="post" action="<?= e(url('contact')) ?>">
        <label for="name">
            <?= e($traductions['field_name']) ?>
            <input type="text" id="name" name="name" required autofocus>
        </label>

        <label for="email">
            <?= e($traductions['field_email']) ?>
            <input type="email" id="email" name="email" required>
        </label>

        <label for="subject">
            <?= e($traductions['field_subject']) ?>
            <input type="text" id="subject" name="subject" required>
        </label>

        <label for="message">
            <?= e($traductions['field_message']) ?>
            <textarea id="message" name="message" rows="5" required></textarea>
        </label>

        <button class="btn" type="submit"><?= e($traductions['contact_button']) ?></button>
    </form>
</section>
