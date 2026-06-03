<?php
include_once "../../conexion2.php";

// ====================================
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../PHPMailer-master/src/Exception.php';
require '../../PHPMailer-master/src/PHPMailer.php';
require '../../PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);
// ====================================
$observ = '';
$emailEnviado = '';
$contehtml = '';
$contenido = null;
if (isset($_POST['id']) && isset($_POST['estado']) > 0) {
    $estado = trim($_POST['estado']);
    $orden = trim($_POST['orden']);
    if ($estado == '' && $orden == '') {
        $estado = 'PENDIENTE';
        $observ = 'POR ENTREGADO';
    } else if (strlen(trim($orden)) > 4) {
        $estado = 'PAGADO';
        $observ = 'ENTREGADO';
    } else {
        $estado = trim($_POST['estado']);
        $observ = 'POR ENTREGADO';
    }
    $id = (int) $_POST['id'];

    $sql = "SELECT *
            FROM tblVentasMaestro
            WHERE observaciones = 'ENTREGADO'
            AND estado = 'PAGADO'
            AND idVenta = :idVenta";

    $stmt = $base_de_datos->prepare($sql);
    $stmt->execute([':idVenta' => $id]);

    $existe = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($existe) {
        $statu = 1;
        $mensaje = 'Sin movimientos de inventario';
    } else {
        $mensaje = 'Realizando operacion de movimientos de inventario';
        $sentencia = $base_de_datos->prepare("UPDATE tblVentasMaestro SET observaciones = '$observ', estado = ? WHERE idVenta = ?;");
        $resultado = $sentencia->execute([$estado, $id]); # Pasar en el mismo orden de los ?
        if ($resultado === true && $estado == 'PAGADO') {
            $statu = 1;

            // ===================================
            $sql2 = "SELECT * FROM tblVentasMaestro WHERE idVenta = ?;";
            $sentencia2 = $base_de_datos->prepare($sql2);
            // $resultado2 = $sentencia2->execute([$id]);
            $sentencia2->execute([$id]);
            $row = $sentencia2->fetchAll(PDO::FETCH_OBJ);

            $idVenta = $row[0]->idVenta;
            $sql3 = "SELECT * FROM tblProductos tbp, tblVentasDetalle tbv WHERE tbv.idVenta = '$idVenta' AND tbv.idProducto = tbp.idProducto;";
            $sentencia3 = $base_de_datos->prepare($sql3);
            $sentencia3->execute();
            $row3 = $sentencia3->fetchAll(PDO::FETCH_OBJ);

            $sql4 = "SELECT * FROM tblVariablesMaestro;";
            $sentencia4 = $base_de_datos->prepare($sql4);
            $sentencia4->execute();
            $row4 = $sentencia4->fetchAll(PDO::FETCH_OBJ);

            $listaPedidos = '';
            $numeracion = 1;

            foreach ($row3 as $key) {
                $cantidad = $key->cantidad;
                $vecCantidad = explode(".", strval($cantidad));

                $listaPedidos .= $numeracion . '. ' . $key->nombreComercial . ' - cantidad: ' . $vecCantidad[0] . '<br>';
                $numeracion += 1;
            }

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
                $mail->addAddress($row4[0]->email, '');     //Add a recipient

                //Content
                $mail->isHTML(true);                                  //Set email format to HTML
                $mail->Subject = 'Nueva venta nro. ' . $row[0]->idVenta;
                $mail->Body    = '
                <b>Nombre: </b>' . $row[0]->nombres . ' ' . $row[0]->apellidoPaterno . ' ' . $row[0]->apellidoMaterno . '<br>
                <b>Dirección: </b>' . $row[0]->direccionEnvio . '<br>
                <b>Monto total: </b>' . $row[0]->montoTotal . 'Bs <br>
                <b>Lista de productos:</b><br>' . $listaPedidos;
                // $mail->Body    = 'Monto total: '.$row[0]->montoTotal.'Bs';

                $mail->send();
                $sql5 = "UPDATE tblVentasMaestro SET avisoCorreo = 'El correo fue enviado.' WHERE idVenta='$id';";
                $sentencia5 = $base_de_datos->prepare($sql5);
                $sentencia5->execute();
                $emailEnviado = 1;
            } catch (Exception $e) {
                $sql5 = "UPDATE tblVentasMaestro SET avisoCorreo = 'El correo no fue enviado.' WHERE idVenta='$id';";
                $sentencia5 = $base_de_datos->prepare($sql5);
                $sentencia5->execute();
                $emailEnviado = 2;
            }
            // ===================================

        } else {
            $statu = 0;
        }

    }
} else {
    $statu = 0;
    $mensaje = '';
}
echo json_encode(array('confirma' => $statu, 'estado' => $estado, 'email' => $emailEnviado, 'mensaje' => $mensaje), true);
