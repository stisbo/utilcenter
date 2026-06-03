<?php

include_once "../../conexion2.php";
// ===================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../PHPMailer-master/src/Exception.php';
require '../../PHPMailer-master/src/PHPMailer.php';
require '../../PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);
// =================================================

$correo = trim($_POST['email']);

$sql4 = "SELECT * FROM tblVariablesMaestro;";
$sentencia4 = $base_de_datos->prepare($sql4);
$sentencia4->execute();
$row4 = $sentencia4->fetchAll(PDO::FETCH_OBJ);

try {
    //Server settings
    $mail->SMTPDebug = 0;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP

    $mail->Host       = 'webmail.superaswan.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication

    $mail->Username   = $row4[0]->emailRemitente;                     //SMTP username
    $mail->Password   = $row4[0]->passwordRemitente;                               //SMTP password
    $mail->SMTPSecure = 'none';
    $mail->Port       = 2525;

    //Recipients
    $mail->setFrom($row4[0]->emailRemitente, 'Aswan');
    // $mail->setFrom('notificacion@superaswan.com', 'Aswan');
    $mail->addAddress('info@superaswan.com', '');     //Add a recipient

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'NUEVA SUSCRIPCION';
    $mail->Body    = '
    Alguien desea suscribirse: <br>
    <b>Correo: </b> '. $correo .'<br>
    ';
    // $mail->Body    = 'Monto total: '.$row[0]->montoTotal.'Bs';

    $mail->send();

    $status_correo = 1;
} catch (Exception $e) {

    $status_correo = 2;
}
