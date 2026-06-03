<?php
    include_once "../../conexion2.php";
    $pagLink = ''; $contenido = null;
    if(isset($_POST['uuid'])){
        $uuid = trim($_POST['uuid']);

        $sql = "SELECT nroOperacion, estado FROM tblVentasMaestro WHERE idVentaUnica = :uuid";

        $stmt = $base_de_datos->prepare($sql);
        $stmt->execute([':uuid' => $uuid]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila) {
                $nroOperacion = (int) $fila['nroOperacion'];
                $estado = $fila['estado'];

                if ($nroOperacion > 0) {
                        $statu = 1;
                        $mensaje = 'Nro de operación: ' . $nroOperacion . ' encontrado, Estado: ' . $estado;
                } else {
                        $statu = 0;
                        $mensaje = 'No se encontró un número de operación válido para el UUID proporcionado.';
                }
                
        } else {
                $nroOperacion = '';
                $estado = '';
                $statu = 0;
                $mensaje = 'No se encontró ninguna venta para el UUID proporcionado.';
        }


    }else{
        $mensaje = 'No se envio el uuid';
        $statu = 0;
    }
    echo json_encode(array('status'=>$statu,'mensaje'=>$mensaje),true);
?>