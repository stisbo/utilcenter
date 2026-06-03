<?php

include_once "../conexion2.php";

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

date_default_timezone_set('America/La_Paz');
$fecha = date("Y-m-d", time());
$fechadehora = date("Y-m-d H:i:s", time()); 
$avisos = ""; 

$response["status"] = 0;
$response["nro_operacion"] = 0;
$response["msg"] = "";


if (trim($_POST['llave']) === '6b66898659d90a298b920f9ef98a49ca153735b40b1ade2a14069d24ec7581f0') {
    try {

        if (!isset($_POST['idVenta']) || empty($_POST['idVenta'])) {
            throw new Exception("Parámetro idVenta no recibido");
        }

        $id_venta = intval($_POST['idVenta']);

        $sql = "SELECT estado, nroOperacion FROM tblVentasMaestro WHERE idVenta = :idVenta";

        $stmt = $base_de_datos->prepare($sql);
        $stmt->bindParam(':idVenta', $id_venta, PDO::PARAM_INT);
        $stmt->execute();

        $venta = $stmt->fetch(PDO::FETCH_OBJ);

            if($venta === false){
                $estado = null;
                $nro_operacion = null;
                throw new Exception("La venta no se encontro");
            }else{

                $estado = $venta->estado;
                $nro_operacion = $venta->nroOperacion;

                if ($nro_operacion > 0) {

                    if ($estado === 'EN PROCESO') {

                        $base_de_datos->beginTransaction();

                        $aux_indic = array();
                        $aux_store = array();
                        $aux_canti = array();
                        $aux_nombr = array();

                        $n = 0;
                        $sentencia_venta = $base_de_datos->query("SELECT tbd.idProducto,tbd.cantidad,tbd.idTienda,tbp.nombreComercial FROM tblVentasDetalle tbd, tblProductos tbp WHERE tbd.idProducto = tbp.idProducto AND tbd.idVenta = $id_venta;");
                        $contenido_venta = $sentencia_venta->fetchAll(PDO::FETCH_OBJ);
                        if(sizeof($contenido_venta) == 0){

                        }else{
                            foreach ($contenido_venta as $row){
                                $aux_indic[$n] = $row->idProducto;
                                $aux_store[$n] = $row->idTienda;
                                $aux_canti[$n] = $row->cantidad;
                                $aux_nombr[$n] = $row->nombreComercial;
                                $n += 1;
                            }
                        }
                        $tiendaventa = array();
                        $indic = array();
                        $canti = array();

                        $tiendaventa = $aux_store;
                        $indic = $aux_indic;
                        $canti = $aux_canti;
                        $nombr = $aux_nombr;

                        $desc = array();
                        for ($j = 0; $j < sizeof($tiendaventa); $j++) {
                            $existe = "existenciaT".$tiendaventa[$j];

                            $excu = "EXEC ver_stock @tienda = '$existe', @producto = ".$indic[$j].";";
                            $sentencia_ejec = $base_de_datos->prepare($excu);
                            $rs = $sentencia_ejec->execute();
                            $contenido_ejec = $sentencia_ejec->fetchAll(PDO::FETCH_ASSOC);

                            if(sizeof($contenido_ejec) == 0){
                                $stock = 0;
                            }else{
                                foreach ($contenido_ejec as $row){
                                    $stock = $row[$existe];
                                    $desc[$j] = $stock - $canti[$j];
                                    if(floatval($desc[$j]) < 0){
                                        if(strlen($avisos) == 0){
                                            $avisos .= "Productos con cantidad insuficiente: ";
                                        }
                                        $avisos .= $nombr[$j].", ";
                                    }
                                }
                            } 

                        }

                        $resultado = array_unique($tiendaventa);
                        $contador = 0;
                        $update = "";
                        foreach ($resultado as $idTienda) {
                            $upda = "UPDATE tblProductos SET existenciaT".$idTienda." = CASE idProducto ";
                            $sele = "";
                            $id = "";
                            $contadores = array_count_values($tiendaventa);
                            $num = $contadores[$idTienda];
                            $contador = 1;
                            for ($i = 0; $i < sizeof($tiendaventa); $i++) {
                                if ($idTienda == $tiendaventa[$i]) {
                                    $sele .= " WHEN ".$indic[$i]." THEN ".$desc[$i];
                                    if ($contador == $num) {
                                        $id = $id.$indic[$i];
                                    } else {
                                        $id = $id.$indic[$i].",";
                                        $contador += 1;
                                    }
                                }
                            }
                            $upda .= $sele." END WHERE idProducto IN (".$id.");";
                            $update = $update.$upda;
                        }
                            // echo $update;
                            // die;
                            $sentencia = $base_de_datos->prepare($update);
                            $resultado = $sentencia->execute(); # Pasar en el mismo orden de los ?
                            if($resultado === true){
                                $verificacion[] = true;
                            }else{
                                $avisos .= 'Falla al guardar actualizacion de productos.';
                                $verificacion[] = false;
                            }	

                        $estado = 'PAGADO';
                        $observ = 'ENTREGADO';

                        $sentencia = $base_de_datos->prepare("UPDATE tblVentasMaestro SET observaciones = '$observ', estado = ? WHERE idVenta = ?;");
                        $resultado = $sentencia->execute([$estado, $id_venta]); # Pasar en el mismo orden de los ?
                        if ($resultado === true && $estado == 'PAGADO') {
                            $verificacion[] = true;
                        } else {
                            $avisos .= 'Falla al guardar actualizacion de productos.'.$dat;
                            $verificacion[] = false;
                        }

                        $control = true;

                        foreach ($verificacion as $key) {
                            if($key!=true){
                                $control = false; 
                            }
                        }

                        if ($control && strlen($avisos) == 0) {
                            $base_de_datos->commit();

                            $response["status"] = 1;
                            $response["nro_operacion"] = $nro_operacion;
                            $response["msg"] = "Venta Exitosa";

                        } else {
                            $base_de_datos->rollback();

                            $response["status"] = 0;
                            $response["nro_operacion"] = $nro_operacion;
                            $response["msg"] = $avisos;
                        }

                    } else {
                        if ($estado === 'PENDIENTE') {
                            $mensaje_aviso = 'La venta esta pendiente aun';
                        } else {
                            $mensaje_aviso = 'La venta fue realizada con exito';
                        }

                            $response["status"] = 1;
                            $response["nro_operacion"] = $nro_operacion;
                            $response["msg"] = $mensaje_aviso;

                    }

                } else {
                    throw new Exception("El número de operación no se encontró");
                }
                
            }
    } catch (Exception $e) {

        $response["status"] = 0;
        $response["nro_operacion"] = "";
        $response["msg"] = $e->getMessage();

    }

} else {

    $response["status"] = -1;
    $response["nro_operacion"] = 0;
    $response["msg"] = "Llave no autorizada";
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);