<?php

declare(strict_types=1);

/**
 * Point d'entrée unique : chaque page s'appelle avec index.php?page=...
 * Le code de l'application vit dans src/app, hors du dossier public.
 */

const APP_ROOT = __DIR__ . '/..';

// Démarre la session (connexion des utilisateurs)
session_start();

require APP_ROOT . '/app/helpers.php';
require APP_ROOT . '/i18n/load-translation.php';

// Gestion multilingue (i18n) : la langue préférée est gardée dans un cookie
const COOKIE_NAME = 'lang';
const COOKIE_LIFETIME = 60 * 60 * 24 * 30; // 30 jours
const DEFAULT_LANG = 'fr';
const LANGUAGES = ['fr', 'en'];

// Changer la langue préférée (formulaire FR / EN du footer)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {
    $lang = $_POST['language'];

    // On accepte seulement les langues prévues
    if (!in_array($lang, LANGUAGES, true)) {
        $lang = DEFAULT_LANG;
    }

    setcookie(COOKIE_NAME, $lang, time() + COOKIE_LIFETIME);

    // On recharge la même page
    header('Location: index.php?' . http_build_query($_GET));
    exit;
}

// Déterminer la langue préférée
$lang = $_COOKIE[COOKIE_NAME] ?? DEFAULT_LANG;
if (!in_array($lang, LANGUAGES, true)) {
    $lang = DEFAULT_LANG;
}

$traductions = loadTranslation($lang);

// Chargement automatique : App\Core\Router => src/app/Core/Router.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = APP_ROOT . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Chargement automatique de PHPMailer, comme dans le cours (chapitre 10) :
// PHPMailer\PHPMailer\PHPMailer => src/PHPMailer/PHPMailer/PHPMailer.php
spl_autoload_register(function (string $class): void {
    $file = APP_ROOT . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use App\Controller\AuthController;
use App\Controller\ContactController;
use App\Controller\HomeController;
use App\Controller\MapController;
use App\Controller\ProfileController;
use App\Controller\SkateparkController;
use App\Core\Database;
use App\Core\Router;

Database::configure((require APP_ROOT . '/config/config.php')['db']);

$router = new Router();
$router->get('home', [HomeController::class, 'index']);
$router->get('map', [MapController::class, 'index']);
$router->get('skatepark', [SkateparkController::class, 'show']);

// Comptes : créer un compte, se connecter, se déconnecter
$router->get('register', [AuthController::class, 'register']);
$router->post('register', [AuthController::class, 'register']);
$router->get('login', [AuthController::class, 'login']);
$router->post('login', [AuthController::class, 'login']);
$router->get('logout', [AuthController::class, 'logout']);

// Formulaire de contact (public) : envoie un e-mail à l'équipe
$router->get('contact', [ContactController::class, 'contact']);
$router->post('contact', [ContactController::class, 'contact']);

// Pages privées : profil (personnes connectées) et décision admin (admins seulement)
$router->get('profile', [ProfileController::class, 'show']);
$router->post('admin-validate', [ProfileController::class, 'validate']);

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
$router->dispatch($page, $_SERVER['REQUEST_METHOD']);
