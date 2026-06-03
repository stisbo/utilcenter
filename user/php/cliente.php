<?php
include_once "../../conexion2.php";
$contehtml = '';
$contenido = null;
if (isset($_POST['idcliente']) && intval($_POST['idcliente']) > 0) {

    $idcliente = intval($_POST['idcliente']);

    $sentencia = $base_de_datos->query("SELECT * FROM tblClientes WHERE idCliente = $idcliente;");
    $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
    foreach ($contenido as $row) {
        $contenido = $row;
    }
    $statu = 1;

    $contehtml = '';
} else {
    $contehtml = '';
    $statu = 0;
}
echo json_encode(array('status' => $statu, 'contehtml' => $contehtml, 'data' => $contenido), true);
