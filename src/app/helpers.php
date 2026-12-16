<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/** Échappe une valeur pour l'afficher dans du HTML (protection XSS). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '');
}

/** Construit l'URL relative d'une page de l'application. */
function url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $params);
}

/** URL relative d'une image de src/public/img si le fichier existe, sinon null (le visuel de secours prend le relais). */
function image_url(string $name): ?string
{
    return is_file(APP_ROOT . '/public/img/' . $name) ? 'img/' . $name : null;
}

// Envoi d'e-mails avec PHPMailer, comme dans l'exemple du cours (chapitre 10)
const MAIL_CONFIGURATION_FILE = APP_ROOT . '/config/mail.ini';

/** Lit le fichier de configuration mail.ini, ou retourne null s'il manque. */
function load_mail_config(): ?array
{
    if (!is_file(MAIL_CONFIGURATION_FILE)) {
        return null;
    }

    $config = parse_ini_file(MAIL_CONFIGURATION_FILE);

    return $config ?: null;
}

/**
 * Envoie un e-mail. Retourne true si l'e-mail est parti, false sinon.
 * $replyToEmail : adresse à qui on répond (formulaire de contact), facultatif.
 */
function send_mail(string $toEmail, string $toName, string $subject, string $body, string $replyToEmail = '', string $replyToName = ''): bool
{
    $config = load_mail_config();

    if ($config === null) {
        return false;
    }

    $host = $config['host'];
    $port = filter_var($config['port'], FILTER_VALIDATE_INT);
    $authentication = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
    $username = $config['username'];
    $password = $config['password'];
    $from_email = $config['from_email'];
    $from_name = $config['from_name'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->Port = $port;
        $mail->SMTPAuth = $authentication;
        if ($authentication) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $username;
            $mail->Password = $password;
        }
        $mail->CharSet = "UTF-8";
        $mail->Encoding = "base64";

        // Expéditeur et destinataire
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($toEmail, $toName);
        if ($replyToEmail !== '') {
            $mail->addReplyTo($replyToEmail, $replyToName);
        }

        // Contenu du mail
        $mail->isHTML(true);
        $mail->Subject = $subject;
        // nl2br transforme les sauts de ligne en balises <br> (version HTML du mail)
        $mail->Body = nl2br(htmlspecialchars($body));
        $mail->AltBody = $body;

        $mail->send();

        return true;
    } catch (Exception $e) {
        return false;
    }
}
