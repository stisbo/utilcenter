<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST["id"])){
        $idproducto = $_POST["id"];
    }else{
        $idproducto = "0";
    }
    if(isset($_POST["pagina"])){
        $paginaproducto = $_POST["pagina"];
    }else{
        $paginaproducto = "0";
    }
    if(isset($_POST["busca"])){
        $buscaproducto = $_POST["busca"];
    }else{
        $buscaproducto = "";
    }
    if(isset($_POST["marca"])){
        $marcaproducto = $_POST["marca"];
    }else{
        $marcaproducto = "0";
    }
    if(isset($_POST["categoria"])){
        $categoriaproducto = intval($_POST["categoria"]);
    }else{
        $categoriaproducto = 0;
    }
}
else{
    $idproducto = "0";
    $paginaproducto = "0";
    $buscaproducto = "";
    $marcaproducto = "0";
    $categoriaproducto = "0";
}
?>

<?php

include_once "conexion2.php";

    $sentencia_ver = $base_de_datos->query("SELECT * FROM tblVersion;");
    $contenido_ver = $sentencia_ver->fetchAll(PDO::FETCH_OBJ);
        if(sizeof($contenido_ver) == 0){
            $version = 0;
        }else{
            foreach ($contenido_ver as $row){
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

    <link rel="stylesheet" href="details/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="alertify/css/alertify.min.css" type="text/css">
    <style>
        .ajs-message.ajs-success.ajs-visible{
            color: white !important;
            text-align: center;
        }
    </style>
</head>

<body>
<input type="hidden" id="versionamiento" value="<?php echo $version?>">
<input type="hidden" id="num_imagen" value="0">
<input type="hidden" id="id_producto" value="<?php echo $idproducto?>">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader" id="idProducto" data-value="<?php echo $idproducto?>"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
    </div>
    <!-- Humberger End -->

    <!-- Header Section Begin -->
    <?php
    include_once 'php/header.php';
    
    ?>
<div class="container-fluid fluidproductos">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="row rowdetails" >
            <div class="col-lg-1 col-md-1 col-sm-1" >
                <button type="button" class="btn btn-secondary" onclick="atras_datelle(<?php echo $idproducto.','.$paginaproducto.',\''.$buscaproducto.'\','.$marcaproducto.','.$categoriaproducto?>)"><i class="fa fa-arrow-left colrin" aria-hidden="true"></i> Atras</button>
            </div>
            <div class="col-lg-10 col-md-10 col-sm-10" >
                <div class="row" >
                    <div class="col-lg-6 col-md-6">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 productoimagen text-center">
                                <img src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg" alt="" id="imagenProducto1">
                                <button class="carousel-control-prev" type="button" style="border-color: transparent;" data-target="#carouselExampleControls" data-slide="prev" onclick="anterior_imagen()">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Ant.</span>
                                </button>
                                <button class="carousel-control-next" type="button" style="border-color: transparent;" data-target="#carouselExampleControls" data-slide="next" onclick="siguiente_imagen()">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Sig.</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1 " >
                    </div>
                    <div class="col-lg-5 col-md-5 detallesproduct" id="productodatos">
                        <!-- <h5 id="nombreProducto">Nombre Item</h5> -->
                        <h5 id="nombreProducto"></h5>
                        <h6 id="descripcion"></h6>
                        <p id="costoProducto">Bs. 00 </p>
                        <p >Descuento 0 % </p>
                        <div class="container-fluid ">
                            <div class="row">                            
                                <div class="col-lg-5 col-md-5">                              
                                    <div class="input-group">
                                        <span class="input-group-prepend">
                                            <button type="button" class="btn btn-outline-secondary btn-number" disabled="disabled" data-type="minus" data-field="quant[<?php echo $idproducto?>]">
                                                <span class="fa fa-minus"></span>
                                            </button>
                                        </span>
                                        <input type="text" name="quant[<?php echo $idproducto?>]" class="form-control input-number" value="1" min="1" max="100" style="text-align: center;">
                                        <span class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary btn-number" data-type="plus" data-field="quant[<?php echo $idproducto?>]">
                                                <span class="fa fa-plus"></span>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5">                              
                                    <div class="container-fluid productocarrito">
                                        <a href="#" style="color:black" type="button" class="btn site-btn btn-block" data-value="<?php echo $idproducto?>">Agregar <i class="fa fa-shopping-cart" style="color:black" data-value="<?php echo $idproducto?>"></i></a> 
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>Detalles</h5>
                        <p id="descripcion2"> </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php
    include_once 'php/footer.php';
    ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" ></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="cart/js/close.js"></script>

    <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>

    <script src="details/js/shop-service.js"></script>
    <script src="details/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>
    <script src="alertify/alertify.min.js"></script>
    <script>
        $(document).ready(function(){
            // $('.zoom').hover(function() {
            //     $(this).addClass('transition');
            // }, function() {
            //     $(this).removeClass('transition');
            // });
        });
    </script>

<?php
     include('./checkout/php/modal_carrusel.php');
?>

</body>

</html>