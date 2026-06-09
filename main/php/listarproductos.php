<?php
session_start();
include_once "../../conexion2.php";
$contehtml = '';
$contenido = '';
$statu = 0;
$precio_id = $_SESSION['idPrecio'] ?? 1;
$categoria = strtolower($_SESSION['clasificacionCliente'] ?? '');
// $precio_id = $categoria == "mayorista" ? $precio_id : '1';
$precio_id = 1;
if (isset($_POST['num'])) {
    $pagina = intval($_POST['pag']);
    $limit = intval($_POST['num']);
    $start = ($pagina - 1) * $limit;
    $ramdomm = "";
    $order_add = "";
    if (isset($_POST['ord']) && intval($_POST['ord']) > 0) {
        $ramdomm = ", RAND(CHECKSUM(NEWID())) AS RandomNum";
        $order_add = "RandomNum,";
    }

    $sqlT = $base_de_datos->prepare("SELECT * FROM tblVariablesMaestro;");
	$sqlT->execute();
	$rowT = $sqlT->fetchAll(PDO::FETCH_OBJ);
	$tieT = $rowT[0]->{'idTiendaEcommerce'};

    if ($pagina == 0) {
        $consulta = "SELECT TOP $limit *, datediff(day, '1899-12-30T00:00:00', fechaCreacion)+tbp.idProducto as fechaHoraCreacion $ramdomm FROM tblProductos tbp WHERE tbp.visibleEnCatalogo = 'SI' AND tbp.existenciaT$tieT > 0 AND tbp.conFoto = 'SI' AND tbp.precioU$precio_id > 0 ORDER BY $order_add fechaHoraCreacion DESC;";
    } else {
        $consulta = "SELECT * FROM tblProductos tbp WHERE tbp.visibleEnCatalogo = 'SI' AND tbp.conFoto = 'SI' AND tbp.existenciaT$tieT > 0 AND tbp.precioU$precio_id > 0 ORDER BY tbp.nombreComercial ASC offset $start ROWS FETCH NEXT $limit ROWS ONLY;";
    }
    $sentencia = $base_de_datos->query($consulta);
    $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
    $no = 0;
    foreach ($contenido as $row) {
        $idProducto = $row->idProducto;
        $nombre     = $row->nombreComercial;
        $precio     = $row->{"precioU{$precio_id}"};
        $idLinea    = $row->idLinea;
        $time       = time();
        $imagenpro  = "https://webinventario.com/producto/base_imagen/utilcenter/normal/1_{$idProducto}.jpg?t={$time}";
        $imgfallback = "https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg";
        $precioFmt  = number_format(floatval($precio), 2, '.', '');

        $contehtml .= <<<HTML
<div class="oferta-item" onclick="ver_detalle({$idProducto}, {$idLinea})" style="cursor:pointer;">
    <div class="oferta-item__img">
        <img src="{$imagenpro}"
             onerror="this.src='{$imgfallback}'"
             alt="{$nombre}"
             title="{$nombre}">
    </div>
    <div class="oferta-item__info">
        <p class="oferta-item__nombre">{$nombre}</p>
        <p class="oferta-item__precio">Bs. {$precioFmt}</p>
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
echo json_encode(array('status' => $statu, 'contehtml' => $contehtml, 'data' => $contenido, 'sql' => $consulta, 'precio_id' => $precio_id, "Precio" => $precio), true);
