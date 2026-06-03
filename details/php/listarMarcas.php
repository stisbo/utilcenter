<?php
include_once "../../conexion2.php";
$sentencia = $base_de_datos->query("SELECT DISTINCT Top 10 * FROM tblMarca WHERE marca!='' ORDER BY marca ASC;");
// $sentencia->execute();
$res = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$res) {
    echo json_encode(array('success' => 0,'data' => $res));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $res));
  }

?>
