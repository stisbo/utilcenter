<?php
include "BCPService.php";

$qr = null;
if (isset($_POST['monto']) && isset($_POST['uuid'])) {
  $monto = $_POST['monto'];
  $uuid = $_POST['uuid'];
  $collector = array( //En este campo se envia datos a guardar en un array
    array(
      "Name" => "guId",
      "Paremeter" =>  "int",
      "Value" => $uuid
    ),
    array(
      "Name" => "Nombre",
      "Paremeter" =>  "string",
      "Value" => "Prueba"
    ),
    array(
      "Name" => "Livees",
      "Paremeter" =>  "ClasePrueba",
      "Value" => array(
        "Key" => "Value"
      )
    )
  );
  $bcp = new BCPServices();

  $qr = $bcp->GeneratedQr($monto, "BOB", "TRANSACCION SIMPLE", $collector, "0/00:00", $uuid);

  
  if(isset($qr->data->qrImage)){
    // echo '<br>';
    // echo '<img src="data:image/png;base64,'.$qr->data->qrImage.'"/>';
    // echo '<br>';
    echo json_encode($qr,true);
  }else{
    var_dump($qr);
    echo '<h3 align="center">Error al generar el QR</h3>';
  }
  // var_dump($qr);
} else {
  echo 'Parametros faltantes';
}