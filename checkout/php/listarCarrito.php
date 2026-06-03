<?php
include_once "../../conexion2.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {

  // $carrito = $_GET["carrito"];
  $carrito = json_decode($_GET["carrito"]);
  // $sentencia = $base_de_datos->prepare("SELECT * FROM tblProductos WHERE grupo=? ORDER BY nombreComercial offset $pag ROWS FETCH NEXT 12 ROWS ONLY");
  // $sentencia->execute([$categoria]);
  $sql = "SELECT *,existenciaT1+existenciaT2+existenciaT3+existenciaT4+existenciaT5+existenciaT6+existenciaT7+existenciaT8+existenciaT9+existenciaT10+existenciaT11+existenciaT12+existenciaT13+existenciaT14+existenciaT15+existenciaT16+existenciaT17+existenciaT18+existenciaT19+existenciaT20+existenciaT21+existenciaT22+existenciaT23+existenciaT24+existenciaT25+existenciaT26+existenciaT27+existenciaT28+existenciaT29+existenciaT30 as totales FROM tblProductos WHERE idProducto IN (".$carrito[0];
  
  for($i = 1; $i < count($carrito); ++$i) {
    $sql.= ",".$carrito[$i];
  }
  $sql.= ")";
  
  $sentencia = $base_de_datos->query($sql);
  $res = $sentencia->fetchAll(PDO::FETCH_OBJ);

    if (!$res) {
      echo json_encode(array('success' => 0,'data' => $res));
    }
    else{
      echo json_encode(array('success' => 1,'data' => $res,'carrito' => $carrito,'size' => count($carrito)));
    }

}
else{

  echo json_encode(array('success' => 0));
}

?>
