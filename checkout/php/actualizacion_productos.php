<?php
include_once "../../conexion2.php";

$avisos = ""; 
$array_notas = array();
$array_tipo_tiendas = array();
date_default_timezone_set('America/La_Paz');
$fechadehoy = date("Y-m-d", time());
$hora = date("H:i", time());
if (isset($_POST)) {

	$base_de_datos->beginTransaction(); 

    $idventa = (int) $_POST['id'];

    // $sql = "SELECT *
    //         FROM tblVentasMaestro
    //         WHERE observaciones = 'ENTREGADO'
    //         AND estado = 'PAGADO'
    //         AND idVenta = :idVenta";

    // $stmt = $base_de_datos->prepare($sql);
    // $stmt->execute([':idVenta' => $idventa]);

    // $existe = $stmt->fetch(PDO::FETCH_ASSOC);
    // if ($existe) {
    //     $array_venta_datos = array('confirma' => 1,'result' => "Productos ya actualizados",'msm' => '');
	// 	$obj = json_encode($array_venta_datos, true);
	// }else{

		$aux_indic = array();
		$aux_store = array();
		$aux_canti = array();
		$aux_nombr = array();

		$n = 0;
		$sentencia_venta = $base_de_datos->query("SELECT tbd.idProducto,tbd.cantidad,tbd.idTienda,tbp.nombreComercial FROM tblVentasDetalle tbd, tblProductos tbp WHERE tbd.idProducto = tbp.idProducto AND tbd.idVenta = $idventa;");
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

			$sentencia = $base_de_datos->prepare($update);
			$resultado = $sentencia->execute(); # Pasar en el mismo orden de los ?
			if($resultado === true){
				$verificacion[] = true;
			}else{
				$avisos .= 'Falla al guardar actualizacion de productos.'.$dat;
				$verificacion[] = false;
			}		

		$control = true;

		// print_r($verificacion);

		foreach ($verificacion as $key) {
			if($key!=true){
				$control = false; 
			}
		}

		if ($control && strlen($avisos) == 0) {
			$base_de_datos->commit();
			$array_venta_datos = array('confirma' => 1,'result' => "Productos actualizados",'msm' => '');
			$obj = json_encode($array_venta_datos, true);
		} else {
			$base_de_datos->rollback();
			$array_fallas_ventas = array('confirma' => 0,'result' => "Problema, al actualizar el producto",'msm' => $avisos);
			$obj = json_encode($array_fallas_ventas, true);
		}
	// }

    set_time_limit(25);
    echo $obj;
}
