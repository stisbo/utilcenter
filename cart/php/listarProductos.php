<?php
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $categoria = $_GET["categoria"];
  $pag = $_GET["pag"];
  // echo "echooo ".$pag;
  // $pag = var_dump($pag);
  // echo "echooo ".$pag;
  $pag = ($pag-1) * 12;
  $params = array();
  // SELECT *,(SELECT COUNT(*) FROM tblProductos WHERE grupo=2) as total FROM tblProductos WHERE grupo=2 ORDER BY nombreComercial offset 0 ROWS FETCH NEXT 10 ROWS ONLY;


  $sentencia = $base_de_datos->prepare("SELECT * FROM tblProductos WHERE grupo=? ORDER BY nombreComercial offset $pag ROWS FETCH NEXT 12 ROWS ONLY");
  $sentencia->execute([$categoria]);
  // $sentencia = $base_de_datos->query("SELECT * FROM tblProductos WHERE grupo=2");
  // $sentencia->execute();
  // $productos = $resultado->fetchAll(PDO::FETCH_OBJ);
  $productos = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$productos) {
    echo json_encode(array('success' => 0,'data' => $productos));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $productos));
  }
}
else{

  echo json_encode(array('success' => 0));
}


?>
