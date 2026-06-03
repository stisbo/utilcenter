<?php
    include_once "../../conexion2.php";
    $contehtml = ''; $contenido = null;
    if(isset($_POST['id']) && intval($_POST['id'])>0){
        $id = intval($_POST['id']);
        $sentencia = $base_de_datos->prepare("UPDATE tblVentasMaestro SET  observaciones = 'ANULADO', estado = 'ANULADO' WHERE idVenta = $id;");
		$contenido = $sentencia->execute();
        $statu = 1;
        $contehtml = '';
    }else{
        $contehtml = '';
        $statu = 0;
    }
    echo json_encode(array('status'=>$statu,'contehtml'=>$contehtml),true);
?>

                    