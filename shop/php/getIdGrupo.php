<?php
include_once "../../conexion2.php";
if(isset($_POST['idLinea'])){
  $idLinea = $_POST['idLinea'];
  $resultado = $base_de_datos->query("select DISTINCT(grupo) from tblProductos where idLinea = $idLinea;");
  $registro = $resultado->fetch(PDO::FETCH_ASSOC);
  if ($registro) {
    // Acceder a los valores del primer registro
    $grupo = $registro['grupo'];
    echo $grupo;
  }else{
    echo 0;
  }
}else{
  echo -1;
}

?>