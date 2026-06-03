<?php
include_once "../../conexion2.php";
$sentencia = $base_de_datos->query("SELECT * FROM tblGrupo ORDER BY grupo ASC");
// $sentencia->execute();
$mascotas = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$mascotas) {
    echo json_encode(array('success' => 0,'data' => $mascotas));
  }
  else{
    $grupo_marca = array();
    foreach ($mascotas as $key) {
      $grupos = array();
      $grupos['idGrupo']=$key->idGrupo;
      $grupos['grupo']=$key->grupo;
      $idGrupo = $key->idGrupo;
      // echo $idGrupo.',';

      $sentencia = $base_de_datos->query("SELECT DISTINCT tbm.marca, tbm.idMarca FROM tblProductos tbp, tblMarca tbm WHERE tbp.grupo=$idGrupo AND tbp.marca=tbm.idMarca ORDER BY marca DESC");

      $marcas = $sentencia->fetchAll(PDO::FETCH_OBJ);
      $grupos['marca']=$marcas;
      $grupo_marca[]=$grupos;
    }
    // echo json_encode(array('success' => 1,'data' => $mascotas));
    echo json_encode(array('success' => 1,'data' => $grupo_marca));
  }

?>
