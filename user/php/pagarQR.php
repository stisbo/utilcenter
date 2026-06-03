<?php
include_once "../../conexion2.php";
date_default_timezone_set('America/La_Paz');
$hora = date("H:i:s", time());
$fecha = date("Y-m-d", time());
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
  $nombreChekout = $_POST["nombreChekout"];
  $apellidosPaternoChekout = $_POST["apellidosPaternoChekout"];
  $apellidosMaternoChekout = $_POST["apellidosMaternoChekout"];
  $direccionChekout = $_POST["direccionChekout"];
  $razonChekout = $_POST["razonChekout"];
  $nitciChekout = $_POST["nitciChekout"];
  $longitud = $_POST["longitud"];
  $latitud = $_POST["latitud"];
  $celularChekout = $_POST["celularChekout"];
  $emailChekout = $_POST["emailChekout"];
  // $voucherChekout = $_FILES["voucherChekout"];
  
  $id_usuario = $_POST['idusuario'];
  $total = $_POST['totalcompra'];
  $numero_productos = $_POST['numproductos'];
  $idtiem = 1;

  $variables = "SELECT TOP 1 * FROM tblVariablesDetalle WHERE ('$fecha' BETWEEN fechaInicial AND fechalimiteEmision) AND idTienda = $idtiem ORDER BY idVariableDetalle DESC;";
  $sentencia_var = $base_de_datos->query($variables);
  $contenido_var = $sentencia_var->fetchAll(PDO::FETCH_OBJ);
  if(sizeof($contenido_var) == 0){
    $idvariabledetalle = 0;
    $fechaemision = $fecha;
    $nitpropio = 0;
    $numatorizacion = 0;
  }else{
    foreach ($contenido_var as $var){
      $idvariabledetalle = $var->idVariableDetalle;
      $fechaem = date("Y-m-d", strtotime($var->fechalimiteEmision));
      // echo $fechaem;
      $fechaemision = $fechaem;
      $nitpropio = $var->NIT;
      $numatorizacion = $var->NoAutorizacion;
    }
  }

  $sentencia = $base_de_datos->query("SELECT MAX(idRedundante) as maximo FROM tblVentasMaestro;");
  $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
  if(sizeof($contenido) == 0){
    $idre = 1;
  }else{
    foreach ($contenido as $row){
      $idre = $row->maximo;
    }
    $idre += 1;
  }
  
  $name = gethostbyaddr($_SERVER['REMOTE_ADDR']);
  $consolidado= 'NO';

  $consulta = "INSERT INTO tblVentasMaestro (fecha, estado, observaciones, hora, cliente, NIT, codigoControl, NoFactura, NoAutorizacion, fechaLimiteEmision, NITPropio, cantidadEnLetras, idCliente, billete, idTienda, numeroTransferencia, montoTotal, maquina, contabilizado,cantidadProductos,tipocambio,lugarEntrega,idVariableDetalle,ordenSalida,noComprobante,fechaFacturacion,montoTotalFactura,cantidadEnLetrasFactura,notaEntrega,facturaAsociada,swFacAso,noOrdenCompra,fechaOriginal,idRedundante,consolidado,horaFacturacion,numGeneracionPdf,latitudVenta,longitudVenta,verificarVaucher,nroOperacion,apellidoPaterno,apellidoMaterno,nombres,direccionEnvio) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);";

  $sentencia = $base_de_datos->prepare($consulta);
  $resultado = $sentencia->execute([$fecha, 'EN PROCESO','NADA',$hora,$razonChekout,$nitciChekout,'',0,$numatorizacion,$fechaemision,$nitpropio,'(EL MONTO EN LITERAL)',$id_usuario,$total,$idtiem,0,$total,$name,0,$numero_productos,'PAGO QR',$direccionChekout,$idvariabledetalle,'',0,$fecha,$total,'(EL MONTO EN LITERAL DOS)','','','NO','0',$fecha,$idre,$consolidado,$hora,0,$latitud,$longitud,'NO','',$apellidosPaternoChekout,$apellidosMaternoChekout,$nombreChekout,$direccionChekout]); # Pasar en el mismo orden de los ?

  $sentencia_venta = $base_de_datos->query("SELECT idVenta FROM tblVentasMaestro WHERE fecha = '$fecha' AND hora = '$hora' AND idCliente = $id_usuario AND billete = $total AND cantidadProductos = $numero_productos;");
  $contenido_venta = $sentencia_venta->fetchAll(PDO::FETCH_OBJ);
  if(sizeof($contenido_venta) == 0){
    $idventa = 0;
  }else{
    foreach ($contenido_venta as $row){
      $idventa = $row->idVenta;
    }
  }

  if (!$resultado || intval($idventa) == 0) {
    echo json_encode(array('success' => 0,'idventa' => $idventa));
  }else{
    echo json_encode(array('success' => 1,'idventa' => $idventa));
  }
}
else{

  echo json_encode(array('success' => 0,'idventa' => 0));
}


?>
