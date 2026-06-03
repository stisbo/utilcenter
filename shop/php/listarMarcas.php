<?php
include_once "../../conexion2.php";
// $sentencia = $base_de_datos->query("SELECT DISTINCT Top 10 marca FROM tblProductos WHERE marca!='' ORDER BY marca");
$sql = "";

  $categoria = intval($_GET["categoria"]);
  $preciomin = $_GET["preciomin"];
  $preciomax = $_GET["preciomax"];
  $buscar = $_GET["buscar"];

$sql = "SELECT DISTINCT TOP 15 tbm.idMarca, tbm.marca FROM tblProductos tbp, tblMarca tbm WHERE tbp.marca = tbm.idMarca AND tbp.nombreComercial like '%$buscar%' AND tbm.marca!=''";

if($categoria > 0){
  $sql .= " AND grupo = ".$categoria."";
  }

if($preciomin != 0 || $preciomin != "" || $preciomax != 0 || $preciomax != ""){
    $sql .= " AND precioU1 BETWEEN $preciomin AND $preciomax";
  }

  $sql .= " ORDER BY marca ASC;";

$sentencia = $base_de_datos->query($sql);

$sentencia->execute();
$res = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$res) {
    echo json_encode(array('success' => 0,'data' => $res,'sql'=>$sql));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $res,'sql'=>$sql));
  }

?>
