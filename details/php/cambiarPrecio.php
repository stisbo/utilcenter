<?php 
session_start();
include_once('../../conexion.php');
$id = $_POST['idProducto'];
$c = $_POST['cantidad'];
if (isset($id) && isset($c)) {
  $precioSql = "";
  if (isset($_SESSION['estado']) && $_SESSION['estado'] == 'SI') {
      $precioSql = "CASE
    WHEN $c >= R1min AND $c <= R1max THEN precioU1
    WHEN $c >= R2min AND $c <= R2max THEN precioU2
    WHEN $c >= R3min AND $c <= R3max THEN precioU3
    WHEN $c >= R4min AND $c <= R4max THEN precioU4
    WHEN $c >= R5min AND $c <= R5max THEN precioU5
    ELSE precioU1 
  END AS precio";
  } else {
    $precioSql = "precioU1 AS precio";
  }
  $sql = "SELECT idProducto,     
    $precioSql, precioU1
    FROM tblProductos WHERE idProducto = $id;";

  $result = sqlsrv_query($con, $sql);
  if($result) {
    $row = sqlsrv_fetch_array($result);
    
    if(isset($row['precio']) && floatval($row['precio']) > 0){
      $response['precio'] = $row['precio'];
    }else{
      $response['precio'] = $row['precioU1'];
    }
    
    $response['success'] = 1;
  }else {
    $response['success'] = 0;
    $response['message'] = "Error consulta";
  }
  echo json_encode($response);
} else {
  echo json_encode(array('success' => 0, 'message' => 'Parametros requeridos no enviados'));
}