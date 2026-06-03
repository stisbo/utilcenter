<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// superaswandonruben => 6b66898659d90a298b920f9ef98a49ca153735b40b1ade2a14069d24ec7581f0
$time = time();
$response["status"] = 0;
$response["imgs"] = "";
$response["msg"] = "";

if (isset($_POST['llave']) && trim($_POST['llave']) === '6b66898659d90a298b920f9ef98a49ca153735b40b1ade2a14069d24ec7581f0') {
    try {

        // 1. Validar parámetro
        if (!isset($_POST['idVenta']) || empty($_POST['idVenta'])) {
            throw new Exception("Parámetro idVenta no recibido");
        }

        $numero_venta = intval($_POST['idVenta']);

        if ($numero_venta <= 0) {
            throw new Exception("idVenta inválido");
        }

        // 2. Construir ruta
        $direccion = "user/php/recibo/$numero_venta/";

        // 3. Verificar existencia de carpeta
        if (!is_dir('../'.$direccion)) {
            // throw new Exception("La carpeta no existe: " . $direccion);
            throw new Exception("El voucher no fue encontrado");
        }

        // 4. Verificar permisos
        if (!is_readable('../'.$direccion)) {
            throw new Exception("No hay permisos de lectura del voucher");
        }

        // 5. Abrir directorio
        $archivos = scandir('../'.$direccion);

        if (!$archivos) {
            throw new Exception("No se pudo leer el directorio");
        }

        // 6. Filtrar solo imágenes
        $imagenes_validas = '';

        foreach ($archivos as $archivo) {
            if ($archivo == "." || $archivo == "..") continue;

            $ruta_completa = $direccion . $archivo;

            if (is_file('../'.$ruta_completa)) {
                $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                if (in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {
                    $imagenes_validas = $ruta_completa . "?r=" . $time;
                }
            }
        }

        // 7. Validar si hay imágenes
        if (trim($imagenes_validas) == '') {
            throw new Exception("No se encontraron imágenes");
        }

        // 8. OK
        $response["status"] = 1;
        $response["imgs"] = $imagenes_validas;
        $response["msg"] = "OK";

    } catch (Exception $e) {

        $response["status"] = 0;
        $response["imgs"] = "";
        $response["msg"] = $e->getMessage();

    }

} else {
    $response["status"] = 0;
    $response["imgs"] = "";
    $response["msg"] = "Llave no autorizada";
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
