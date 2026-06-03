<?php
include_once "../../conexion2.php";
$contehtml = '';
$contenido = '';
$statu = 0;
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
        $consulta = "SELECT TOP $limit *, datediff(day, '1899-12-30T00:00:00', fechaCreacion)+tbp.idProducto as fechaHoraCreacion $ramdomm FROM tblProductos tbp WHERE tbp.visibleEnCatalogo = 'SI' AND tbp.existenciaT$tieT > 0 AND tbp.conFoto = 'SI' AND tipo = 5 ORDER BY $order_add fechaHoraCreacion DESC;";
    } else {
        $consulta = "SELECT * FROM tblProductos tbp WHERE tbp.visibleEnCatalogo = 'SI' AND tbp.conFoto = 'SI' AND tbp.existenciaT$tieT > 0 AND tipo = 5 ORDER BY tbp.nombreComercial ASC offset $start ROWS FETCH NEXT $limit ROWS ONLY;";
    }
    $sentencia = $base_de_datos->query($consulta);
    $contenido = $sentencia->fetchAll(PDO::FETCH_OBJ);
    $no = 0;
    foreach ($contenido as $row) {
        $idProducto = $row->idProducto;
        $nombre = $row->nombreComercial;
        $pre_cajape01 = $row->pre_cajape01;
        $precioU1 = $row->precioU1;
        $tipoVenta = $row->tipoVenta;
        $idLinea = $row->idLinea;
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

        $imagenpro = 'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_' . $idProducto . '.jpg?t=' . $time;

        $contehtml .= '<div class="col-sm-6">
                                    <div class="banner__pic ofertafondo productoimagen">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <a onclick="ver_detalle(' . $idProducto . ','.$idLinea.')">
                                                    <img class="img-responsive" src="' . $imagenpro . '" alt="' . $nombre . '" style="height:100%;" title="' . $nombre . '-' . $idProducto . '">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <output class="altura_texto"><b>' . $nombre . '</b></output>';
        if ($precioU1 < 1 && $tipoVenta == "JERARQUIAS") {
            $costo = " Bs. " . round(floatval($pre_cajape01), 2);
        } else {
            $costo = " Bs. " . round(floatval($precioU1), 2);
        }
        $contehtml .= '<br><output>' . $costo . '</output>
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
echo json_encode(array('status' => $statu, 'contehtml' => $contehtml, 'data' => $contenido, 'sql' => $consulta), true);
