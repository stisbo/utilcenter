<?php
session_start();
include_once "../conexion2.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idProducto = isset($_POST['idProducto']) ? intval($_POST['idProducto']) : 0;
    $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;

    // Obtener ID de Tienda de la sesión
    $idTienda = 1; // Default
    if (isset($_SESSION['tienda_seleccionada']) && isset($_SESSION['tienda_seleccionada']['id'])) {
        $idTienda = intval($_SESSION['tienda_seleccionada']['id']);
    } else {
        // Fallback si no hay sesion, consultar variable maestro como en listarCarrito
        $sqlB = "SELECT * FROM tblVariablesMaestro;";
        $sentencia = $base_de_datos->query($sqlB);
        $res = $sentencia->fetchAll(PDO::FETCH_OBJ);
        if ($res) {
            $resVar = $res[0];
            $idTienda = isset($resVar->idTiendaEcommerce) ? intval($resVar->idTiendaEcommerce) : 1;
        }
    }

    $precioSql = "";
    if (isset($_SESSION['estado']) && $_SESSION['estado'] == 'SI') {
        $precioSql = "CASE
      WHEN $cantidad >= R1min AND $cantidad <= R1max THEN precioU1
      WHEN $cantidad >= R2min AND $cantidad <= R2max THEN precioU2
      WHEN $cantidad >= R3min AND $cantidad <= R3max THEN precioU3
      WHEN $cantidad >= R4min AND $cantidad <= R4max THEN precioU4
      WHEN $cantidad >= R5min AND $cantidad <= R5max THEN precioU5
      ELSE precioU1 
    END AS precio";
    } else {
        $precioSql = "precioU1 AS precio";
    }

    // Nombre de la columna de existencia
    $columnaExistencia = "existenciaT" . $idTienda;

    // Consultar stock del producto
    $sql = "SELECT $columnaExistencia as stock,   
     $precioSql FROM tblProductos WHERE idProducto = $idProducto";
    $sentencia = $base_de_datos->query($sql);
    $producto = $sentencia->fetch(PDO::FETCH_OBJ);

    if ($producto) {
        $stockActual = intval($producto->stock);
        
        if ($cantidad <= $stockActual) {
            echo json_encode([
                'success' => true,
                'valid' => true,
                'stock' => $stockActual,
                'precio' => $producto->precio,
                'msg' => 'Stock suficiente'
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'valid' => false,
                'max_stock' => $stockActual,
                'msg' => 'Stock insuficiente'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'msg' => 'Producto no encontrado'
        ]);
    }

} else {
    echo json_encode(['success' => false, 'msg' => 'Método no permitido']);
}
?>
