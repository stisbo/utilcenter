<?php

include_once "./conexion2.php";
// ===================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer-master/src/Exception.php';
require './PHPMailer-master/src/PHPMailer.php';
require './PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);
// =================================================

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$tipocomercio = $_POST['tipocomercio'];
$direccion = ($_POST['direccion'] != "")?$_POST['direccion']:"-";
$mensaje = ($_POST['mensaje'] != "")?$_POST['mensaje']:"-";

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
    $mail->setFrom($row4[0]->emailRemitente, 'Utilcenter');
    // $mail->setFrom('notificacion@superaswan.com', 'utilcenter');
    $mail->addAddress('info@superaswan.com', '');     //Add a recipient

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'QUIERO SER DISTRIBUIDOR';
    $mail->Body    = '
    <b>Nombre: </b> '. $nombre .'<br>
    <b>Correo: </b> '. $correo .'<br>
    <b>Teléfono: </b> '. $telefono . '<br>
    <b>Tipo de comercio: </b> '. $tipocomercio . '<br>
    <b>Dirección: </b> '. $direccion .'<br>
    <b>Mensaje: </b> '. $mensaje .'<br>
    ';
    // $mail->Body    = 'Monto total: '.$row[0]->montoTotal.'Bs';

    $mail->send();

    echo 1;
} catch (Exception $e) {

    echo 2;
}
