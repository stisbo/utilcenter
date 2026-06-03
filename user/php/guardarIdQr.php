<?php
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idVenta = $_POST['idVenta'];
    $idQr = $_POST['idQr'];
    $sql_select = "SELECT idVenta FROM tblVentasMaestro WHERE idVenta = '$idVenta';";
    $buscarid = $base_de_datos->query($sql_select);
    $contenido_venta = $buscarid->fetchAll(PDO::FETCH_OBJ);
    if(sizeof($contenido_venta) == 0){
        $idventa = 0;
        echo json_encode(array('success' => 0,'idventa' => 0,'tipo'=>''));
    }else{
        foreach ($contenido_venta as $row){
            $idventa = $row->idVenta;
            $consulta = " UPDATE tblVentasMaestro SET idQR = (?) WHERE idVenta = (?);";
            $sentencia = $base_de_datos->prepare($consulta);
            $resultado = $sentencia->execute([$idQr,$idVenta]); # Pasar en el mismo orden de los ?
            echo json_encode(array('success' => 0,'idventa' => $idVenta,'tipo'=>''));
        }
    }
}
else{
    echo json_encode(array('success' => 0,'idventa' => 0,'tipo'=>''));
}
?>