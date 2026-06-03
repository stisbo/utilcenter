<?php
session_start();
$id_precio = $_SESSION['idPrecio'] ?? 1;
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $idProducto = $_GET["idProducto"];

 
  $params = array();
  // SELECT *,(SELECT COUNT(*) FROM tblProductos WHERE grupo=2) as total FROM tblProductos WHERE grupo=2 ORDER BY nombreComercial offset 0 ROWS FETCH NEXT 10 ROWS ONLY;

  $sentencia = $base_de_datos->prepare("SELECT * FROM tblProductos as tp INNER JOIN tblMarca as tm ON tp.marca = tm.idMarca WHERE tp.idProducto = (?)");
  $sentencia->execute([$idProducto]);
  // $sentencia = $base_de_datos->query("SELECT * FROM tblProductos WHERE grupo=2");
  // $sentencia->execute();
  // $productos = $resultado->fetchAll(PDO::FETCH_OBJ);
  $producto = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$producto) {
    echo json_encode(array('success' => 0,'data' => $producto));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $producto, 'precioId' => $id_precio));
  }
}
else{

  echo json_encode(array('success' => 0));
}


?>
