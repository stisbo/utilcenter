<?php
include_once "../../conexion2.php";

$idgrupo = $_GET['grupo'];
$sql = "SELECT count(*) FROM tblProductos where grupo = $idgrupo;";
$sentencia = $base_de_datos->prepare($sql);
$sentencia->execute();
$total = $sentencia->fetchAll(PDO::FETCH_OBJ);

if (!$total) {
  echo json_encode(array('success' => 0,'data' => $total,'sql'=>$sql));
}
else{
  echo json_encode(array('success' => 1,'data' => $total,'sql'=>$sql));
}
?>