<?php
// Por los parametros GET solo se podra recibir valores
/* p: paginacion actual si no existe por defecto es 1
 * lna: Es la idLinea
 * gp: Es el idGrupo
 * fl: Es el idFamilia
 * s: Cadena de busqueda
 * */
include('./shop/php/claseDB.php');
use \ShopDB\ShopDB;
$page = isset($_GET['p']) ? $_GET['p'] : 1;
$grid = '';
$marcas ='';
$cantPagination = 1;
$precioMin = '';
$precioMax = '';
$filtros = array('filtroMarca'=>null, 'filtroPrecioMin'=>null, 'filtroPrecioMax'=>null, 'search'=>null, 'orden'=>null);
if (isset($_POST['cli']) && intval($_POST['cli']) > 0) {
  $id_precio = intval($_POST['cli']);
}else{
  $id_precio = 1;
}
if(isset($_POST['marcaGrid'])){
  $filtros['filtroMarca'] = $_POST['marcaGrid'];
}
if(isset($_POST['precioMin'])){
    $precioMin = $_POST['precioMin'];
    $filtros['filtroPrecioMin'] = $_POST['precioMin'];
}
if(isset($_POST['precioMax'])){
    $precioMax = $_POST['precioMax'];
    $filtros['filtroPrecioMax'] = $_POST['precioMax'];
}

$orden = "xxxxxx";
if(isset($_POST['orden'])){
    $filtros['orden'] = $_POST['orden'];
    $orden = $_POST['orden'];
}
// echo "<div style='position: absolute; top: 0; left: 0;color: white; background-color: rgba(0, 0, 0, 0.5); z-index: 9999;'>$orden</div>";
$buscar = '';
$idMarca = 1;
if(isset($_GET['s'])){
  $filtros['search'] = $_GET['s'];
  $buscar = $_GET['s'];
}

if (isset($_GET['lna']) && isset($_GET['gp']) && isset($_GET['fl'])) {
  $arrDatos = ShopDB::getData($_GET['lna'], $_GET['gp'], $_GET['fl'], $filtros);
  $cantPagination = $arrDatos['cantPaginas'];
//   echo "cantidad paginacion  -- ". $cantPagination;
  if($arrDatos['cantidad'] > 0){
    $grid = ShopDB::getProdsLineaGrupoFamilia($_GET['lna'], $_GET['gp'], $_GET['fl'], $page, $arrDatos['tienda'], $filtros);
    $marcas = ShopDB::getMarcasLineaGrupoFamilia($_GET['lna'], $_GET['gp'], $_GET['fl'], $arrDatos['tienda'], $filtros['filtroMarca']);
    $max = count($marcas[1]);  // random max de los ids
    $idMarca = rand(0, $max);
    $marcas = $marcas[0];
  }else{
    $grid = "No hay productos para esta categoria";
  }
}elseif (isset($_GET['lna']) && isset($_GET['gp'])) { //mega menu
  $arrDatos = ShopDB::getData($_GET['lna'], $_GET['gp'], null, $filtros);
  $cantPagination = $arrDatos['cantPaginas'];
//   echo "cantidad paginacion  -- ". $cantPagination;
  if($arrDatos['cantidad'] > 0){
    $grid = ShopDB::getProdsLineaGrupo($_GET['lna'], $_GET['gp'], $page, $arrDatos['tienda'], $filtros);
    $marcas = ShopDB::getMarcasLineaGrupo($_GET['lna'], $_GET['gp'], $arrDatos['tienda'], $filtros['filtroMarca']);
    $max = count($marcas[1]);  // random max de los ids
    $idMarca = rand(0, $max);
    $marcas = $marcas[0];
  }else{
    $grid = "No hay productos para esta categoria";
  }
}elseif(isset($_GET['s'])){// Unicamente por busqueda
  $arrDatos = ShopDB::getDataBusqueda($filtros);
  $cantPagination = $arrDatos['cantPaginas'];
  if($arrDatos['cantidad'] > 0){
    $grid = ShopDB::getProdsBusqueda($page, $arrDatos['tienda'], $filtros);
    $marcas = ShopDB::getMarcasBusqueda($filtros);
    $max = count($marcas[1]);  // random max de los ids
    $idMarca = rand(0, $max);
    $marcas = $marcas[0];
  }else{
    $grid = "Lo sentimos, no hay resultados para su búsqueda.";
  }
}elseif(isset($_GET['tpt'])){ // lista por tipo (promocion nuevo)
  $arrDatos = ShopDB::getDataTipo($_GET['tpt'],$filtros);
  $cantPagination = $arrDatos['cantPaginas'];
  // var_dump($arrDatos);
  if($arrDatos['cantidad'] > 0){
    $grid = ShopDB::getProdsTipo($page,$arrDatos['tienda'],$_GET['tpt'],$filtros,$id_precio);
    $marcas = ShopDB::getMarcasTipo($_GET['tpt'],$arrDatos['tienda'],$filtros['filtroMarca']);
    $max = count($marcas[1]);  // random max de los ids
    $idMarca = rand(0, $max);
    $marcas = $marcas[0];
  }else{
    $grid = "No hay productos para esta categoria";
  }
}elseif(isset($_GET['fmk'])){ // lista por marca con id 
  $arrDatos = ShopDB::getDataMarca($_GET['fmk'], $filtros);
  $cantPagination = $arrDatos['cantPaginas'];
  if($arrDatos['cantidad'] > 0){
    $grid = ShopDB::getProdsMarca($page, $arrDatos['tienda'], $_GET['fmk'], $filtros);
    $idMarca = $_GET['fmk'];
    $marcas = '';
  }else{
    $grid = "No hay productos para esta marca";
  }
}elseif(isset($_GET['bnlin'])){// listar por linea desde banner\
  $arrDatos = ShopDB::getDataLineaBaner($_GET['bnlin'], $filtros);
  $cantPagination = $arrDatos['cantPaginas'];
  if($arrDatos['cantidad'] > 0){
    $grid = ShopDB::getProdsLineaBaner($page, $arrDatos['tienda'], $_GET['bnlin'], $filtros);
    $marcas = ShopDB::getMarcasLineaBan($_GET['bnlin'], $arrDatos['tienda'], $filtros['filtroMarca']);
    $max = count($marcas[1]);  // random max de los ids
    $idMarca = rand(0, $max);
    $marcas = $marcas[0];
  }else{
    $grid = "Lo sentimos, no hay resultados para esta linea.";
  }

}else{
  header('Location: ./shop-grid.php?s=');
  // echo 'Ningun caos';
  die();
}
// echo 'arrray de las ids de las marcas<hr>';
// echo $idMarca;
$grupo = "";
$categoria = 0;

  if (isset($_POST["id_marca_filtro"])) {
    $id_marca_filtro = $_POST["id_marca_filtro"];
  } else {
    $id_marca_filtro = '';
  }

include_once "conexion2.php";

$sentencia_ver = $base_de_datos->query("SELECT * FROM tblVersion;");
$contenido_ver = $sentencia_ver->fetchAll(PDO::FETCH_OBJ);
if (sizeof($contenido_ver) == 0) {
  $version = 0;
} else {
  foreach ($contenido_ver as $row) {
    $version = intval($row->version);
  }
}

?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Util Center">
    <meta name="keywords" content="Util Center, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Util Center</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="stylesheet" href="css/megaMenu.css">
    <link rel="stylesheet" href="shop/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="alertify/css/alertify.min.css" type="text/css">
    <style>
      .check_marcas{
        margin-right: 13px;
      }
        .ajs-message.ajs-success.ajs-visible {
            color: white !important;
            text-align: center;
        }

        /* .imagen-etiqueta {
            position: relative;
            display: inline-block;
        } */

        .etiqueta-nuevo {
            position: absolute;
            top: 0;
            right: 0px;
            background: green;
            color: white;
            padding: 4px 8px 4px 5px;
            font-size: 15px;
            /* z-index: 100000; */
            clip-path: polygon(0% 0%, 82% 0%, 100% 50%, 82% 100%, 0% 100%);
            border-radius: 5px;
        }

        .etiqueta-oferta {
            position: absolute;
            top: 0;
            right: 0px;
            background: orange;
            color: white;
            padding: 4px 8px 4px 5px;
            font-size: 15px;
            /* z-index: 100000; */
            clip-path: polygon(0% 0%, 82% 0%, 100% 50%, 82% 100%, 0% 100%);
            border-radius: 5px;
        }
        #cont-filtros{
            position: fixed;
            left:0;
            width:100%;
            z-index:100;
        }
        @media screen and (max-width: 768px){
            #cont-filtros{
                position:relative;
                margin-bottom: 20px;
            }
        }
        @media (max-width: 768px) {
          .productoitem {
            width: 50%;
          }
        }
        .list-group-flush{
            height: auto;
            max-height:150px;
            overflow-y:scroll;
            scrollbar-color: rgba(0, 0, 0, .5) rgba(0, 0, 0, 0);
            scrollbar-width: thin;
            /* scrollbar-width: 4px;
            scrollbar-color: #d4bf00 #FCE300; */
        }
        .list-group-flush::-webkit-scrollbar {
          width: 7px;
        }
        .list-group-flush::-webkit-scrollbar-track {
            background: #d4bf00;
        }
        .list-group-flush::-webkit-scrollbar-thumb {
            background: #3A3B3C;
        }
        .list-group-flush .list-group-item{
            cursor: pointer;
        }
        .list-group-flush .list-group-item:hover{
            text-decoration: underline;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
          -webkit-appearance: none;
          margin: 0;
        }
        input[type="number"] {
          -moz-appearance: textfield;
        }
    </style>
</head>

<body>
    <input type="hidden" id="versionamiento" value="<?php echo $version ?>">
    <input type="hidden" id="hayFiltroOrden" value="<?=$filtros['orden'] != null ? $filtros['orden'] : ''?>">
    <input type="hidden" id="hayFiltroMinimo" value="<?=$filtros['filtroPrecioMin'] != null ? $filtros['filtroPrecioMin'] : ''?>">
    <input type="hidden" id="hayFiltroMaximo" value="<?=$filtros['filtroPrecioMax'] != null ? $filtros['filtroPrecioMax'] : ''?>">
    <?php echo $grupo; ?>
    <!-- Page Preloder -->

    <div id="preloder">
        <div class="loader" id="idCategoria" data-value="<?php echo $categoria; ?>" data-busca="<?php echo $buscar ?>"
            data-idmarca="<?php echo $idMarca ?>" data-idmarcafiltro="<?php echo $id_marca_filtro ?>"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
    </div>

    <?php
    include_once 'php/header.php';

    ?>

    <div class="container-fluid fluidproductos cont-ajuste-menu">
        <div class="indice" id="indice">
            <!-- <a href="./shop-grid.php"><p>  Inicio&nbsp;</p></a> -->
            <!-- <a href=""><p> /&nbsp; Inicio&nbsp;</p></a> -->

            <?php
            // echo $categorianombre;
            ?>
        </div>

        <hr>
        <br>
        <div class="row" style="display:flex;flex-direction:row;justify-content: space-between;">
            <div class="col-lg-3 col-md-5" id="cont-filtros">
                <div class="sidebar fondoPrecioMarca">
                    <label for="">Filtrar por precios</label>

                    <form id="formprecio">
                        <div class="form-row">
                            <div class="col">
                                <input type="number" step="any" class="form-control" id="precioMin" min="0" placeholder="Bs. Min."
                                    value="<?php echo $precioMin ?>">
                            </div>
                            <div class="col">
                                <input type="number" step="any" class="form-control" id="precioMax" min="2" placeholder="Bs. Max."
                                    value="<?php echo $precioMax ?>">
                            </div>

                            <button type="submit" class="btn" style="background-color:#000;color:#fff;" id="buscaprecio">Ir </button>
                        </div>
                        <br>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="optradio" value="ASC" <?php echo $filtros['orden'] == 'ASC' ? 'checked' : '' ?>>
                                Ascendente
                            </label>
                        </div>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="optradio" value="DESC" <?php echo $filtros['orden'] == 'DESC' ? 'checked' : '' ?>>
                                Descendente
                            </label>
                        </div>
                    </form>
                    <br>

                    <div class="panel-group">
                        <div class="panel panel-default">
                            <div class="panel-heading">

                                <a data-toggle="collapse" href="#test" class="dropdown-toggle">Filtrar por marcas</a>

                            </div>
                            <div id="test" class="panel-collapse collapse">
                                <ul class="list-group-flush">
                                    <li class="list-group-item" onclick="window.location=window.location">Todas las marcas</li>
                                    <?=$marcas?>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <br><br>
            <div class="col-lg-9 col-md-7">
                <div class="row" id="idlistaProductos">
                    <?=$grid?>
                </div>

                <!-- VALUES PAGE -->
                <input type="hidden" id="totalPaginacions" value="<?=$cantPagination?>">
                <!-- <input type="hidden" id="idTotalpaginacion" value="0"> -->
                <!-- <input type="hidden" id="idTotalpaginacion" value="0"> -->

                <div class="row text-center" id="idTotalpaginacion">
                    <div class="demo col-sm-12">
                        <div class="text-center" id="page">
                        <?php
                        if ($cantPagination > 0) {
                          if($cantPagination>=8){
                            $numPaginasVisibles = 3; // Número de botones visibles
                            $mitadPaginasVisibles = floor($numPaginasVisibles / 2);
                            $paginaInicial = 2;
                            $paginaFinal = $cantPagination;
                            $paginaCentral = $page;
  
                            // Calcular el rango de páginas visibles
                            $rangoInicial = max($paginaInicial, $paginaCentral - $mitadPaginasVisibles);
                            $rangoFinal = min($paginaFinal-1, $paginaCentral + $mitadPaginasVisibles);
                          ?>
                            <ul class="pagination">
                                <li class="page-item prev-next">
                                    <a class="page-link" href="javascript:void(0)" data-value="-1">Ant.</a>
                                </li>
                                <li class="page-item <?= $page == '1' ? 'active' : '' ?>">
                                    <a class="page-link pages" href="javascript:void(0)" data-value="1">1</a>
                                </li>
                                <?php
                                if ($rangoInicial > $paginaInicial + 1) {
                                    // Muestra un botón oculto si el rango inicial es mayor que la página 2
                                ?>
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:void(0)">...</a>
                                    </li>
                                <?php
                                }

                                for ($i = $rangoInicial; $i <= $rangoFinal; $i++) {
                                ?>
                                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                        <a class="page-link pages" href="javascript:void(0)" data-value="<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php
                                }

                                if ($rangoFinal < $paginaFinal - 1) {
                                    // Muestra un botón oculto si el rango final es menor que la penúltima página
                                ?>
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:void(0)">...</a>
                                    </li>
                                <?php
                                }
                                ?>
                                <li class="page-item <?=$page == $paginaFinal ? 'active':''?>">
                                    <a class="page-link pages" href="javascript:void(0)" data-value="<?= $paginaFinal ?>"><?= $paginaFinal ?></a>
                                </li>
                                <li class="page-item prev-next">
                                    <a class="page-link" href="javascript:void(0)" data-value="1">Sig.</a>
                                </li>
                            </ul>
                          <?php
                          }else{?>
                            <ul class="pagination">
                              <li class="page-item prev-next">
                                <a class="page-link" href="javascript:void(0)" data-value="-1">Ant.</a>
                              </li>
                              <?php
                              for ($i = 1; $i <= $cantPagination; $i++) {
                              ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                  <a class="page-link pages" href="javascript:void(0)" data-value="<?= $i ?>"><?= $i ?></a>
                                </li>
                              <?php
                              }
                              ?>
                              <li class="page-item prev-next">
                                <a class="page-link" href="javascript:void(0)" data-value="1">Sig.</a>
                              </li>
                            </ul>
                          <?php
                          }?>
                        <?php
                        }
                        ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>

    <?php
    include_once 'php/footer.php';
    ?>
    <?php
    // include_once './social_media_button.php';
    ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="cart/js/close.js"></script>
    <script src="alertify/alertify.min.js"></script>

    <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>

    <script src="js/megaMenu.js"></script>
    <script src="shop/js/shop-service.js"></script>
    <script src="shop/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>

    <script src="js/pagination.js"></script>
</body>

</html>