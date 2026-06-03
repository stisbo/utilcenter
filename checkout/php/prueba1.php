<?php

include_once "../../conexion2.php";
$existe = 'existenciaT4';
$idproducto = 51;
$cantidad = 10;
    $excu = "EXEC ver_stock @tienda = '$existe', @producto = $idproducto;";
    $sentencia_ejec = $base_de_datos->prepare($excu);
    // $sentencia_ejec->bindParam(s, $existe, $idproducto,PDO::PARAM_STR);
    $rs = $sentencia_ejec->execute();
    $contenido_ejec = $sentencia_ejec->fetchAll(PDO::FETCH_ASSOC);

    if(sizeof($contenido_ejec) == 0){
        $stock = 0;
    }else{
        foreach ($contenido_ejec as $row){
            print_r($row);
            $stock = $row[$existe];
            $desc = $stock - $cantidad;
            if(floatval($desc) < 0){
                if(strlen($avisos) == 0){
                    $avisos .= "Productos con cantidad insuficiente: ";
                }
                $avisos .= $nombr.", ";
            }
        }
    } 
    echo $stock;
    
    // $query="EXEC ver_stock @tienda = 'existenciaT1', @producto = 51;";
    // $result = $base_de_datos->query($query);
    // foreach ($result as $x)
    // {
    //     $res=$x[0];
    // }

    // echo $res;
?>