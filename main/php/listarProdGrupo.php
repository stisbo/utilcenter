<?php
include_once "../../conexion2.php";

$grupo = $_GET['grupo'];
$sentencia = $base_de_datos->query("SELECT * FROM tblProductos WHERE grupo = $grupo AND conFoto like '%SI%';");

$grupo = $sentencia->fetchAll(PDO::FETCH_OBJ);
// echo json_encode(array('success' => 1,'data' => $mascotas));
echo json_encode(array('success' => 1,'data' => $grupo));
?>