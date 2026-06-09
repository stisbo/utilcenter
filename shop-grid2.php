<?php
$grupo = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['idgrupo'])) {
        $grupo = '<input type="hidden" id="idgrupo" value="' . $_POST['idgrupo'] . '">';
    }
    if (!isset($_POST["categoria"])) {
        $categoria = 0;
        // $active = "shop";
        // $titulo = "TITULO";

    } else {
        $categoria = $_POST["categoria"];
        // $active = $_POST["active"];
        // $titulo = $_POST["titulo"];
    }

    if (!isset($_POST["categorianombre"])) {
        $categorianombre = "";
        // $active = "shop";
        // $titulo = "TITULO";
    } else {
        if (strlen(trim($_POST['categorianombre'])) > 0) {
            $categorianombre = "<a><p>" . $_POST['categorianombre'] . "&nbsp;</p></a>";
        } else {
            $categorianombre = "";
        }
    }
    if (isset($_POST["precioMin"])) {
        $precioMin = $_POST["precioMin"];
    } else {
        $precioMin = "";
    }

    if (isset($_POST["precioMax"])) {
        $precioMax = $_POST["precioMax"];
    } else {
        $precioMax = "";
    }

    if (isset($_POST["buscar"])) {
        $buscar = $_POST["buscar"];
    } else {
        $buscar = "";

    }

    if (isset($_POST["idmarca"])) {
        $idmarca = $_POST["idmarca"];
    } else {
        $idmarca = 0;
    }


    if (isset($_POST["id_marca_filtro"])) {
        $id_marca_filtro = $_POST["id_marca_filtro"];
    } else {
        $id_marca_filtro = '';
    }

    if (isset($_POST["sw"])) {
        $sw = intval($_POST["sw"]);
    } else {
        $sw = 0;
    }
    if (isset($_POST["pagina"])) {
        $pagina = intval($_POST["pagina"]);
    } else {
        $pagina = 1;
    }
} else {
    $categoria = 0;
    $categorianombre = "";
    $buscar = "";
    $idmarca = 0;
    // $active = "shop";
    // $titulo = "TITULO";
}
?>
<?php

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
    </style>
</head>

<body>
    <input type="hidden" id="versionamiento" value="<?php echo $version ?>">
    <input type="hidden" id="sw" value="<?php echo $sw ?>">
    <input type="hidden" id="pagina" value="<?php echo $pagina ?>">
    <?php echo $grupo; ?>
    <!-- Page Preloder -->

    <div id="preloder">
        <div class="loader" id="idCategoria" data-value="<?php echo $categoria; ?>" data-busca="<?php echo $buscar ?>"
            data-idmarca="<?php echo $idmarca ?>" data-idmarcafiltro="<?php echo $id_marca_filtro ?>"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    

    <?php
    include_once 'php/header.php';

    ?>

    <div class="container-fluid fluidproductos cont-ajuste-menu">
        <div class="indice" id="indice">
            HOLA
            <!-- <a href="./shop-grid.php"><p>  Inicio&nbsp;</p></a> -->
            <!-- <a href=""><p> /&nbsp; Inicio&nbsp;</p></a> -->

            <?php
            echo $categorianombre;
            ?>
        </div>

        <hr>
        <br>
        <div class="row" style="display:flex;flex-direction:row;justify-content: space-between;">
            <div class="col-lg-3 col-md-5" id="cont-filtros">
                <div class="sidebar fondoPrecioMarca">
                    <label for="">Precio</label>

                    <form id="formprecio">
                        <div class="form-row">
                            <div class="col">
                                <input type="number" class="form-control" id="precioMin" min="0" placeholder="Bs. Min."
                                    value="<?php echo $precioMin ?>">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" id="precioMax" min="0" placeholder="Bs. Max."
                                    value="<?php echo $precioMax ?>">
                            </div>

                            <button type="submit" class="btn btn-secondary" id="buscaprecio">Ir </button>
                        </div>
                        <br>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="optradio" value="Ascendente">
                                Ascendente
                            </label>
                        </div>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="optradio" value="Descendente">
                                Descendente
                            </label>
                        </div>
                    </form>
                    <br>

                    <div class="panel-group">
                        <div class="panel panel-default">
                            <div class="panel-heading">

                                <a data-toggle="collapse" href="#test" class="dropdown-toggle">Marcas</a>

                            </div>
                            <div id="test" class="panel-collapse collapse">

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <br><br>
            <div class="col-lg-9 col-md-7">
                <div class="row" id="idlistaProductos">
                    
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_4835.jpg"
                                    data-field="quant[4835]" data-value="4835">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA MADISON (8520)+NOTAS CONT FLECHA Nº
                                2</b></p>
                        <p class="stock"> Disponible : 8 unidades.</p>
                        <p id="precio4835"> Bs. 15.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[4835]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[4835]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[4835]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="4835" data-existencia="8.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="4835"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_3176.jpg"
                                    data-field="quant[3176]" data-value="3176">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA ARTESCO 15CM^10 AMARILLO</b></p>
                        <p class="stock"> Disponible : 7 unidades.</p>
                        <p id="precio3176"> Bs. 12.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[3176]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[3176]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[3176]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="3176" data-existencia="7.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="3176"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_4835.jpg"
                                    data-field="quant[4835]" data-value="4835">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA MADISON (8520)+NOTAS CONT FLECHA Nº
                                2</b></p>
                        <p class="stock"> Disponible : 8 unidades.</p>
                        <p id="precio4835"> Bs. 15.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[4835]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[4835]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[4835]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="4835" data-existencia="8.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="4835"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_3176.jpg"
                                    data-field="quant[3176]" data-value="3176">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA ARTESCO 15CM^10 AMARILLO</b></p>
                        <p class="stock"> Disponible : 7 unidades.</p>
                        <p id="precio3176"> Bs. 12.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[3176]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[3176]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[3176]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="3176" data-existencia="7.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="3176"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_4835.jpg"
                                    data-field="quant[4835]" data-value="4835">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA MADISON (8520)+NOTAS CONT FLECHA Nº
                                2</b></p>
                        <p class="stock"> Disponible : 8 unidades.</p>
                        <p id="precio4835"> Bs. 15.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[4835]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[4835]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[4835]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="4835" data-existencia="8.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="4835"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_3176.jpg"
                                    data-field="quant[3176]" data-value="3176">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA ARTESCO 15CM^10 AMARILLO</b></p>
                        <p class="stock"> Disponible : 7 unidades.</p>
                        <p id="precio3176"> Bs. 12.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[3176]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[3176]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[3176]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="3176" data-existencia="7.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="3176"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_4835.jpg"
                                    data-field="quant[4835]" data-value="4835">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA MADISON (8520)+NOTAS CONT FLECHA Nº
                                2</b></p>
                        <p class="stock"> Disponible : 8 unidades.</p>
                        <p id="precio4835"> Bs. 15.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[4835]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[4835]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[4835]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="4835" data-existencia="8.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="4835"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_4835.jpg"
                                    data-field="quant[4835]" data-value="4835">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA MADISON (8520)+NOTAS CONT FLECHA Nº
                                2</b></p>
                        <p class="stock"> Disponible : 8 unidades.</p>
                        <p id="precio4835"> Bs. 15.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[4835]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[4835]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[4835]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="4835" data-existencia="8.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="4835"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_3176.jpg"
                                    data-field="quant[3176]" data-value="3176">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA ARTESCO 15CM^10 AMARILLO</b></p>
                        <p class="stock"> Disponible : 7 unidades.</p>
                        <p id="precio3176"> Bs. 12.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[3176]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[3176]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[3176]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="3176" data-existencia="7.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="3176"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 productoitem">
                        <div class="productoimagen">
                            <a href="#">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_4835.jpg"
                                    data-field="quant[4835]" data-value="4835">
                            </a>
                        </div>
                        <p class="descripcion limit-2"><b>PESTAÑA SEÑALIZADORA MADISON (8520)+NOTAS CONT FLECHA Nº
                                2</b></p>
                        <p class="stock"> Disponible : 8 unidades.</p>
                        <p id="precio4835"> Bs. 15.00</p>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="minus" data-field="quant[4835]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[4835]" class="form-control input-number"
                                            value="1" min="1" max="100" style="text-align: center">
                                        <span class="input-group-append">
                                            <button class="btn btn-outline-secondary btn-number" type="button"
                                                data-type="plus" data-field="quant[4835]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container-fluid productocarrito">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <a style="color:black" type="button" class="btn site-btn btn-block" href="#"
                                        data-value="4835" data-existencia="8.0">Agregar <i
                                            class="fa fa-shopping-cart" style="color:black" data-value="4835"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row text-center" id="idTotalpaginacion">
                    <div class="demo col-sm-12">
                        <div class="text-center" id="page">
                            <ul class="pagination"></ul>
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


    <script src="shop/js/shop-service.js"></script>
    <script src="shop/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>

    <script src="js/pagination.js"></script>
</body>

</html>