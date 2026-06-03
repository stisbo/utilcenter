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
        $nombre = $row->nombreComercial;
        $pre_cajape01 = $row->pre_cajape01;
        $precioU1 = $row->precioU1;
        $precio = $row->{'precioU' . $precio_id};
        $idLinea = $row->idLinea;
        $tipoVenta = $row->tipoVenta;
        if ($no == 0 || $no % 4 == 0) {
            if ($contehtml == '') {
                $contehtml .= '<div class="row"><div class="col-sm-6 form-inline">';
            } else {
                $contehtml .= '</div></div><div class="row"><div class="col-sm-6 form-inline">';
            }
        } elseif ($no % 2 == 0) {
            $contehtml .= '</div><div class="col-sm-6 form-inline">';
        }
        $time = time();
        // $imagenpro = '../webinventario/producto/base_imagen/utilcenter/normal/1_'.$idProducto.'.jpg?t='.$time;
        $imagenpro = 'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_' . $idProducto . '.jpg?t=' . $time;
        // // echo $imagenpro;
        // if (file_exists($imagenpro)) {
        //     $imagenpro = '../webinventario/producto/base_imagen/utilcenter/normal/1_'.$idProducto.'.jpg';
        // } else {
        //     $imagenpro = '../webinventario/producto/base_imagen/utilcenter/normal/1_0.jpg';
        // }

        $contehtml .= '<div class="col-sm-6">
                                    <div class="banner__pic ofertafondo productoimagen">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <a onclick="ver_detalle(' . $idProducto . ', '.$idLinea.')">
                                                    <img class="img-responsive" src="' . $imagenpro . '" alt="' . $nombre . '" style="height:100%;" title="' . $nombre . '-' . $idProducto . '">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12 ">
                                                <output class="altura_texto"><b>' . $nombre . '</b></output>';
        $contehtml .= '<output>' .  number_format(floatval($precio), 2, '.', ''). '</output>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
        $no += 1;
    }
    $contehtml .= '</div></div>';
    $statu = 1;
} else {
    $contehtml = '';
    $statu = 0;
}
echo json_encode(array('status' => $statu, 'contehtml' => $contehtml, 'data' => $contenido, 'sql' => $consulta, 'precio_id' => $precio_id, "Precio" => $precio), true);
