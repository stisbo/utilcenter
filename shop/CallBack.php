<?php
include_once "../conexion.php";
include_once "../conexion2.php";
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
$my = getallheaders(); // Recuperacion de headers
try{
$autorizacion =  base64_decode(substr($my['Authorization'],5));
// autorizacion, donde se encuentra el nombre y el password
$autorizacion = explode(":", $autorizacion);
$user = "";
$pass ="";
$user = $autorizacion[0];
$pass = $autorizacion[1];

$sql3 = "SELECT usuario_sistema,password_sistema FROM tblVariablesMaestro WHERE idVariableMaestro = 1";
$var = sqlsrv_query($con,$sql3);

if($var === false) {
    die(print_r(sqlsrv_errors(), true));
}

while($row = sqlsrv_fetch_array($var, SQLSRV_FETCH_ASSOC)) {
    $sist = $row['usuario_sistema'];
    $pass2 = $row['password_sistema'];
}

$time = time();
$ress= file_get_contents('php://input');
$body = json_decode($ress, true);

if($sist === $user && $pass === $pass2){
    if(isset($body["Status"]) && isset($body["IdCorrelation"]) && isset($body["Id"])
    && isset($body["ServiceCode"]) && isset($body["BusinessCode"]) && isset($body["IdQr"])
    && isset($body["Currency"]) && isset($body["Gloss"]) && isset($body["ReceiverAccount"])
    && isset($body["ReceiverName"]) && isset($body["ReceiverDocument"]) && isset($body["ReceiverBank"])
    && isset($body["RequestDate"]) && isset($body["State"]) && isset($body["Amount"]) 
    && isset($body["Description"]) && isset($body["GenerateType"]) && isset($body["Version"])
    && isset($body["SingleUse"]) && isset($body["OperationNumber"])
    && isset($body["City"]) && isset($body["BranchOffice"]) && isset($body["Teller"])
    && isset($body["PhoneNumber"]) && isset($body["Collectors"]) && isset($body["CorrelationId"])
    ){
        $idQr = $body['Id'];
        $sql_select = "SELECT idVenta,idVentaUnica,respuestaJson FROM tblVentasMaestro WHERE idQR = '$idQr';";
        $buscarid = $base_de_datos->query($sql_select);
        $contenido = $buscarid->fetchAll(PDO::FETCH_OBJ);
        if(sizeof($contenido) == 0){
            $idventa1 = 0;
        }else{
            foreach ($contenido as $row){
                $idventa1 = $row->idVenta;
                $idVentaUnica = $row->idVentaUnica;
                $respuestaJson = $row->respuestaJson;
            }
        }
        if($idventa1!=0){
            if($idVentaUnica == $body['IdCorrelation']){
                if($respuestaJson==""){
                    if( $body["Status"]==='P' || $body["Status"] === 'U'){
                        // El estado está en procesado, sin errores
                        $state='000';
                        $message='Correcto'.$respuestaJson;
                        $data=array('Id'=>$body["Id"]);
                        if ( sqlsrv_begin_transaction( $con ) === false ) {
                            die( print_r( sqlsrv_errors(), true ));
                        }
                    
                        $idVenta = $body["IdCorrelation"];
                        $sql = "UPDATE tblVentasMaestro SET nroOperacion=(?), respuestaJson=(?) WHERE idVentaUnica = (?)";
                        $param = array($body["Id"],$ress,$idVenta);
                        $stmt1=sqlsrv_query($con,$sql,$param);
                        
                    
                        if($stmt1){
                            sqlsrv_commit( $con );
                            //echo "Transaccion consolidada.<br />";
                        }
                        else {
                            if( $stmt1 === false ) {
                                die( print_r( sqlsrv_errors(), true));
                        }
                            sqlsrv_rollback( $con );
                            //echo "Transaccion revertida.<br />";
                        }

                    }
                    else{
                        $state='017';
                        $message='Cancelación de la transacción';
                        $data=array('Id'=>"E-203"); 
                    }
                }else{
                    $state='022';
                    $message='La compra ya fue procesada';
                    $data=array('Id'=>"E-205"); 
                }
            }else{
                $state='021';
                $message='Error, el IdCorrelation no concuerda con el existente';
                $data=array('Id'=>"E-204");
            }
        }else{
            $state='020';
            $message='Error el id no fue generado';
            $data=array('Id'=>"E-202"); 
        }
    }
    else{
        $state='018';
        $message='Error en el body';
        $data=array('Id'=>"E-200");
    }
}
else{
    $state='019';
    $message='Error, usuario o password no validos';
    $data=array('Id'=>"E-201"); 
}}
catch(exception $e){
    $state='0'.strval(random_int(23,99));
    $message='Error General';
    $data=array('Id'=>"E-".strval(random_int(206,20000))); 
}
echo json_encode(array('State'=>$state,'Message'=>$message, 'Data'=>$data),true);