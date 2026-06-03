<?php
// Devuelve una cantidad de productos aleatorios con un parametro
/*
parametros POST:
  @cantidad
  @parametro (nombre de una columna de la tabla)
  @valor (valor para cotejar la columna de la tabla)
  
  SELECT top @cantidad * FROM tblProductos 
  WHERE @parametro = @valor ORDER BY NEWID();
*/
session_start();

$categoria = strtolower($_SESSION['clasificacionCliente'] ?? '');
// $precio_id = $_SESSION['idPrecio'] ?? '1';
// $precio_id = $categoria == "mayorista" ? $precio_id : '1';
$precio_id = 1;
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
  include_once('../../conexion2.php');
  $cantidad = $_POST['cantidad'];
  $parametro = $_POST['parametro'];
  $valor = $_POST['valor'];
  $sql = "SELECT top $cantidad idProducto,idLinea,nombreComercial, precioU1, precioU$precio_id AS precio FROM tblProductos 
  WHERE $parametro = $valor AND conFoto = 'SI'AND precioU$precio_id > 0 ORDER BY NEWID();";
  // echo $sql;
  $sentencia = $base_de_datos->query($sql);

  $productos = $sentencia->fetchAll(PDO::FETCH_OBJ);
  // echo json_encode(array('success' => 1,'data' => $mascotas));
  echo json_encode(array('success' => 1,'data' => $productos, 'consulta' => $sql, 'precioId' => $precio_id));
}else{
  echo json_encode(array('success' => 0,'data' => ['error']));
}
?>