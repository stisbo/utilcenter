<?php
include('../conexion.php');
$idUsuario = $_POST['idUsuario'];
$contrasena_actual = $_POST['contrasena_actual'];
$contrasena_nueva = $_POST['contrasena_nueva'];
$contrasena_confirmar = $_POST['contrasena_confirmar'];

$sql = "SELECT COUNT(*) as resultado FROM tblClientes WHERE idCliente = '$idUsuario' AND password = '$contrasena_actual';";
$query = sqlsrv_query($con, $sql);
$row = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC);
if ($row['resultado'] == 0) {
    $resultado = 0;
} else {
    $sql = "UPDATE tblClientes SET password = '$contrasena_nueva' WHERE idCliente = '$idUsuario';";
    $query = sqlsrv_query($con, $sql);
    if ($query) {
        $resultado = 1;
    } else {
        $resultado = 2;
    }
}
echo $resultado;
