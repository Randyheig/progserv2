<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Repository\UtilisateurRepository;

/** Comptes : créer un compte, se connecter, se déconnecter. */
class AuthController extends Controller
{
    private UtilisateurRepository $utilisateurs;

    public function __construct()
    {
        $this->utilisateurs = new UtilisateurRepository(Database::getConnection());
    }

    /** Page de création de compte (affichage et traitement du formulaire). */
    public function register(): void
    {
        global $traductions;

        $error = '';
        $success = '';

        // Traiter le formulaire d'inscription
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $mailTelephone = trim($_POST['mail_telephone'] ?? '');
            $npa = trim($_POST['npa'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Validation des données
            if (empty($nom) || empty($prenom) || empty($mailTelephone) || empty($npa) || empty($password) || empty($confirmPassword)) {
                $error = $traductions['error_required'];
            } elseif ($password !== $confirmPassword) {
                $error = $traductions['error_password_match'];
            } elseif (strlen($password) < 8) {
                $error = $traductions['error_password_length'];
            } elseif ($this->utilisateurs->findByMailTelephone($mailTelephone) !== null) {
                // Vérifier si le compte existe déjà
                $error = $traductions['error_account_exists'];
            } else {
                // Hacher le mot de passe, puis créer le compte
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $this->utilisateurs->add($nom, $prenom, $mailTelephone, $npa, $hashedPassword);

                // E-mail de bienvenue (seulement si la personne a donné un e-mail, pas un téléphone)
                if (filter_var($mailTelephone, FILTER_VALIDATE_EMAIL)) {
                    $body = sprintf($traductions['mail_welcome_body'], $prenom);
                    send_mail($mailTelephone, "{$prenom} {$nom}", $traductions['mail_welcome_subject'], $body);
                }

                $success = $traductions['register_success'];
            }
        }

        $this->render('register', [
            'title' => $traductions['title_register'],
            'error' => $error,
            'success' => $success,
        ]);
    }

    /** Page de connexion (affichage et traitement du formulaire). */
    public function login(): void
    {
        global $traductions;

        // Si l'utilisateur est déjà connecté, le rediriger vers l'accueil
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . url('home'));
            exit();
        }

        $error = '';

        // Traiter le formulaire de connexion
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mailTelephone = trim($_POST['mail_telephone'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation des données
            if (empty($mailTelephone) || empty($password)) {
                $error = $traductions['error_required'];
            } else {
                // Récupérer l'utilisateur dans la base de données
                $user = $this->utilisateurs->findByMailTelephone($mailTelephone);

                // Vérifier le mot de passe
                if ($user !== null && password_verify($password, $user['mot_de_passe'])) {
                    // Authentification réussie : stocker les informations dans la session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['prenom'] = $user['prenom'];
                    $_SESSION['role'] = $user['role'];

                    // Rediriger vers la page d'accueil
                    header('Location: ' . url('home'));
                    exit();
                } else {
                    // Authentification échouée
                    $error = $traductions['error_login'];
                }
            }
        }

        $this->render('login', [
            'title' => $traductions['title_login'],
            'error' => $error,
        ]);
    }

    /** Déconnexion : détruit la session puis retourne à l'accueil. */
    public function logout(): void
    {
        // Vérifie si l'utilisateur est authentifié
        if (!isset($_SESSION['user_id'])) {
            // Redirige vers la page de connexion si l'utilisateur n'est pas authentifié
            header('Location: ' . url('login'));
            exit();
        }

        // Détruit la session
        session_destroy();

        header('Location: ' . url('home'));
        exit();
    }
}
