<?php
session_start();
    include_once "../../conexion2.php";
    $username ="";
    $password ="";

    $nombres = "";
    $idcliente = 0;
    $paterno = "";
    $materno = "";
    $cedula = "";
    $celular = "";
    $nits = "";
    $email = "";
    $razon = "";
    $domicilio = "";
    $latitud = "";
    $longitud = "";
    $cedula = "";
    $pago = "NO";
    $idPrecio = 1;
    $descripcionPrecio = "Normal";
    if (isset($_POST['email'])) {
        $useremail = trim($_POST['email']);
    }
    if (isset($_POST['pass'])) {                        
        $password = trim($_POST['pass']);
    }                
    
    $sentencia = $base_de_datos->query("SELECT tbc.*, ISNULL(tcpe.idPrecio, 1) as idPrecio, tcpe.descripcionPrecio FROM tblClientes tbc LEFT JOIN tblConfiguracionPrecioEcommerce AS tcpe ON tcpe.tipoCliente = tbc.clasificacionCliente WHERE email = '$useremail' AND password = '$password';");
    $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);

    if(sizeof($contenido)> 0){
        foreach ($contenido as $row) {
            $idcliente = $row->idCliente;
            $nombres = $row->nombre;
            $usuario = $row->usuario; 
            $paterno = $row->apellidoPaterno;
            $materno = $row->apellidoMaterno;
            $cedula = $row->CI;
            $celular = $row->celular;
            $nits = $row->NIT;
            $email = $row->email;
            $razon = $row->razonSocial;
            $latitud = $row->latitud;
            $longitud = $row->longitud;
            $domicilio = $row->domicilio;
            $pago = $row->pagoContraEntrega;
            $idPrecio = $row->idPrecio;
            $descripcionPrecio = $row->descripcionPrecio;
            // if ($row->estado == 'NO' || $row->estado == null) {
            //     echo json_encode(array('status'=> 0, 'msg' => 'Cuenta inactiva'));
            //     die();
            // }
        }
        $precioId = $idPrecio;
        $_SESSION['idCliente'] = $idcliente;
        $_SESSION['estado'] = $row->estado;
        $_SESSION['clasificacionCliente'] = $row->clasificacionCliente ?? '';
        $_SESSION['idPrecio'] = $precioId;
        $val = 1;
    }else{
        $val = 0;
    }

    $query1 = $base_de_datos->query("SELECT * FROM tblVariablesMaestro;");
	$result1 = $query1->fetchAll(PDO::FETCH_OBJ);

	if(sizeof($result1) > 0){
        foreach ($result1 as $dat){
            $normal = floatval($dat->precioNormal);
            $medio = floatval($dat->precioMedio);
            $alto = floatval($dat->precioAlto);
            $descuento = floatval($dat->precioDescuento);
        }
	}else{
        $normal = '';
        $medio = '';
        $alto = '';
        $descuento = '';
    }

    echo json_encode(array('status'=> $val,'nombres'=> $nombres,'idcliente'=> $idcliente,'paterno'=> $paterno,'materno'=> $materno,'cedula'=> $cedula,'celular'=> $celular,'nits'=> $nits,'email'=> $email,'razon'=> $razon,'domicilio'=> $domicilio,'latitud'=> $latitud,'longitud'=> $longitud,'pago'=>$pago,'normal'=>$normal,'medio'=>$medio,'alto'=>$alto,'descuento'=>$descuento,'idPrecio'=>$idPrecio,'descripcionPrecio'=>$descripcionPrecio),true);
?>  