<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once "../vendor/autoload.php";
require_once "../config/setting.php";
require_once "../database/Conexion.php";

if (isset($_POST['send'])) {
    if (!empty($_POST['email'])) {
        $_SESSION['email'] = $_POST['email'];
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $Usuario = ConsultarUsuarioPorEmail($_POST['email']);
            if (count($Usuario) > 0) {
                // enviar el correo

                $token_ = bin2hex(random_bytes(32));

                if (updateUser($token_, TIEMPO_VIDA, $Usuario[0]->id_usuario)) {
                    EnviarCorreoResetPassword($Usuario[0]->email, $Usuario[0]->name, $Usuario[0]->id_usuario, $token_);
                }

                $_SESSION['response'] = 'Hemos enviado un correo';
                $_SESSION['type'] = 'success';
            } else {
                $_SESSION['response'] = 'No hemos encontrado el email ingresado.';
                $_SESSION['type'] = 'danger';
            }
        } else {
            $_SESSION['response'] = 'Lo que escribiste no es un email válido.';
            $_SESSION['type'] = 'danger';
        }
    } else {
        $_SESSION['response'] = 'Ingrese su correo electrónico.';
        $_SESSION['type'] = 'danger';
    }
    header("Location:../view/reset_password.php");
}

// método que consulta al usuario por correo
function ConsultarUsuarioPorEmail($email)
{
    $conex = new Conexion;

    //consultamos
    $conex->sql = "SELECT * FROM usuarios WHERE email = :email";

    try {
        $conex->pps = $conex->getConecction()->prepare($conex->sql);
        $conex->pps->bindParam(":email", $email);
        $conex->pps->execute();

        return $conex->pps->fetchAll(PDO::FETCH_OBJ);
    } catch (\Throwable $e) {
        echo $e->getMessage();
    } finally {
        $conex->closeDataBase();
    }
}

/** Actualizamos Usuario */
function updateUser($token, $tiempo_vida, $User_Id)
{
    $conex = new Conexion;

    $conex->sql = "UPDATE usuarios SET request_password=:request_password,token_password=:token_password,expired_session=:expired_session WHERE id_usuario=:id_usuario";

    try {
        $conex->pps = $conex->getConecction()->prepare($conex->sql);
        $conex->pps->bindValue(":request_password", 1);
        $conex->pps->bindParam(":token_password", $token);
        $conex->pps->bindParam(":expired_session", $tiempo_vida);
        $conex->pps->bindParam(":id_usuario", $User_Id);

        return $conex->pps->execute();
    } catch (\Throwable $e) {
        echo $e->getMessage();
    } finally {
        $conex->closeDataBase();
    }
}

/**
 * envio de correos electronicos
 */
function EnviarCorreoResetPassword($Correo, $NombreReceptor, $userid, $token_User)
{
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = HOST;                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = USERNAME;                     //SMTP username
        $mail->Password   = PASSWORD;                               //SMTP password
        $mail->SMTPSecure = SMTP_SECURE;            //Enable implicit TLS encryption
        $mail->Port       = PORT;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('gonzalop@colegionocturnosalamanca.com', 'Soporte');
        $mail->addAddress($Correo, $NombreReceptor);     //Add a recipient

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Reseteo de password';
        $mail->Body    = 'Usted ha solicitado un reseteo de contrase&ntilde;a <b><a href="http://localhost/reset_password/view/cambiar_password.php?id=' . $userid . '&token=' . $token_User . '">cambiar contrase&ntilde;a aqu&iacute;</a></b>';

        $mail->send();
        echo 'Mensaje enviado';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
