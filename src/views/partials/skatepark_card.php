<?php
/**
 * Carte d'un skatepark (accueil, map).
 *
 * @var \App\Entity\Skatepark $park
 */
$fiche = url('skatepark', ['id' => $park->getId()]);
?>
<a class="card" href="<?= e($fiche) ?>">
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
        <?php if ($park->getDistanceKm() !== null) { ?>
            <span class="card-distance"><?= e(sprintf($traductions['distance'], number_format($park->getDistanceKm(), 1, '.', ''))) ?></span>
        <?php } ?>
    </span>
</a>
