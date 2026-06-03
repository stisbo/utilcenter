<?php
include_once "../../conexion2.php";
$contehtml = ''; $contenido = null;
if(isset($_POST['email'])>0){
    $email = trim($_POST['email']);

    $variables = "SELECT * FROM tblSuscripcion WHERE correoSuscripcion = '$email';";
    $sentencia_var = $base_de_datos->query($variables);
    $contenido_var = $sentencia_var->fetchAll(PDO::FETCH_OBJ);

    if(sizeof($contenido_var) == 0){
      $sentencia = $base_de_datos->prepare("INSERT INTO tblSuscripcion(correoSuscripcion) VALUES (?);");
      $resultado = $sentencia->execute([$email]); # Pasar en el mismo orden de los ?
      if ($resultado === true) {
          $statu = 1;
          $sms = 'Gracias por suscribirte, en breve recibirás ofertas y novedades.';
          include ('./suscribirse_correo.php');
      } else {
          $statu = 0;
          $sms = 'No se pudo agregar su correo, vuelva a intentarlo.';
          $status_correo = 2;
      }
    }else{
      $statu = 0;
      $sms = 'El correo ya esta suscripto.';
      $status_correo = 2;
    }


}else{
    $statu = 0;
}
echo json_encode(array('confirma'=>$statu,'mensaje'=>$sms, 'correo'=>$status_correo),true);
?>
