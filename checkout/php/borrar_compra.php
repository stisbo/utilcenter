<?php
    include_once "../../conexion2.php";
    $contehtml = ''; $contenido = null;
    if(isset($_POST['id'])){
        $base_de_datos->beginTransaction(); 

            $id = intval($_POST['id']);

            $sentencia = $base_de_datos->prepare("DELETE tblVentasMaestro WHERE idVenta = ?;");
            $resultado = $sentencia->execute([$id]); # Pasar en el mismo orden de los ?
            if ($resultado === true) {
                $statu_mae = 1;
            } else {
                $statu_mae = 0;
            }
            $sentencia_det = $base_de_datos->prepare("DELETE tblVentasDetalle WHERE idVenta = ?;");
            $resultado_det = $sentencia_det->execute([$id]); # Pasar en el mismo orden de los ?
            if ($resultado_det === true) {
                $statu_det = 1;
            } else {
                $statu_det = 0;
            }
            if ($statu_det == 1 && $statu_mae == 1) {
                $base_de_datos->commit();
                $array_venta_datos = array('confirma' => 1,'result' => "Listo, borrado realizada.");
                $obj = json_encode($array_venta_datos, true);
            } else {
                $base_de_datos->rollback();
                $array_fallas_ventas = array('confirma' => 0,'result' => "Problema, al realizada el borrado.");
                $obj = json_encode($array_fallas_ventas, true);
            }
    }else{
        $array_fallas_ventas = array('confirma' => 0,'result' => "Sin datos.");
        $obj = json_encode($array_fallas_ventas,true);
    }
    echo $obj;
?>