<?php
/*
Obtener los grupos de las siguientes lineas
[papeleria, utiles, arte-diseno, bazar, manualidades, tecnologia]
*/
$ids_Linea = [3=>"papeleria", 9=>"utiles", 2=>"arte", 11=>"bazar", 15=>"manualidades", 13=>"tecnologia"];
include("../conexion2.php");

$lineas = array();
foreach ($ids_Linea as $key => $value) { 
  $sentencia = $base_de_datos->query("SELECT idGrupo, grupo FROM tblGrupo 
  WHERE idGrupo IN (SELECT DISTINCT tbp.grupo
  FROM tblProductos tbp
  WHERE tbp.idLinea = $key)");

  $grupos = $sentencia->fetchAll(PDO::FETCH_OBJ);
  $lineas[$value]=$grupos;
}
?>