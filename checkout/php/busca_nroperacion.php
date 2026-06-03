<?php
    include_once "../../conexion2.php";
    $nroOperacion = '';
    if(isset($_POST['id'])){

        $id = intval($_POST['id']);

        $sentencia = $base_de_datos->query("SELECT * FROM tblVentasMaestro WHERE idVenta = $id;");
        $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
            if(sizeof($contenido) == 0){
                $nroOperacion = '';
            }else{
                foreach ($contenido as $row){
                    $nroOperacion = $row->nroOperacion;
                }
            } 
        $statu = 1;
    }else{
        $statu = 0;
    }
    echo json_encode(array('confirma'=>$statu,'nroperacion'=>$nroOperacion),true);
?>