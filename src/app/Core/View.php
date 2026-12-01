<?php

declare(strict_types=1);

namespace App\Core;

/** Affiche un template de src/views à l'intérieur du layout commun. */
class View
{
    public static function render(string $template, array $data = []): void
    {
        // Traductions et langue chargées dans public/index.php
        global $traductions, $lang;

        extract($data, EXTR_SKIP);

        ob_start();
        require APP_ROOT . '/views/' . $template . '.php';
        $content = ob_get_clean();

        require APP_ROOT . '/views/layout.php';
    }
}
