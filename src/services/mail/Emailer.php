<?php

namespace src\services\mail;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

class Emailer {

    private $mailer;
    private $fromEmail;

    public function __construct() {
        $this->mailer = new PHPMailer(true);
        $this->fromEmail = $_ENV['EMAIL']; // Asumiendo que el correo se guarda en .env
    }

    public function enviarCorreo($email, $codigo, $asunto, $tipo) {
        // Determina el contenido basado en el tipo
        if ($tipo === 'activacion') {
            $titulo = 'Activación de Cuenta';
            $contenido = 'Su código de activación es:';
        } elseif ($tipo === 'recuperacion') {
            $titulo = 'Recuperación de Contraseña';
            $contenido = 'Su código de recuperación es:';
        } else {
            throw new Exception('Tipo de correo no válido.');
        }

        // El contenido del correo (HTML)
        $mensaje = "
        <html>
        <head>
            <title>$titulo</title>
            <style>
                .container {
                    font-family: Arial, sans-serif;
                    max-width: 600px;
                    margin: 0 auto;
                    padding: 20px;
                    border: 1px solid #ccc;
                    border-radius: 10px;
                    background-color: #f9f9f9;
                }
                .header {
                    text-align: center;
                    font-size: 24px;
                    font-weight: bold;
                    color: #333;
                    margin-bottom: 20px;
                }
                .content {
                    font-size: 18px;
                    color: #333;
                    line-height: 1.5;
                }
                .code {
                    font-size: 24px;
                    color: #d9534f;
                    font-weight: bold;
                    text-align: center;
                    margin: 20px 0;
                }
                .footer {
                    text-align: center;
                    font-size: 14px;
                    color: #777;
                    margin-top: 20px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>$titulo</div>
                <div class='content'>
                    <p>Hola,</p>
                    <p>$contenido</p>
                    <div class='code'>$codigo</div>
                    <p>Este código expirará en 1 hora.</p>
                </div>
                <div class='footer'>
                    <p>Tlapalería Escobedo</p>
                </div>
            </div>
        </body>
        </html>
        ";

        try {
            // Configuración de PHPMailer
            $this->mailer->isSMTP();
            $this->mailer->Host = 'smtp.titan.email'; // Servidor SMTP de Titan
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $_ENV['EMAIL']; // Usar el email de .env
            $this->mailer->Password = $_ENV['EMAIL_PASSWORD']; // Asume que guardas la contraseña en el .env
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = 587;
                // Establecer la codificación UTF-8
            $this->mailer->CharSet = 'UTF-8';
            // Establecer dirección del remitente
            $this->mailer->setFrom($this->fromEmail, 'Empresa');
            $this->mailer->addAddress($email); // Dirección del destinatario
            $this->mailer->Subject = $asunto;
            $this->mailer->Body = $mensaje;
            $this->mailer->isHTML(true); // Establecer el correo como HTML

           // Enviar el correo
        if ($this->mailer->send()) {
            return true;  // Correo enviado correctamente
        } else {
            return false; // Si el correo no fue enviado correctamente
        }
    } catch (Exception $e) {
        // Si ocurre un error en el envío, se puede capturarlo aquí
        // Devolvemos false para indicar que no se pudo enviar el correo
        return false;
    }
    }

    public function enviarNotificacionLogin($emailAdmin, $datosLogin)
{
    $titulo = 'Nuevo Inicio de Sesión';
    $usuario  = htmlspecialchars($datosLogin['usuario']);
    $ip       = htmlspecialchars($datosLogin['ip']);
    $fecha    = htmlspecialchars($datosLogin['fecha']);
    $hora     = htmlspecialchars($datosLogin['hora']);

    $mensaje = "
    <html>
    <head>
        <title>$titulo</title>
        <style>
            .container { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;
                         padding: 20px; border: 1px solid #ccc; border-radius: 10px;
                         background-color: #f9f9f9; }
            .header    { text-align: center; font-size: 24px; font-weight: bold;
                         color: #333; margin-bottom: 20px; }
            table      { width: 100%; border-collapse: collapse; margin-top: 10px; }
            td         { padding: 10px; border: 1px solid #ddd; font-size: 16px; color: #333; }
            td.label   { font-weight: bold; background-color: #f0f0f0; width: 40%; }
            .footer    { text-align: center; font-size: 14px; color: #777; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>$titulo</div>
            <p>Se ha registrado un nuevo inicio de sesión con los siguientes datos:</p>
            <table>
                <tr><td class='label'>Usuario</td><td>$usuario</td></tr>
                <tr><td class='label'>Fecha</td><td>$fecha</td></tr>
                <tr><td class='label'>Hora</td><td>$hora</td></tr>
                <tr><td class='label'>Dirección IP</td><td>$ip</td></tr>
            </table>
            <div class='footer'><p>Tlapalería Escobedo</p></div>
        </div>
    </body>
    </html>";

    try {
        $this->mailer->clearAddresses(); // Limpiar destinatarios anteriores
        $this->mailer->isSMTP();
        $this->mailer->Host       = 'smtp.titan.email';
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = $_ENV['EMAIL'];
        $this->mailer->Password   = $_ENV['EMAIL_PASSWORD'];
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = 587;
        $this->mailer->CharSet    = 'UTF-8';

        $this->mailer->setFrom($this->fromEmail, 'Empresa');
        $this->mailer->addAddress($emailAdmin);
        $this->mailer->Subject = 'Alerta: Nuevo inicio de sesión';
        $this->mailer->Body    = $mensaje;
        $this->mailer->isHTML(true);

        return $this->mailer->send();
    } catch (Exception $e) {
        return false;
    }
}
}
