<?php

// Librería PHPMailer para enviar correos por Gmail
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

// ----- Datos de la cuenta que envía -----
// 1. En la cuenta de Gmail activar la verificación en dos pasos.
// 2. Crear una "Contraseña de aplicación" y pegarla en CORREO_CLAVE.
// 3. Cambiar CORREO_ACTIVO a true.
define('CORREO_ACTIVO', true);
define('CORREO_USUARIO', 'joselopezpava0403@gmail.com');
define('CORREO_CLAVE', 'uuzz venu zmpu eaoo');

// Envía un correo. Devuelve true si se envió y false si no.
function enviarCorreo($para, $nombre, $asunto, $mensajeHtml)
{
    if (!CORREO_ACTIVO) {
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = CORREO_USUARIO;
        $mail->Password = CORREO_CLAVE;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;

        $mail->setFrom(CORREO_USUARIO, 'Préstamo de Equipos');
        $mail->addAddress($para, $nombre);
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $mensajeHtml;

        return $mail->send();

    } catch (Exception $e) {
        // Si el correo falla, el préstamo igual queda guardado
        return false;
    }
}
