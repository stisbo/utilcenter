<?php
include_once "../../conexion2.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $categoria = intval($_GET["categoria"]);
  $pag = $_GET["pag"];
  $preciomin = $_GET["preciomin"];
  $preciomax = $_GET["preciomax"];
  
  $orden = $_GET["orden"];
  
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


 
  // echo "echooo ".$pag;
  // $pag = var_dump($pag);
  // echo "echooo ".$pag;
  $pag = ($pag-1) * 12;
  $params = array();
  $sqlB = "";
  $sql = "";
  
  $sqlB = "SELECT * FROM tblVariablesMaestro;";
  $sentenciaB = $base_de_datos->prepare($sqlB);
  $sentenciaB->execute();
  $idTienda = $sentenciaB->fetchAll(PDO::FETCH_OBJ);

  // print_r($idTienda);
  $id_tienda_venta = $idTienda[0]->idTiendaEcommerce ;

//   SELECT * FROM tblProductos 
// WHERE grupo=43 AND nombreComercial like '%%' AND precioU1 BETWEEN 1 AND 12 AND (marca = '' OR marca = 'achotex') 
// ORDER BY nombreComercial offset 0 ROWS FETCH NEXT 12 ROWS ONLY
$sql = "SELECT *, existenciaT$id_tienda_venta AS existencia FROM tblProductos WHERE visibleEnCatalogo = 'SI' AND existenciaT$id_tienda_venta > 0 $filtro_marca AND (nombreComercial COLLATE Latin1_General_CI_AI LIKE '%".$buscar."%' OR palabrasClaves COLLATE Latin1_General_CI_AI LIKE '%".$buscar."%')";

  if (isset($_GET["buscar"]) && trim($_GET["buscar"]) != '') {

  } else {

    if ($categoria > 0) {
      $sql .= " AND grupo = " . $categoria . "";
    }
    if ($preciomin != 0 || $preciomin != "" || $preciomax != 0 || $preciomax != "") {
      $sql .= " AND precioU1 BETWEEN $preciomin AND $preciomax";
    }

    $sql2 = "";
    $coma = "";
    if (sizeof($checkbox) > 0) {
      $sql2 .= " AND marca IN (";
      foreach ($checkbox as $check) {
        $sql2 .= $coma . $check;
        $coma = ',';
      }
      $sql2 .= ")";
    }
    $sql .= $sql2;
  }

if($orden != ""){
  if($orden == "Ascendente"){
    $sql .= " ORDER BY nombreComercial ASC";
  }
  if($orden == "Descendente"){
    $sql .= " ORDER BY nombreComercial DESC";
  }
  
  }else{
    $sql .= " ORDER BY nombreComercial";
  }
// print_r($sql);
$sql .= " offset $pag ROWS FETCH NEXT 12 ROWS ONLY";
  //SELECT * FROM tblProductos WHERE grupo=? ORDER BY nombreComercial offset $pag ROWS FETCH NEXT 12 ROWS ONLY
  // echo json_encode(array('success' => 1,'data' => $productos,'sql' => $sql,'checkbox' => count($checkbox)));
  $sentencia = $base_de_datos->prepare($sql);
  $sentencia->execute();
  // $sentencia = $base_de_datos->query("SELECT * FROM tblProductos WHERE grupo=2");
  // $sentencia->execute();
  // $productos = $resultado->fetchAll(PDO::FETCH_OBJ);
  $productos = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (!$productos) {
    echo json_encode(array('success' => 0,'data' => $productos,'sql' => $sql,'preciomin' => $preciomin,'tienda'=> $id_tienda_venta));
  }
  else{
    echo json_encode(array('success' => 1,'data' => $productos,'sql' => $sql,'preciomin' => $preciomin,'tienda'=> $id_tienda_venta));
  }
}
else{

  echo json_encode(array('success' => 0));
}


?>
