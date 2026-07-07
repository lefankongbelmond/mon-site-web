<?php
/**
 * Envoi d'e-mails via PHPMailer (SMTP)
 */

require_once ROOT_PATH . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envoie un e-mail via SMTP.
 *
 * @param string $to        Adresse destinataire
 * @param string $subject   Objet
 * @param string $htmlBody  Corps HTML
 * @param string $replyTo   Adresse de réponse (optionnel)
 * @param string $replyName Nom de réponse (optionnel)
 */
function send_mail(string $to, string $subject, string $htmlBody, string $replyTo = '', string $replyName = ''): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = MAIL_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($to);

        if ($replyTo !== '') {
            $mail->addReplyTo($replyTo, $replyName);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody  = strip_tags($htmlBody);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erreur envoi mail: ' . $mail->ErrorInfo);
        return false;
    }
}
