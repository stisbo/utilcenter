<?php
include_once "../../conexion2.php";
$contehtml = '';
$contenido = '';
$statu = 0;
$sql_sentencia = '';
if (isset($_POST['num'])) {
    $pagina = intval($_POST['pag']);
    $limit = intval($_POST['num']);
    $start = ($pagina - 1) * $limit;

    $caso = intval($_POST['caso']);
    if ($caso == 0) {
        $sql_sentencia = "SELECT TOP $limit *, RAND(CHECKSUM(NEWID())) AS RandomNum FROM tblMarca WHERE imagen LIKE 'SI%' ORDER BY RandomNum DESC;";
        $sentencia = $base_de_datos->query($sql_sentencia);
    } else {
        $sql_sentencia = "SELECT * FROM tblMarca WHERE imagen LIKE 'SI%' ORDER BY marca ASC offset $start ROWS FETCH NEXT $limit ROWS ONLY;";
        $sentencia = $base_de_datos->query($sql_sentencia);
    }
    $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
    $no = 0;
    foreach ($contenido as $row) {
        $idMarca    = $row->idMarca;
        $marca      = $row->marca;
        $imagen     = $row->imagen;
        $pic        = explode('-', $imagen);
        $imagen_pic = trim($pic[1]);
        $time       = time();
        $imagenmar  = "https://webinventario.com/marca/imgmarca/utilcenter/{$imagen_pic}?t={$time}";

        $contehtml .= <<<HTML
<div class="marca-item" onclick="ver_productos_marca({$idMarca})" style="cursor:pointer;">
    <div class="marca-item__img">
        <img src="{$imagenmar}"
             alt="{$marca}"
             title="{$marca}"
             onerror="this.onerror=null; this.src='https://webinventario.com/marca/imgmarca/sin.jpg'">
    </div>
    <div class="marca-item__info">
        <p class="marca-item__nombre">{$marca}</p>
    </div>
</div>
HTML;
        $no++;
    }
    $statu = 1;
} else {
    $contehtml = '';
    $statu = 0;
}
echo json_encode(array('status' => $statu, 'contehtml' => $contehtml, 'data' => $contenido, 'sql' => $sql_sentencia), true);
