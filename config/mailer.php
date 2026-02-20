<?php
/**
 * Kibondo Mailer — Envoi d'emails via SMTP (Titan Email)
 * Adaptée de la fonction send_mail() du projet STARAFRICA-GROUP
 */

// ─── Configuration SMTP ──────────────────────────────────────────────────────
define('MAIL_HOST',     'smtp.titan.email');
define('MAIL_PORT',     587);
define('MAIL_USER',     'notifications@starafrica-group.com');
define('MAIL_PASS',     'Asbl@2025');
define('MAIL_FROM',     'notifications@starafrica-group.com');
define('MAIL_FROM_NAME','Kibondo');
define('MAIL_CHARSET',  'UTF-8');

/**
 * Envoie un email HTML via SMTP avec PHPMailer (fallback socket SMTP).
 *
 * @param array|string $emailTo      Destinataire(s)
 * @param string       $subject      Sujet
 * @param string       $message      Corps HTML (injecté dans le template)
 * @param array        $cc_emails    CC éventuels
 * @param array        $attach       Pièces jointes (chemins absolus)
 * @return bool
 */
function send_mail($emailTo, $subject, $message, $cc_emails = [], $attach = []) {

    // Charger PHPMailer si disponible, sinon utiliser SMTP socket natif
    $vendorMailer = __DIR__ . '/../vendor/autoload.php';

    if (file_exists($vendorMailer)) {
        return _send_via_phpmailer($emailTo, $subject, $message, $cc_emails, $attach);
    } else {
        return _send_via_socket($emailTo, $subject, $message, $cc_emails);
    }
}

/**
 * Envoi via PHPMailer (recommandé — installer avec composer require phpmailer/phpmailer)
 */
function _send_via_phpmailer($emailTo, $subject, $message, $cc_emails = [], $attach = []) {
    require_once __DIR__ . '/../vendor/autoload.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Config SMTP
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;
        $mail->CharSet    = MAIL_CHARSET;
        $mail->Timeout    = 20;

        // Expéditeur
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);

        // Destinataires
        if (is_array($emailTo)) {
            foreach ($emailTo as $to) {
                $mail->addAddress(trim($to));
            }
        } else {
            $mail->addAddress(trim($emailTo));
        }

        // CC
        if (!empty($cc_emails)) {
            if (is_array($cc_emails)) {
                foreach ($cc_emails as $cc) {
                    $mail->addCC(trim($cc));
                }
            } else {
                $mail->addCC(trim($cc_emails));
            }
        }

        // Pièces jointes
        foreach ($attach as $file) {
            if (file_exists($file)) {
                $mail->addAttachment($file);
            }
        }

        // Contenu
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = generate_email_template($message);
        $mail->AltBody = strip_tags($message);

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log('[Kibondo Mailer] Erreur PHPMailer: ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Envoi via socket SMTP natif (fallback sans PHPMailer)
 * Supporte STARTTLS sur le port 587
 */
function _send_via_socket($emailTo, $subject, $message, $cc_emails = []) {
    $host    = MAIL_HOST;
    $port    = MAIL_PORT;
    $user    = MAIL_USER;
    $pass    = MAIL_PASS;
    $from    = MAIL_FROM;
    $fromName= MAIL_FROM_NAME;
    $charset = MAIL_CHARSET;

    $recipients = is_array($emailTo) ? $emailTo : [$emailTo];
    $ccList     = is_array($cc_emails) ? $cc_emails : ($cc_emails ? [$cc_emails] : []);

    $html = generate_email_template($message);

    // Headers MIME
    $boundary = md5(uniqid(time()));
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=$charset\r\n";
    $headers .= "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <$from>\r\n";
    if (!empty($ccList)) {
        $headers .= "Cc: " . implode(', ', $ccList) . "\r\n";
    }
    $headers .= "X-Mailer: KibondoMailer/1.0\r\n";

    // Connexion SMTP
    $errno = 0; $errstr = '';
    $socket = @fsockopen($host, $port, $errno, $errstr, 20);
    if (!$socket) {
        error_log("[Kibondo Mailer] Connexion SMTP échouée: $errstr ($errno)");
        return false;
    }

    $read = fgets($socket, 515);
    if (substr($read, 0, 3) != '220') { fclose($socket); return false; }

    // EHLO
    fputs($socket, "EHLO $host\r\n");
    while ($line = fgets($socket, 515)) { if (substr($line, 3, 1) == ' ') break; }

    // STARTTLS
    fputs($socket, "STARTTLS\r\n");
    $tls = fgets($socket, 515);
    if (substr($tls, 0, 3) == '220') {
        stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        fputs($socket, "EHLO $host\r\n");
        while ($line = fgets($socket, 515)) { if (substr($line, 3, 1) == ' ') break; }
    }

    // AUTH LOGIN
    fputs($socket, "AUTH LOGIN\r\n");
    fgets($socket, 515);
    fputs($socket, base64_encode($user) . "\r\n");
    fgets($socket, 515);
    fputs($socket, base64_encode($pass) . "\r\n");
    $auth = fgets($socket, 515);
    if (substr($auth, 0, 3) != '235') {
        error_log('[Kibondo Mailer] Authentification SMTP échouée');
        fclose($socket);
        return false;
    }

    // MAIL FROM
    fputs($socket, "MAIL FROM: <$from>\r\n");
    fgets($socket, 515);

    // RCPT TO
    $allTo = array_merge($recipients, $ccList);
    foreach ($allTo as $to) {
        fputs($socket, "RCPT TO: <" . trim($to) . ">\r\n");
        fgets($socket, 515);
    }

    // DATA
    fputs($socket, "DATA\r\n");
    fgets($socket, 515);

    $subjectEncoded = "=?UTF-8?B?" . base64_encode($subject) . "?=";
    $data  = "Subject: $subjectEncoded\r\n";
    $data .= "To: " . implode(', ', $recipients) . "\r\n";
    $data .= $headers . "\r\n";
    $data .= $html . "\r\n.\r\n";

    fputs($socket, $data);
    $sent = fgets($socket, 515);

    fputs($socket, "QUIT\r\n");
    fclose($socket);

    if (substr($sent, 0, 3) == '250') {
        return true;
    }

    error_log('[Kibondo Mailer] Envoi échoué: ' . $sent);
    return false;
}

/**
 * Génère le template HTML d'email (design STARAFRICA-GROUP adapté Kibondo)
 */
function generate_email_template($content) {
    $current_year = date('Y');
    $site_name    = defined('DB_NAME') ? 'Kibondo' : 'Kibondo'; // récupéré dynamiquement si besoin

    return '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kibondo</title>
    <style type="text/css">
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .email-header {
            background: linear-gradient(135deg, #1b5c6e 0%, #2a7f99 100%);
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }
        .email-header h1 {
            margin: 10px 0 0;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 2px;
        }
        .email-header p {
            margin: 6px 0 0;
            font-size: 13px;
            opacity: 0.85;
        }
        .email-content {
            padding: 40px;
        }
        .email-content p {
            margin: 15px 0;
            font-size: 14px;
            line-height: 1.8;
            color: #555;
        }
        .email-content h2 {
            color: #1b5c6e;
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .email-button {
            display: inline-block;
            background: linear-gradient(135deg, #1b5c6e 0%, #2a7f99 100%);
            color: #ffffff !important;
            padding: 14px 35px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: 600;
            font-size: 15px;
        }
        .alert-box {
            background-color: #e8f4f8;
            border-left: 4px solid #1b5c6e;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .alert-box.warning  { background-color: #fff3cd; border-left-color: #ffc107; }
        .alert-box.success  { background-color: #d4edda; border-left-color: #28a745; }
        .alert-box.danger   { background-color: #f8d7da; border-left-color: #dc3545; }
        .email-footer {
            background-color: #f9f9f9;
            border-top: 1px solid #e0e0e0;
            padding: 25px 30px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        .divider { height: 1px; background-color: #e0e0e0; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table th { background-color: #1b5c6e; color: #fff; padding: 12px; text-align: left; }
        table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
        table tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="email-container">

        <!-- Header -->
        <div class="email-header">
            <h1>🌟 KIBONDO</h1>
            <p>Votre partenaire commercial de confiance</p>
        </div>

        <!-- Content -->
        <div class="email-content">
            ' . $content . '
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="divider"></div>
            <p><strong>Kibondo</strong></p>
            <p>📧 contact@kibondo.com &nbsp;|&nbsp; 📱 +257 79 000 000 &nbsp;|&nbsp; 🌐 www.kibondo.com</p>
            <div class="divider"></div>
            <p style="font-size:11px;">
                © ' . $current_year . ' Kibondo. Tous droits réservés.<br>
                Si vous n\'êtes pas le destinataire prévu, veuillez supprimer cet e-mail.
            </p>
        </div>

    </div>
</body>
</html>';
}
