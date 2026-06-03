<?php

function guidv4(){
  if (function_exists('com_create_guid') === true)
      return trim(com_create_guid(), '{}');

  $data = openssl_random_pseudo_bytes(16);
  $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
  $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
  return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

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
  $informacionChekout = $_POST["informacionChekout"];
  // $voucherChekout = $_FILES["voucherChekout"];
  $mi_radio = $_POST['mi_radio'];
  $id_usuario = $_POST['idusuario'];
  $total = floatval($_POST['totalcompra']);
  $numero_productos = intval($_POST['numproductos']);
  $idtiem = 1;
  $nrooperacion = '';
  if($mi_radio == 'pago'){
    $miradio = 'QR';
  }else if($mi_radio == 'tranferencia'){
    $miradio = 'TB';
  }else{
    $miradio = 'CE';
    $nrooperacion = 'PAGARA_CE';
  }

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
  $uuid = guidv4();
  $consulta = "INSERT INTO tblVentasMaestro (fecha, estado, observaciones, hora, cliente, NIT, codigoControl, NoFactura, NoAutorizacion, fechaLimiteEmision, NITPropio, cantidadEnLetras, idCliente, billete, idTienda, numeroTransferencia, montoTotal, maquina, contabilizado,cantidadProductos,lugarEntrega,idVariableDetalle,ordenSalida,noComprobante,fechaFacturacion,montoTotalFactura,cantidadEnLetrasFactura,notaEntrega,facturaAsociada,swFacAso,noOrdenCompra,fechaOriginal,idRedundante,consolidado,horaFacturacion,numGeneracionPdf,latitudVenta,longitudVenta,verificarVaucher,nroOperacion,apellidoPaterno,apellidoMaterno,nombres,direccionEnvio,referenciaOrden,fechaComprobante, idVentaUnica) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);";

  $sentencia = $base_de_datos->prepare($consulta);
  $resultado = $sentencia->execute([$fecha, 'EN PROCESO','NADA',$hora,$razonChekout,$nitciChekout,'',0,$numatorizacion,$fechaemision,$nitpropio,'(EL MONTO EN LITERAL)',$id_usuario,$total,$idtiem,0,$total,$name,0,$numero_productos,$direccionChekout,$idvariabledetalle,'',0,$fecha,$total,'(EL MONTO EN LITERAL DOS)','','','NO','0',$fecha,$idre,$consolidado,$hora,0,$latitud,$longitud,'NO',$nrooperacion,$apellidosPaternoChekout,$apellidosMaternoChekout,$nombreChekout,$direccionChekout,$informacionChekout,$fecha,$uuid]); # Pasar en el mismo orden de los ?
  $sql_select = "SELECT idVenta FROM tblVentasMaestro WHERE fecha = '$fecha' AND hora = '$hora' AND idCliente = $id_usuario AND billete = $total AND cantidadProductos = $numero_productos;";
  // echo $sql_select;
  $sentencia_venta = $base_de_datos->query($sql_select);
  $contenido_venta = $sentencia_venta->fetchAll(PDO::FETCH_OBJ);
  if(sizeof($contenido_venta) == 0){
    $idventa = 0;
  }else{
    foreach ($contenido_venta as $row){
      $idventa = $row->idVenta;
    }
  }

  if (!$resultado || intval($idventa) == 0) {
    echo json_encode(array('success' => 0,'idventa' => $idventa,'tipo'=>$miradio, 'uuid'=>$uuid));
  }else{
    echo json_encode(array('success' => 1,'idventa' => $idventa,'tipo'=>$miradio, 'uuid'=>$uuid));
  }
}
else{
  echo json_encode(array('success' => 0,'idventa' => 0,'tipo'=>'', 'uuid'=>''));
}


?>
