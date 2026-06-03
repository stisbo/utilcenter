     
<?php

function validar_complemento($comple){
    $ucl = preg_match('/[A-Z]/', $comple); // Uppercase Letter
    $Dig = preg_match('/\d/', $comple); // Numeral
    $nos = preg_match('/\W/', $comple); // Non-alpha/num characters (allows underscore)
    if ($ucl && $Dig && !$nos) { // Negated on $nos here as well
        return true;
    } else {
        return false;
    }
}

    include_once "../../conexion2.php";

    date_default_timezone_set('America/La_Paz');
    $fecha = date("Y-m-d", time());
    $emailmd5 ="";
    $email ="";
    $password ="";
    $cliente = "";
    $idcliente = intval($_POST['id_user_cliente']); 
    $val_em = 0; $val_cl = 0;
    // nombres=wilson
    // materno=
    // razon=CALLIZAYA
    // usuario=scraft
    // phone=71500670
    // paterno=CALLIZAYA
    // cedula=345
    // complemento=
    // nit=345
    // pass=123
    // email=milowilhs%40gmail.com
    // direccion=
    // latitud=-16.504330
    // longitud=-68.140528

    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
        $emailmd5 = md5($email);
    }
    if (isset($_POST['pass'])) {
        $password = trim($_POST['pass']);
    }
    if (isset($_POST['nombres'])) {
        $nombres= trim($_POST['nombres']);
    }
    if (isset($_POST['usuario'])) {
        $usuario= trim($_POST['usuario']);
    }
    if (isset($_POST['razon'])) {
        $razon= trim($_POST['razon']);
    }
    if (isset($_POST['phone'])) {
        $phone= trim($_POST['phone']);
    }
    if (isset($_POST['materno'])) {
        $materno= trim($_POST['materno']);
    }
    if (isset($_POST['paterno'])) {
        $paterno= trim($_POST['paterno']);
    }
    if (isset($_POST['cedula'])) {
        $cedula= trim($_POST['cedula']);
    }
    if (isset($_POST['complemento'])) {
        $complemento= trim($_POST['complemento']);
    }
    if (isset($_POST['nit'])) {
        $nit= trim($_POST['nit']);
    }
    // if (isset($_POST['pass'])) {
    //     $pass= trim($_POST['pass']);
    // }
    if (isset($_POST['direccion'])) {
        $direccion= trim($_POST['direccion']);
    }
    if (isset($_POST['latitud'])) {
        $latitud= trim($_POST['latitud']);
    }
    if (isset($_POST['longitud'])) {
        $longitud= trim($_POST['longitud']);
    }
    $sentencia_buscar = $base_de_datos->query("SELECT * FROM tblClientes WHERE email = '$email';");
    $contenido_buscar  = $sentencia_buscar ->fetchAll(PDO::FETCH_OBJ);
    $avisos = '';
    if(sizeof($contenido_buscar )> 1){
        $val_em = false;
        $avisos .= 'El email ya existe. ';
    }else{
        $val_em = true;
    }

    $sentencia_buscar = $base_de_datos->query("SELECT * FROM tblClientes WHERE usuario = '$usuario';");
    $contenido_buscar  = $sentencia_buscar ->fetchAll(PDO::FETCH_OBJ);

    if(sizeof($contenido_buscar )> 1){
        $val_cl = false;
        $avisos .= 'El usuario ya existe. ';
    }else{
        $val_cl = true;
    }

    if (strlen($complemento) == 0) {
        $caso = true;
    } else {
        if (validar_complemento($complemento)) {
            $caso = true;
        } else {
            $avisos .= 'El usuario ya existe. ';
            $caso = false;
        }
    }
    $sql = "";
    if($val_em && $val_cl && $caso){
        $sql = "UPDATE tblClientes SET nombre='$nombres',razonSocial='$razon',NIT='$nit',domicilio='$direccion',email='$email',CI='$cedula',latitud='$latitud',longitud='$longitud',celular='$phone',usuario='$usuario',password='$password',apellidoPaterno='$paterno',apellidoMaterno='$materno',complemento='$complemento',emailmd5='$emailmd5' WHERE idCliente=$idcliente;";
        $sentencia_insert = $base_de_datos->prepare($sql);
        $resultado_insert = $sentencia_insert->execute();
        if($resultado_insert){
            $val = 1;
        }else{
            $val = 0;
        }
    }else{
        $val = 0;

    }

    echo json_encode(array('confirma'=>$val,'avisos'=> $avisos,'sql'=>$sql,'nombres'=> $nombres,'idcliente'=> $idcliente,'paterno'=> $paterno,'materno'=> $materno,'cedula'=> $cedula,'celular'=> $phone,'nits'=> $nit,'email'=> $email,'razon'=> $razon,'domicilio'=> $direccion,'latitud'=> $latitud,'longitud'=> $longitud,'usuario'=>$usuario),true);
?>  
                