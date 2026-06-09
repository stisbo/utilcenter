<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

}
else{
    $active = "checkout";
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

        $sentencia_var = $base_de_datos->query("SELECT * FROM tblVariablesMaestro;");
        $contenido_var = $sentencia_var->fetchAll(PDO::FETCH_OBJ);
            if(sizeof($contenido_var) == 0){
                $cuenta = 0;
            }else{
                foreach ($contenido_var as $var){
                    $cuenta = trim($var->numeroCuentaPagoTB);
                    $banco= trim($var->bancoOrigen);
                    $dueno= trim($var->propietarioCuenta);
                    $cedula= trim($var->ciCuenta);
                }
            }

?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Util Center">
    <meta name="keywords" content="Util Center, html, Utiles, Tecnologia, Manualidades, Bazar">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pagos con QR</title>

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
    <link rel="stylesheet" href="css/form-style.css" type="text/css">
    <link rel="stylesheet" href="css/megaMenu.css">

    <link rel="stylesheet" href="checkout/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="css/usuario.css" type="text/css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.4.0/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.4.0/dist/leaflet.js"></script>
    
</head>

<body>
<input type="hidden" id="versionamiento" value="<?php echo $version?>">
<input type="hidden" id="numerocuenta" value="<?php echo $cuenta?>">
<input type="hidden" id="banco" value="<?php echo $banco?>">
<input type="hidden" id="dueno" value="<?php echo $dueno?>">
<input type="hidden" id="cedula" value="<?php echo $cedula?>">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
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
    <!-- Header Section End -->

    <!-- Hero Section Begin -->
    <!-- <section class="hero hero-normal">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="hero__categories">
                        <div class="hero__categories__all">
                            <i class="fa fa-bars"></i>
                            <span>Categorias</span>
                        </div>
                        <ul> -->
                            <!-- <li><a href="#">Fresh Meat</a></li>
                            <li><a href="#">Vegetables</a></li>
                            <li><a href="#">Fruit & Nut Gifts</a></li>
                            <li><a href="#">Fresh Berries</a></li>
                            <li><a href="#">Ocean Foods</a></li>
                            <li><a href="#">Butter & Eggs</a></li>
                            <li><a href="#">Fastfood</a></li>
                            <li><a href="#">Fresh Onion</a></li>
                            <li><a href="#">Papayaya & Crisps</a></li>
                            <li><a href="#">Oatmeal</a></li>
                            <li><a href="#">Fresh Bananas</a></li> -->
                        <!-- </ul>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="hero__search">
                        <div class="hero__search__form">
                            <form action="#"> -->
                                <!-- <div class="hero__search__categories">
                                    All Categories
                                    <span class="arrow_carrot-down"></span>
                                </div> -->
                                <!-- <input type="text" placeholder="Que necesitas?">
                                <button type="submit" class="site-btn">BUSCAR</button>
                            </form>
                        </div>
                        <div class="hero__search__phone">
                            <div class="hero__search__phone__icon">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="hero__search__phone__text">
                                <h5>+65 11.188.888</h5>
                                <span>disponible 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Hero Section End -->

    <!-- Breadcrumb Section Begin -->
    <!-- <section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Checkout</h2>
                        <div class="breadcrumb__option">
                            <a href="./index.html">Home</a>
                            <span>Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Breadcrumb Section End -->

    <!-- Checkout Section Begin -->

        <section class="checkout spad cont-ajuste-menu">
            <div class="col-sm-12">
                <div class="row_personal">
                    <div class="col-sm-1"></div>
                    <div class="col-sm-10">
                        <!-- <div class="row">
                            <div class="col-lg-12">
                                <h6><span class="icon_tag_alt"></span> Have a coupon? <a href="#">Click here</a> to enter your code
                                </h6>
                            </div>
                        </div> -->
                        <div class="checkout__form">
                            <h4>Datos de envio</h4>
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-10">
                                        <p class="mensajepago">IMPORTANTE: Los nombres y apellidos completos son obligatorios del titular de la cuenta bancaria, para verificar el pago QR con el banco</p>
                                    </div>
                                    <div class="col-sm-2">
                                        <!-- <button type="button" class="btn btn-info" onclick="recuperar_datos()" title="Recuperar datos del usuario para las facturas">Autocompletar</button> -->
                                    </div>
                                </div>
                            </div>
                            <form action="#" id="formChekout">
                                <input type="hidden" id="estado_venta" value="PENDIENTE">
                                <input type="hidden" id="id_venta" value="0">
                                <input type="hidden" id="opera_venta" value="">
                                <div class="row">
                                    <div class="col-lg-8 col-md-6 margen_form">
                                        <div class="row">
                                            <!-- DATOS OCULTOS PARA EL ENVIO -->
                                            <div class="col-sm-10">
                                            </div>
                                            <div class="col-sm-2">
                                                <button type="button" class="btn btn-info" onclick="recuperar_datos()" title="Recuperar datos del usuario para las facturas">Autocompletar</button>
                                            </div>
                                            <input type="hidden" id="idusuario" name="idusuario" value="0">
                                            <input type="hidden" id="user_cliente" name="user_cliente" value="">
                                            <input type="hidden" id="numproductos" name="numproductos" value="">
                                            <input type="hidden" id="totalcompra" name="totalcompra" value="">

                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Nombres<span>*</span></p>
                                                    <input type="text" name="nombreChekout" id="nombreChekout" onkeyup="javascript:this.value=this.value.toUpperCase();" value="" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Apellido Paterno<span>*</span></p>
                                                    <input type="text" name="apellidosPaternoChekout" onkeyup="javascript:this.value=this.value.toUpperCase();" id="apellidosPaternoChekout" value="" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Apellido Materno<span>*</span></p>
                                                    <input type="text" name="apellidosMaternoChekout" onkeyup="javascript:this.value=this.value.toUpperCase();" id="apellidosMaternoChekout" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="checkout__input">
                                            <p>Direcci&oacute;n<span>*</span></p>
                                            <input type="text" placeholder="Calle " class="checkout__input__add" name="direccionChekout" id="direccionChekout" value="" required>
                                            <!-- <input type="text" placeholder="Apartment, suite, unite ect (optinal)"> -->
                                        </div>
                                        <div id="map">
                                            <input type="hidden" name="longitud" maxlength="15" id="inputLongitud">
                                            <input type="hidden" name="latitud" maxlength="15" id="inputLatitud" >
                                        </div>
                                        <div class="text-center">
                                            <button type="button" class="btn btn-secondary mt-2 mb-2" id="btn-mi-ubicacion">
                                                <i class="fa fa-map-marker"></i> Mi ubicación
                                            </button>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Raz&oacute;n Social<span></span></p>
                                                    <input type="text" name="razonChekout" id="razonChekout" value="">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>NIT / CI<span></span></p>
                                                    <input type="number" name="nitciChekout" id="nitciChekout" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Celular<span>*</span></p>
                                                    <input type="text" name="celularChekout" id="celularChekout" required value="">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Email<span>*</span></p>
                                                    <input type="text" name="emailChekout" id="emailChekout" required value="">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="checkout__input">
                                                    <p><strong>Informaci&oacute;n adicional</strong><span></span></p>
                                                    <input type="text" placeholder="Calle " class="checkout__input__add" name="informacionChekout" value="">
                                                    <!-- <input type="text" placeholder="Apartment, suite, unite ect (optinal)"> -->
                                                </div>
                                            </div>
                                        </div>

                                        <!-- <div class="row">
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Para pagar use este QR<span></span></p>
                                                    <img src="qr.png">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="checkout__input">
                                                    <p>Imagen Pago  <span>*</span></p>
                                                    <img src="descarga.png" width="225px" height="225px" id="imagenmuestra">
                                                    <input type="file" name="voucherChekout" id="imagen" placeholder="Imagen Pago" required>
                                                </div>
                                            </div>
                                        </div> -->
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="checkout__order">
                                            <h4>Resumen</h4>
                                            <div class="checkout__order__products">Productos <span>Total</span></div>
                                            <ul id="listacheckout">
                                            </ul>
                                            <div class="checkout__order__subtotal">Subtotal <span>0 Bs.</span></div>
                                            <div class="checkout__order__products">Envio <span id="envio">0 bs.</span></div>
                                            <div class="checkout__order__total">Total <span>0 bs.</span></div>
                                            <div class="row text-center">
                                                <div class="col-sm-12 d-flex justify-content-between">
                                                    <label for="payment">
                                                        <input type="radio" id="payment" name="mi_radio" checked value="pago">
                                                        <output class="subtitulos">Pagar por QR</output>
                                                    </label>
                                                    <label for="w">
                                                        <input type="radio" id="w" name="mi_radio" checked value="pago">
                                                        <output class="subtitulos">Pago contra entrega</output>
                                                    </label>
                                                </div>
                                                <!-- <div class="col-sm-6">
                                                    <label for="payment">
                                                        <output class="subtitulos">Transferencia Bancaria</output>
                                                        <input type="radio" id="payment2" name="mi_radio" value="tranferencia">
                                                    </label>
                                                </div> -->
                                                <!-- <div class="col-sm-6" id="check_pago">
                                                    <label for="payment">
                                                        <output class="subtitulos">Pago Contra Entrega</output>
                                                        <input type="radio" id="payment3" name="mi_radio" value="contraentrega">
                                                    </label>
                                                </div> -->
                                            </div>
                                            <button type="submit" class="site-btn" id="ok_pagar">Pagar</button>
                                            <button type="button" class="site-btn" id="ok_pagando" disabled style="display: none;"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Pagando ... </button>
                                            <br><br>
                                            <span style="color:var(--secondary);"><b>Nota:</b> El pago contra entrega solo esta disponible para clientes frecuentes</span>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                </div>
            </div>
        </section>

    <!-- Checkout Section End -->

    <!-- Footer Section Begin -->
    <?php
        include_once 'php/footer.php';
    ?>
    <!-- Footer Section End -->
<?php
    include('./checkout/php/modal_qr_confirmacion.php');
?>
    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>
    <script src="js/buscarGlobal.js"></script>

    <script src="js/megaMenu.js"></script>
    <script src="checkout/js/shop-service.js"></script>
    <script src="checkout/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>

</body>

</html>