<?php
$location = "../Producto/base_imagen/utilcenter/normal/1_616.jpg";
if (file_exists($location)) {
    echo 'OK, existe';
}else{
    echo 'NOT OK, no existe';
}

$location = "https://webinventario.com/Producto/base_imagen/utilcenter/normal/1_616.jpg";
if (file_exists($location)) {
    echo 'OK, existe en server';
}else{
    echo 'NOT OK, no existe en server';
}

$location = "https://webinventario.com\\127.0.0.1/base_imagen/utilcenter/normal/1_616.jpg";
if (file_exists($location)) {
    echo 'OK, existe en server';
}else{
    echo 'NOT OK, no existe en server';
}

?>