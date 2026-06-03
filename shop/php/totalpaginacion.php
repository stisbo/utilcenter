<?php
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $categoria = intval($_GET["categoria"]);
  $preciomin = $_GET["preciomin"];
  $preciomax = $_GET["preciomax"];

  if($_GET["checkbox"] == "" || $_GET["checkbox"] == " "){
    $checkbox = array();
  }
  else{
    $checkbox = explode(",",$_GET["checkbox"]);
  }
 
  if (isset($_GET["buscar"]) && trim($_GET["buscar"]) != '') {
    $buscar = $_GET["buscar"];
    $filtro_marca = '';
  }else{
    $buscar = '';
    $idMarcaFiltro = 0;
    if(isset($_GET["idMarcaFiltro"]) && trim($_GET["idMarcaFiltro"]) != ''){
      $idMarcaFiltro = intval($_GET["idMarcaFiltro"]);
  
      if($idMarcaFiltro > 0){
        $filtro_marca = ' AND marca = '.$idMarcaFiltro;
      }else{
        $filtro_marca = '';
      }
  
    }else{
      $idMarca = intval($_GET["idMarca"]);
      if($idMarca > 0){
        $filtro_marca = ' AND familia = '.$idMarca;
      }else{
        $filtro_marca = '';
      }
    }
  }

  $sqlB = "SELECT * FROM tblVariablesMaestro;";
  $sentenciaB = $base_de_datos->prepare($sqlB);
  $sentenciaB->execute();
  $idTienda = $sentenciaB->fetchAll(PDO::FETCH_OBJ);

  // print_r($idTienda);
  $id_tienda_venta = $idTienda[0]->idTiendaEcommerce ;


  
$sql = "SELECT COUNT(*) total FROM tblProductos WHERE visibleEnCatalogo = 'SI' AND existenciaT$id_tienda_venta > 0 AND nombreComercial like '%".$buscar."%'".$filtro_marca;

if (isset($_GET["buscar"]) && trim($_GET["buscar"]) != '') {

  } else {
    if ($categoria > 0) {
      $sql .= " AND grupo = " . $categoria . "";
    }

    if ($preciomin != 0 || $preciomin != "" || $preciomax != 0 || $preciomax != "") {
      $sql .= " AND precioU1 BETWEEN $preciomin AND $preciomax";
    }

    $sql2 = "";

    $sql .= $sql2;
  }

  $sentencia = $base_de_datos->prepare($sql);
  $sentencia->execute();
  $total = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$total) {
    echo json_encode(array('success' => 0,'data' => $total,'sql'=>$sql));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $total,'sql'=>$sql));
  }
}
else{
  echo json_encode(array('success' => 0));
}


?>
