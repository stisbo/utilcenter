<?php
    include_once "../../conexion2.php";
    date_default_timezone_set('America/La_Paz');
    $hora = date("H:i", time());
    $fecha = date("Y-m-d", time());
    if(isset($_POST['id']) && isset($_POST['estado'])>0){
        $orden = trim($_POST['orden']);
        $estado = trim($_POST['estado']);
        if($estado == 'EN PROCESO'){
            $observe = 'POR ENTREGADO';
        }else{
            $observe = 'ENTREGADO';
        }
        $id = intval($_POST['id']);

        $sentencia = $base_de_datos->prepare("UPDATE tblVentasMaestro SET observaciones = '$observe', estado = ?,fechaComprobante=? WHERE idVenta = ?;");
        $resultado = $sentencia->execute([$estado,$fecha, $id]); # Pasar en el mismo orden de los ?
        if ($resultado === true && $estado == 'EN PROCESO') {
            $statu = 1;
        } else {
            $statu = 0;
        }
    }else{
        $statu = 0;
    }
    echo json_encode(array('confirma'=>$statu),true);
?>