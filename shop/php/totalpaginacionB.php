<?php
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $buscador = $_GET["buscador"];
  // echo $categoria;
  $params = array();
  // SELECT *,(SELECT COUNT(*) FROM tblProductos WHERE grupo=2) as total FROM tblProductos WHERE grupo=2 ORDER BY nombreComercial offset 0 ROWS FETCH NEXT 10 ROWS ONLY;


  $sentencia = $base_de_datos->query("SELECT COUNT(*) total FROM tblProductos WHERE nombreComercial like '%".$buscador."%'");
  // $sentencia->execute([$categoria]);
  $total = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$total) {
    echo json_encode(array('success' => 0,'data' => $total));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $total));
  }
}
else{

  echo json_encode(array('success' => 0));
}


?>
