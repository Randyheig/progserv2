<?php
/**
 * @var \App\Entity\Skatepark[] $parks
 * @var array $markers
 * @var \App\Repository\SkateparkFilter $filter
 * @var \App\Entity\Module[] $allModules
 */
$filterActive = $filter->getTaille() !== null || $filter->getEnvironnement() !== null || $filter->getModuleIds() !== [];
?>
<section class="map-section">
    <h1 class="map-title"><?= e($traductions['map_heading']) ?></h1>
    <div id="map" class="map" role="region" aria-label="<?= e($traductions['map_label']) ?>"></div>
</section>

<section class="list-section list-section-map">
    <form class="searchbar searchbar-wrap" action="index.php" method="get" role="search">
        <input type="hidden" name="page" value="map">
        <?php $searchValue = $filter->getQ() ?? ''; require APP_ROOT . '/views/partials/searchbar.php'; ?>

        <details class="filters" <?= $filterActive ? 'open' : '' ?>>
            <summary class="filters-btn"><?= e($traductions['filters']) ?></summary>
            <div class="filters-panel">
                <label for="f-taille"><?= e($traductions['filter_size']) ?></label>
                <select id="f-taille" name="taille">
                    <option value=""><?= e($traductions['filter_all']) ?></option>
                    <?php foreach (\App\Entity\Skatepark::TAILLES as $taille) { ?>
                        <option value="<?= e($taille) ?>" <?= $filter->getTaille() === $taille ? 'selected' : '' ?>><?= e($taille) ?></option>
                    <?php } ?>
                </select>

                <label for="f-env"><?= e($traductions['filter_env']) ?></label>
                <select id="f-env" name="env">
                    <option value=""><?= e($traductions['filter_both']) ?></option>
                    <?php foreach (\App\Entity\Skatepark::ENVIRONNEMENTS as $env) { ?>
                        <option value="<?= e($env) ?>" <?= $filter->getEnvironnement() === $env ? 'selected' : '' ?>><?= e($traductions['environnements'][$env]) ?></option>
                    <?php } ?>
                </select>

                <fieldset>
                    <legend><?= e($traductions['filter_modules']) ?></legend>
                    <?php foreach ($allModules as $module) { ?>
                        <label class="check">
                            <input type="checkbox" name="modules[]" value="<?= $module->getId() ?>" <?= in_array($module->getId(), $filter->getModuleIds(), true) ? 'checked' : '' ?>>
                            <?= e($traductions['module_names'][$module->getNom()] ?? $module->libelle()) ?>
                        </label>
                    <?php } ?>
                </fieldset>

                <button type="submit" class="btn"><?= e($traductions['filter_apply']) ?></button>
                <a class="btn btn-light" href="<?= e(url('map')) ?>"><?= e($traductions['filter_reset']) ?></a>
            </div>
        </details>
    </form>

    <h2 class="sr-only"><?= count($parks) ?> <?= e(count($parks) > 1 ? $traductions['map_count_many'] : $traductions['map_count_one']) ?></h2>

    <div class="cards">
        <?php foreach ($parks as $park) {
            require APP_ROOT . '/views/partials/skatepark_card.php';
        } ?>
    </div>

    <?php if ($parks === []) { ?>
        <p class="empty"><?= e($traductions['map_empty']) ?></p>
    <?php } ?>
</section>

<script>
    var parks = <?= json_encode($markers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    var map = L.map('map').setView([46.6, 6.6], 9);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: <?= json_encode($traductions['map_attribution']) ?>
    }).addTo(map);

    var points = [];
    parks.forEach(function (park) {
        var link = document.createElement('a');
        link.href = park.url;
        link.textContent = park.nom;
        L.marker([park.lat, park.lng]).addTo(map).bindPopup(link);
        points.push([park.lat, park.lng]);
    });
    if (points.length > 1) {
        map.fitBounds(points, { padding: [30, 30] });
    } else if (points.length === 1) {
        map.setView(points[0], 14);
    }
</script>
