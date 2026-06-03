     
<?php
    include_once "../../conexion2.php";
    $email ="";
    $emailmd5 ="";
    $password ="";
    $cliente = "";
    $idcliente = 0;
    $tipo = 'EN LINEA';
    $pago = 'NO';
    // 'usuario':usuario,'pass':pass,'nombre':nombre,'razon':razon,'nit_ci':nit_ci

    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
        $emailmd5 = md5($email);
    }
    if (isset($_POST['pass'])) {                        
        $password = trim($_POST['pass']);
    }
    $vec = array();
    if (isset($_POST['nombre'])) {
        $cliente= trim($_POST['nombre']);
    }else{
        $vec = explode('@',$email);
        if(sizeof($vec)>0){
            $cliente = $vec[0];
        }else{
            $cliente = '';
        }
    }
    //verificar si es email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(array('status'=>0,'cliente'=>$cliente,'idcliente'=> $idcliente,'vecotr'=>$vec, 'msg' => 'Correo no válido'),true);
        exit();
    }

    $msg = '';
    
    $sentencia_buscar = $base_de_datos->query("SELECT * FROM tblClientes WHERE email = '$email';");
    $contenido_buscar  = $sentencia_buscar ->fetchAll(PDO::FETCH_OBJ);

    if(sizeof($contenido_buscar) > 0 || strlen($email) == 0){
        $val = 0;
        $msg = 'El correo ya existe';
    }else{
        $val = 1;
        $apellidoPaterno='';$apellidoMaterno='';$CI= 0;$celular='';$NIT= 0; $razonSocial='';$latitud=''; $longitud= ''; $domicilio = '';
        $sentencia_insert = $base_de_datos->prepare("INSERT INTO tblClientes(nombre,usuario,email,password,tipoRegistro,emailmd5,apellidoPaterno,apellidoMaterno,CI,celular,NIT,razonSocial,latitud,longitud,domicilio,pagoContraEntrega) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);");
        $resultado_insert = $sentencia_insert->execute([$cliente, $cliente, $email, $password, $tipo, $emailmd5, $apellidoPaterno, $apellidoMaterno, $CI, $celular, $NIT, $razonSocial, $latitud, $longitud, $domicilio, $pago]);
        if($resultado_insert){
            $sentencia = $base_de_datos->query("SELECT * FROM tblClientes WHERE email = '$email' AND nombre = '$cliente' AND usuario = '$cliente';");
            $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
            if(sizeof($contenido)> 0){
                foreach ($contenido as $row){
                    $idcliente=$row->idCliente;
                }
                $val = 1;
            }else{
                $val = 0;
            }
        }else{
            $val = 0;
        }
    }

    echo json_encode(array('status'=>$val,'cliente'=>$cliente,'idcliente'=> $idcliente,'vecotr'=>$vec, 'msg' => $msg),true);
?>  
                