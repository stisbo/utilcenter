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

      $sentencia = $base_de_datos->query("SELECT DISTINCT tbm.familia as marca, tbm.idFamilia as idMarca FROM tblProductos tbp, tblFamilia tbm WHERE tbp.grupo=$idGrupo AND tbp.familia=tbm.idFamilia ORDER BY tbm.familia DESC");

      $marcas = $sentencia->fetchAll(PDO::FETCH_OBJ);
      $grupos['marca']=$marcas;
      $grupo_marca[]=$grupos;
    }
    // echo json_encode(array('success' => 1,'data' => $mascotas));
    echo json_encode(array('success' => 1,'data' => $grupo_marca));
  }

?>
