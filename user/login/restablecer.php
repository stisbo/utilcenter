     
<?php

    include_once "../../conexion2.php";

    date_default_timezone_set('America/La_Paz');
    $fecha = date("Y-m-d", time());
    $idcliente = intval($_POST['idcliente']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['pass']); 
    $avisos = '';
    if($idcliente > 0){
        $sql = "UPDATE tblClientes SET password='$pass' WHERE idCliente = $idcliente AND email = '$email';";
        $sentencia_insert = $base_de_datos->prepare($sql);
        $resultado_insert = $sentencia_insert->execute();
        if($resultado_insert){
            $val = 1;
            $avisos = 'Actualizado';
        }else{
            $val = 0;
            $avisos = 'No se pudo actualizar';
        }
    }else{
        $val = 0;
        $avisos = 'Cliente no Encontrado';
    }

    echo json_encode(array('confirma'=>$val,'avisos'=> $avisos),true);
?>  
                