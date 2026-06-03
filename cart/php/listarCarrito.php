<?php
session_start();
include_once "../../conexion2.php";
$clasificacion = strtolower($_SESSION['clasificacionCliente'] ?? '');
$estado = $_SESSION['estado'] ?? 'NO';
$colPrecio = $_SESSION['idPrecio'] ?? 1;
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  if (isset($_SESSION['clasificacionCliente']) && $estado == 'SI') {
    $precioSql = "CASE
      WHEN c.cantidad >= p.R1min AND c.cantidad <= p.R1max THEN p.precioU1
      WHEN c.cantidad >= p.R2min AND c.cantidad <= p.R2max THEN p.precioU2
      WHEN c.cantidad >= p.R3min AND c.cantidad <= p.R3max THEN p.precioU3
      WHEN c.cantidad >= p.R4min AND c.cantidad <= p.R4max THEN p.precioU4
      WHEN c.cantidad >= p.R5min AND c.cantidad <= p.R5max THEN p.precioU5
      ELSE p.precioU1 
    END AS precioFinal";
  } else {
    $precioSql = "p.precioU1 AS precioFinal";
  }
  $carrito = $_GET["carrito"];
  $carrito = json_decode($_GET["carrito"]);
  if ($carrito == null || $carrito == "") {
    echo json_encode(array('success' => 0));
    die();
  }
  $values = [];
  foreach ($carrito as $item) {
      $id = (int)$item[0];
      $cant = (int)$item[1];
      $values[] = "($id, $cant)";
  }
  $valuesSql = implode(",", $values);
  // echo $valuesSql;

  // Determine store ID
  if(isset($_SESSION['tienda_seleccionada'])){
      $idTienda = $_SESSION['tienda_seleccionada']['id'];
  } else {
      $sqlB = "SELECT * FROM tblVariablesMaestro;";
      $sentencia = $base_de_datos->query($sqlB);
      $res = $sentencia->fetchAll(PDO::FETCH_OBJ);
      if($res){
        $resVar = $res[0];
        $idTienda = $resVar->idTiendaEcommerce;
      } else {
        $idTienda = 1;
      }
  }

  // Ensure idTienda is safe to use in column name (though it comes from session/db, good practice)
  $idTienda = (int)$idTienda; 
  $columnaExistencia = "existenciaT" . $idTienda;

  // Consulta SQL con CTE
  $sql = "
  WITH cantidades(idProducto, cantidad) AS (
      SELECT v.idProducto, v.cantidad
      FROM (VALUES
          $valuesSql
      ) AS v(idProducto, cantidad)
  )
  SELECT 
      p.*,
      p.$columnaExistencia as existenciaTienda,
      c.cantidad as cantidadSolicitada,
    $precioSql
  FROM tblProductos p
  JOIN cantidades c ON c.idProducto = p.idProducto;
  ";

  // Ejecutar
  $sentencia = $base_de_datos->query($sql);
  $res = $sentencia->fetchAll(PDO::FETCH_OBJ);

  $productosValidos = [];
  $productosEliminados = false;
  $nuevoCarrito = [];

  if ($res) {
      foreach($res as $producto){
          if($producto->existenciaTienda >= $producto->cantidadSolicitada){
              $productosValidos[] = $producto;
              // Reconstruct cart item for consistency if needed, checking existing structure
          } else {
              $productosEliminados = true;
          }
      }
  }

  if (empty($productosValidos) && empty($res)) { // No results at all from DB
      echo json_encode([
          'success' => 0,
          'data' => []
      ]);
  } else {
      // If products were removed, we might want to return the 'cleaned' list
      // The frontend expects 'data' to be the list of product details
      echo json_encode([
          'success' => 1,
          'data' => $productosValidos,
          'tienda' => $idTienda,
          'carrito' => $carrito,
          'size' => count($productosValidos),
          'productosEliminados' => $productosEliminados
      ]);
  }
}
else{
  echo json_encode(array('success' => 0));
}

?>
