<?php
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $buscador = $_POST["buscador"];
  $pag = $_POST["pag"];
  $pag = ($pag-1) * 12;
  // $pag = 0;
  $params = array();
  // echo $pag;
  // SELECT *,(SELECT COUNT(*) FROM tblProductos WHERE grupo=2) as total FROM tblProductos WHERE grupo=2 ORDER BY nombreComercial offset 0 ROWS FETCH NEXT 10 ROWS ONLY;


  $sentencia = $base_de_datos->query("SELECT * FROM tblProductos WHERE nombreComercial COLLATE Latin1_General_CI_AI LIKE '%".$buscador."%' OR palabrasClaves COLLATE Latin1_General_CI_AI LIKE '%".$buscador."%' ORDER BY nombreComercial offset $pag ROWS FETCH NEXT 12 ROWS ONLY");
  // $sentencia->execute([$buscador]);
 
  $productos = $sentencia->fetchAll(PDO::FETCH_OBJ);
  // print_r($productos);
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
