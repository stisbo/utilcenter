<?php
$latitud = '-16.495600';
$longitud = '-68.133563';
if(isset($_POST)){
    include("validar.php");
        if(isset($_POST["latitud"]) && strlen($_POST["latitud"])>0){
            $latitud = substr(ms_escape_string(strip_tags($_POST["latitud"],ENT_QUOTES)), 0, 13);//Escanpando caracteres
        }else{
            $latitud = '-16.495600';
        }
        if(isset($_POST["longitud"]) && strlen($_POST["longitud"])>0){
            $longitud = substr(ms_escape_string(strip_tags($_POST["longitud"],ENT_QUOTES)), 0, 13);//Escanpando caracteres
        }else{
            $longitud = '-68.133563';
        }
        $html = '<div class="col-sm-12">
                    <div class="row">
                        <output class="titulo-output"> MAPA</output>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div id="map"></div>
                        </div>
                    </div>
                </div>';
}else{
    $html = '<h3>COORDENADAS NO ENCONTRANDAS</h3>';
}

    $array_venta_datos = array('status' => 1,'html' => $html,'latitud' => $latitud,'longitud'=> $longitud);

	$obj = json_encode($array_venta_datos, true);

    echo $obj;

?>