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
        $idMarca = $row->idMarca;
        $marca = $row->marca;
        $imagen = $row->imagen;
        $pic = explode('-', $imagen);
        $imagen_pic = trim($pic[1]);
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
        $imagenmar = 'https://webinventario.com/marca/imgmarca/aswan/' . $imagen_pic . '?t=' . $time;
        // // echo $imagenpro;
        // if (file_exists($imagenpro)) {
        //     $imagenpro = '../webinventario/producto/base_imagen/utilcenter/normal/1_'.$idProducto.'.jpg';
        // } else {
        //     $imagenpro = '../webinventario/producto/base_imagen/utilcenter/normal/1_0.jpg';
        // }

        $contehtml .= '<div class="col-sm-6">
                                    <div class="banner__pic ofertafondo productoimagenmarca">
                                        <div class="row">
                                            <div class="col-sm-12" style="cursor:pointer;">
                                                <a onclick="ver_productos_marca(' . $idMarca . ')">
                                                    <img class="img-responsive" src="' . $imagenmar . '" alt="' . $marca . '" style="height:100%;" title="' . $marca . '-' . $idMarca . '">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <output style="cursor:pointer;" onclick="ver_productos_marca('.$idMarca.')"><b>' . $marca . '</b></output>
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
echo json_encode(array('status' => $statu, 'contehtml' => $contehtml, 'data' => $contenido, 'sql' => $sql_sentencia), true);
