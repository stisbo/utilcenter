<?php
include_once "../../conexion2.php";

$avisos = "";
$array_notas = array();
$array_tipo_tiendas = array();
date_default_timezone_set('America/La_Paz');
$fechadehoy = date("Y-m-d", time());
$hora = date("H:i", time());
if (isset($_POST) && isset($_POST['datos'])) {

	$base_de_datos->beginTransaction();
	$datos_ventas = $_POST['datos'];
	$cliente = trim($_POST['cliente']);
	// echo $datos_ventas;
	$productos = json_decode($_POST['datos']);
	// print_r($productos);
	$idventa = intval($_POST['id']);
	$idcliente = intval($_POST['idcliente']);
	$verificacion = array();
	$latitude = '-16.495883';
	$longitude = '-68.133459';
	set_time_limit(25);

	$array_tipo_tiendas[] = 'NORMAL';

	$name = gethostbyaddr($_SERVER['REMOTE_ADDR']);
	$accion = "Ventas de Producto, id: " . $idventa . ", Cliente: " . $cliente;
	$trigger = "INSERT INTO tblBitacora (fecha,hora,idUser,accion,ip,nombre) VALUES ('$fechadehoy','$hora',$idcliente,'$accion','0','$name');";
	$canti = array();
	$indic = array();
	$stock = array();
	$nombr = array();
	$tiendaventa = array();
	$i = 0;
	$insert2 = "INSERT INTO tblVentasDetalle(idVenta,idProducto,cantidad,precioVendido,piezasXCaja,idTienda,precioFacturado,tipoCliente,precioCosto,serie,textPresentacion,precioOriginalVenta,lotes,existenciaRestante,noEmpaque,editCampo) VALUES";
	$insert3 = "";
	$sw_coma = 0;
	$coma = "";
	$precio_total_venta = 0;

	$sqlT = $base_de_datos->prepare("SELECT * FROM tblVariablesMaestro;");
	$sqlT->execute();
	$rowT = $sqlT->fetchAll(PDO::FETCH_OBJ);
	$tieT = $rowT[0]->{'idTiendaEcommerce'};

	if (json_last_error() !== JSON_ERROR_NONE) {
		$control = false;
		$avisos .= 'Error JSON: ' . json_last_error_msg(); 
	} elseif (empty($productos)) {
		$control = false;
		$avisos .= 'No existen productos en la compra. Datos recibidos: ' . substr($_POST['datos'], 0, 10);
	} else {
		foreach ($productos as $producto) {
			set_time_limit(25);
			$ipr = $producto->idpro;
			$nom = $producto->nombr;
			$sto = 0;
			$prv = $producto->preci;
			$fac = $producto->preci;
			$bar = '';
			$pre = floatval($producto->preci);
			$can = floatval($producto->canti);
			$tip = 'NORMAL';
			$pes = '0';
			$prc = $producto->preci;
			$uni = $producto->canti;
			$cxc = '1|1';
			$pst = 'UNIDAD';
			$prf = $pre;
			$tie = $tieT;
			$pov = $producto->preci;
			$lot = 'SinLotes';
			$emp = '';
			$cantidad = $can;
			$canxcaj = explode("|", $cxc);
			$factor = 1;
			$can = $can * $factor;
			$canti[$i] = $can;
			$tiendaventa[$i] = $tie;
			$stock[$i] = $sto;
			$indic[$i] = $ipr;
			$nombr[$i] = $nom;
			$insert3 .= $coma . "($idventa,$ipr,$can,$pre,$factor,$tie,$fac,'$tip',$pre,'$bar','$pst',$pov,'$lot',$sto,'$emp','NO')";
			$precio_total_venta += $cantidad * $pre;
			if ($sw_coma == 0) {
				$coma = ",";
				$sw_coma = 1;
			}
			$i += 1;
		}
		$detalle = $insert2 . $insert3 . ";";
		$aux_indic = array();
		$aux_store = array();
		$aux_canti = array();
		$aux_nombr = array();
		$n = 0;
		for ($i = 0; $i < sizeof($indic); $i++) {
			if (in_array($indic[$i], $aux_indic)) {
				$clave = array_search($indic[$i], $aux_indic);
				if ($aux_store[$clave] == $tiendaventa[$i]) {
					$aux_canti[$clave] = $aux_canti[$clave] + $canti[$i];
				} else {
					$aux_indic[$n] = $indic[$i];
					$aux_store[$n] = $tiendaventa[$i];
					$aux_canti[$n] = $canti[$i];
					$aux_nombr[$n] = $nombr[$i];
					$n += 1;
				}
			} else {
				$aux_indic[$n] = $indic[$i];
				$aux_store[$n] = $tiendaventa[$i];
				$aux_canti[$n] = $canti[$i];
				$aux_nombr[$n] = $nombr[$i];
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
			$existe = "existenciaT" . $tiendaventa[$j];

			$excu = "EXEC ver_stock @tienda = '$existe', @producto = " . $indic[$j] . ";";
			$sentencia_ejec = $base_de_datos->prepare($excu);
			$rs = $sentencia_ejec->execute();
			$contenido_ejec = $sentencia_ejec->fetchAll(PDO::FETCH_ASSOC);

			if (sizeof($contenido_ejec) == 0) {
				$stock = 0;
			} else {
				foreach ($contenido_ejec as $row) {
					$stock = $row[$existe];
					$desc[$j] = $stock - $canti[$j];
					if (floatval($desc[$j]) < 0) {
						if (strlen($avisos) == 0) {
							$avisos .= "Productos con cantidad insuficiente: ";
						}
						$avisos .= $nombr[$j] . ", ";
					}
				}
			}
		}
		$cadena_detallada = str_replace("'", "", $insert3);

		$sentencia = $base_de_datos->prepare("INSERT INTO tblDatos (idVenta,dato) VALUES (?,?);");
		$resultado = $sentencia->execute([$idventa, $cadena_detallada]); # Pasar en el mismo orden de los ?
		if ($resultado === true) {
			$verificacion[] = true;
		} else {
			$avisos .= 'Falla al guardar resgistro de datos.' . $dat;
			$verificacion[] = false;
		}

		$sentencia_insert = $base_de_datos->prepare($detalle . $trigger);
		$resultado_insert = $sentencia_insert->execute();

		if ($resultado_insert === true) {
			$verificacion[] = true;
		} else {
			$verificacion[] = false;
			$avisos .= 'Falla al guardar el detalle de la venta.';
		}
		$control = true;

		// print_r($verificacion);

		foreach ($verificacion as $key) {
			if ($key != true) {
				$control = false;
			}
		}
	}



	if ($control && strlen($avisos) == 0) {
		$base_de_datos->commit();
		$array_venta_datos = array('confirma' => 1, 'result' => "Venta realizada.", 'message' => $idventa, 'nota' => 'Proforma', 'tipotienda' => 'NORMAL', 'avisos' => 'Sin observaciones');
		$obj = json_encode($array_venta_datos, true);
	} else {
		$base_de_datos->rollback();
		$array_fallas_ventas = array('confirma' => 0, 'result' => "Disculpe la molestia .", 'message' => $idventa, 'avisos' => $avisos, 'Producto'=> $productos);
		$obj = json_encode($array_fallas_ventas, true);
	}

	set_time_limit(25);
	echo $obj;
}
