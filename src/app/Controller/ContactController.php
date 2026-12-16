<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;

/** Formulaire de contact : envoie un e-mail à l'équipe (exercice du chapitre 10). */
class ContactController extends Controller
{
    /** Page de contact (affichage et traitement du formulaire). */
    public function contact(): void
    {
        global $traductions;

        $error = '';
        $success = '';

        // Traiter le formulaire de contact
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            // Validation des données
            if (empty($name) || empty($subject) || empty($message)) {
                $error = $traductions['error_required'];
            } elseif (empty($email)) {
                $error = $traductions['error_email'];
            } else {
                // Adresse de l'équipe, lue dans config/mail.ini
                $config = load_mail_config();

                // Création du corps du mail
                $body = "Vous avez reçu un nouveau message de {$name} <{$email}>.\n\n"
                    . "Sujet : {$subject}\n"
                    . "Message :\n"
                    . $message;

                // On répond directement à la personne grâce au "Reply-To"
                if ($config !== null && send_mail($config['to_email'], $config['to_name'], "Nouveau message de contact : {$subject}", $body, $email, $name)) {
                    $success = $traductions['contact_success'];
                } else {
                    $error = $traductions['error_mail'];
                }
            }
        }

        $this->render('contact', [
            'title' => $traductions['title_contact'],
            'error' => $error,
            'success' => $success,
        ]);
    }
}
