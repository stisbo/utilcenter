<?php
// DEPRECATED: no aplica porque se carga al inicio los precios correspondientes
session_start();
include_once('../../conexion.php');
$response = array();
$clasificacion = $_SESSION['clasificacionCliente'] ?? '';

if(isset($_POST['idProducto']) && isset($_POST['cantidad'])){
  $id = $_POST['idProducto'];
  $c = $_POST['cantidad'];
  if (strtolower($clasificacion) == 'mayorista') {
    $response['clasificacion'] = $clasificacion;
    $colPrecio = $_SESSION['idPrecio'] ?? 1;
    $response['colPrecio'] = $colPrecio;
    $sql = "SELECT precioU1, precioU$colPrecio as precio FROM tblProductos WHERE idProducto = ".$_POST['idProducto'];
  } else {
    // TODO: Configuracion de precio ecommerce
    $sql = "SELECT idProducto,
    precioU1 AS precio, precioU1
    FROM tblProductos
    WHERE idProducto = $id;";    
  }

  $result = sqlsrv_query($con, $sql);
  if($result){
    $row = sqlsrv_fetch_array($result);
    
    if(isset($row['precio']) && floatval($row['precio']) > 0){
      $response['precio'] = $row['precio'];
    }else{
      $response['precio'] = $row['precioU1'];
    }
    
    $response['success'] = 1;
  }else{
    $response['success'] = 0;
    $response['message'] = "Error consulta";
  }
}else{
  $response['success'] = 0;
  $response['message'] = "Error peticion";
}
echo json_encode($response);
?>