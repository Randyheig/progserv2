<?php
/**
 * Page profil (privée), avec la section admin pour les admins.
 *
 * @var array $user                              ligne de la table utilisateur
 * @var bool $isAdmin
 * @var \App\Entity\Skatepark[] $parksEnAttente
 */
?>
<section class="list-section">
    <h1 class="map-title"><?= e($traductions['profile_heading']) ?></h1>

    <ul class="profile-info">
        <li><strong><?= e($traductions['field_prenom']) ?> :</strong> <?= e($user['prenom']) ?></li>
        <li><strong><?= e($traductions['field_nom']) ?> :</strong> <?= e($user['nom']) ?></li>
        <li><strong><?= e($traductions['field_mail_telephone']) ?> :</strong> <?= e($user['mail_telephone']) ?></li>
        <li><strong><?= e($traductions['field_npa']) ?> :</strong> <?= e($user['npa']) ?></li>
        <li><strong><?= e($traductions['field_role']) ?> :</strong> <?= e($user['role']) ?></li>
    </ul>

    <p><a class="btn" href="<?= e(url('logout')) ?>"><?= e($traductions['menu_logout']) ?></a></p>
</section>

<?php if ($isAdmin) { ?>
    <!-- Section admin : affichée seulement si $_SESSION['role'] vaut 'admin' -->
    <section class="list-section list-section-map">
        <h2 class="map-title"><?= e($traductions['admin_heading']) ?></h2>
        <p><?= e(sprintf($traductions['admin_count'], count($parksEnAttente))) ?></p>

        <div class="cards">
            <?php foreach ($parksEnAttente as $park) { ?>
                <div class="card">
                    <span class="card-photo">
                        <?php if ($park->getPhotoPrincipale() !== null) { ?>
                            <img src="<?= e($park->getPhotoPrincipale()) ?>" alt="<?= e($traductions['photo_of'] . ' ' . $park->getNom()) ?>" loading="lazy">
                        <?php } else { ?>
                            <span class="no-photo"><?= e($traductions['no_photo']) ?></span>
                        <?php } ?>
                    </span>
                    <span class="card-body">
                        <span class="card-title"><?= e($park->getNom()) ?></span>
                        <span class="card-meta">
                            <span class="badge"><?= e($park->getTaille()) ?></span>
                            <span class="card-address"><?= e($park->getAdresse()) ?></span>
                        </span>
                        <form class="admin-actions" method="post" action="<?= e(url('admin-validate')) ?>">
                            <input type="hidden" name="id" value="<?= e((string) $park->getId()) ?>">
                            <button class="btn" type="submit" name="decision" value="validee"><?= e($traductions['admin_accept']) ?></button>
                            <button class="btn btn-light" type="submit" name="decision" value="refusee"><?= e($traductions['admin_refuse']) ?></button>
                        </form>
                    </span>
                </div>
            <?php } ?>
        </div>

        <?php if ($parksEnAttente === []) { ?>
            <p class="empty"><?= e($traductions['admin_empty']) ?></p>
        <?php } ?>
    </section>
<?php } ?>
