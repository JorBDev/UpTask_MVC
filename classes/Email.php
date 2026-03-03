<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email {
    protected $email;
    protected $nombre;
    protected $token;

    public function __construct($email, $nombre, $token){
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;

    }

    public function enviarConfirmacion() {

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = '2d2dfb5bbc6da4';
        $mail->Password = 'bfc40bd28e57fd';

        $mail->setFrom('cuentas@uptaks.com', 'Uptaks');
        $mail->addAddress($this->email, $this->nombre);
        $mail->Subject = 'Confirmar cuenta';

        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $contenido = '<html>';
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong>!<br>";
        $contenido .= "Para confirmar tu cuenta, haz click en el siguiente enlace:<br>";
        $contenido .= "<a href='http://localhost:3000/confirmar?token=" . $this->token . "'>Confirmar cuenta</a><br><br>";
        $contenido .= "Si tu no hiciste esta solicitud, ignora este mensaje.</p>";
        $contenido .= '</html>';

        $mail->Body = $contenido;

        // Enviar el email
        $mail->send();
    }

    public function enviarOlvide(){

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Port = 2525;
        $mail->Username = '2d2dfb5bbc6da4';
        $mail->Password = 'bfc40bd28e57fd';

        $mail->setFrom('cuentas@uptaks.com', 'Uptaks');
        $mail->addAddress($this->email, $this->nombre);
        $mail->Subject = 'Recuperar cuenta';

        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $contenido = '<html>';
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong>!<br>";
        $contenido .= "Para recuperar tu cuenta, haz click en el siguiente enlace:<br>";
        $contenido .= "<a href='http://localhost:3000/reestablecer?token=" . $this->token . "'>Recuperar cuenta</a><br><br>";
        $contenido .= "Si tu no hiciste esta solicitud, ignora este mensaje.</p>";
        $contenido .= '</html>';

        $mail->Body = $contenido;

        // Enviar el email
        $mail->send();
    }
}
