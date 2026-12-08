<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Repository\SkateparkRepository;
use App\Repository\UtilisateurRepository;

/** Page profil (privée) et section admin (réservée aux admins). */
class ProfileController extends Controller
{
    private UtilisateurRepository $utilisateurs;
    private SkateparkRepository $skateparks;

    public function __construct()
    {
        $this->utilisateurs = new UtilisateurRepository(Database::getConnection());
        $this->skateparks = new SkateparkRepository(Database::getConnection());
    }

    /** Page profil : accessible uniquement aux personnes connectées. */
    public function show(): void
    {
        global $traductions;

        // Vérifie si l'utilisateur est authentifié
        if (!isset($_SESSION['user_id'])) {
            // Redirige vers la page de connexion si l'utilisateur n'est pas authentifié
            header('Location: ' . url('login'));
            exit();
        }

        // Récupère les informations de l'utilisateur dans la base de données
        $user = $this->utilisateurs->findById((int) $_SESSION['user_id']);

        // Le compte n'existe plus : on déconnecte
        if ($user === null) {
            session_destroy();
            header('Location: ' . url('login'));
            exit();
        }

        // Section admin : seulement pour les admins
        $isAdmin = $_SESSION['role'] === 'admin';
        $parksEnAttente = $isAdmin ? $this->skateparks->findEnAttente() : [];

        $this->render('profile', [
            'title' => $traductions['title_profile'],
            'user' => $user,
            'isAdmin' => $isAdmin,
            'parksEnAttente' => $parksEnAttente,
        ]);
    }

    /** Accepter ou refuser un skatepark : réservé aux admins. */
    public function validate(): void
    {
        global $traductions;

        // Vérifie si l'utilisateur est authentifié
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('login'));
            exit();
        }

        // Vérifie si l'utilisateur a le bon rôle
        if ($_SESSION['role'] !== 'admin') {
            // Accès refusé (403) si l'utilisateur n'est pas admin
            $this->render('403', ['title' => $traductions['title_forbidden']], 403);
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $decision = $_POST['decision'] ?? '';

        // On accepte seulement les deux décisions prévues
        if ($id > 0 && ($decision === 'validee' || $decision === 'refusee')) {
            $this->skateparks->updateEtat($id, $decision, (int) $_SESSION['user_id']);
        }

        // Retour sur le profil
        header('Location: ' . url('profile'));
        exit();
    }
}
