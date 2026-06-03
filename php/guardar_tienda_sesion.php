<?php
session_start();
include_once "../conexion.php"; // Assuming this is needed for consistency, though we just use session here.

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idTienda = isset($_POST['idTienda']) ? $_POST['idTienda'] : null;
    $tiendaNombre = isset($_POST['tiendaNombre']) ? $_POST['tiendaNombre'] : null;
    $direccion = isset($_POST['direccion']) ? $_POST['direccion'] : '';

    if ($idTienda && $tiendaNombre) {
        $_SESSION['tienda_seleccionada'] = [
            'id' => $idTienda,
            'nombre' => $tiendaNombre,
            'direccion' => $direccion
        ];
        echo json_encode(['status' => true, 'message' => 'Tienda guardada en sesión']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Datos incompletos']);
    }
} else {
    echo json_encode(['status' => false, 'message' => 'Método no permitido']);
}
?>
