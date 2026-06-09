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
    <meta name="keywords" content="Util Center, html, Utiles, Tecnologia, Manualidades, Bazar">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Distribuidor</title>
    <link rel="icon" type="image/png" href="user/login/images/icons/favicon.ico" />
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <!-- <link rel="stylesheet" href="css/nice-select.css" type="text/css"> -->
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="stylesheet" href="main/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="css/usuario.css" type="text/css">
    <link rel="stylesheet" href="css/megaMenu.css">
</head>

<body>
    <input type="hidden" id="versionamiento" value="<?php echo $version ?>">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
    </div>
    <!-- Humberger End -->

    <?php
    include_once 'php/header.php';

    ?>


    <!-- Hero Section Begin -->

    <section class="checkout spad cont-ajuste-menu">
        <div class="col-lg-12">
            <div class="row" style="margin-right:0px;">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="checkout__form">
                        <h4>Quiero ser distribuidor</h4>
                    </div>
                    <form action="#" id="formDistribuidor">
                        <div class="row">
                            <div class="col-lg-12 margen_form">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row espaciado">
                                            <div class="col-sm-12">
                                                <div class="header__logo">
                                                    <a href="./index.php"><img src="img/logob.png" alt="" width="109" height="35"></a>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 salto-doble">
                                                <span class="titulo-plantilla-sm">Ubicaci&oacute;n</span><br>
                                                <span class="contexto-sm">Avenida F #882, Zona Pacajes Caluyo</span><br>
                                            </div>
                                            <div class="col-sm-12 salto-doble">
                                                <span class="titulo-plantilla-sm">Tel&eacute;fonos</span><br>
                                                <span class="contexto-sm">+591-72525801</span><br>
                                                <span class="contexto-sm">+591-76777535</span><br>

                                            </div>
                                            <div class="col-sm-12 salto-doble">
                                                <a href="https://www.facebook.com/AswanLibreriaYPapeleria"><i class="fa fa-2x fa-facebook colrin" aria-hidden="true"></i></a>&nbsp;
                                                <a href="https://wa.me/59172525801"><i class="fa fa-2x fa-whatsapp colrin" aria-hidden="true"></i></a>&nbsp;
                                                <a href="mailto:info@superaswan.com"><i class="fa fa-2x fa-envelope colrin" aria-hidden="true"></i></a>
                                                <br>
                                                <a href="./preguntas.php" style="color: #000000;"><i class="fa fa-1x fa-question colrin" aria-hidden="true"></i> <span class="contexto-sm">Preguntas Frecuentas</span></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <span class="titulo-plantilla">Formulario de Contacto</span><br>
                                        <div class="checkout__input salto-doble">
                                            <input type="text" name="nombretrabaja" id="nombretrabaja" placeholder="Ingresar Nombre" value="" required>
                                        </div>

                                        <div class="checkout__input">
                                            <input type="text" name="correotrabaja" id="correotrabaja" placeholder="Ingresar Correo Electr&oacute;nico" value="" required>
                                        </div>

                                        <div class="checkout__input">
                                            <input type="text" name="telefono" id="telefono" placeholder="Telefono" value="" required>
                                        </div>

                                        <div class="checkout__input" >
                                            <!-- <input type="text" name="tipocomercio" id="tipocomercio" placeholder="Tipo de Comercio" value="" required> -->
                                            <label>Tipo de comercio:</label>
                                            <select name="tipocomercio" id="tipocomercio" required>
                                                <option value="Librería" selected>Librería</option>
                                                <option value="Bazar">Bazar</option>
                                                <option value="Micro market">Micro market</option>
                                                <option value="Tienda de barrio">Tienda de barrio</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>

                                        <div class="form-group green-border-focus">
                                            <textarea class="form-control" name="direccion" id="direccion" placeholder="Direccion" rows="2" required></textarea>
                                        </div>

                                        <div class="form-group green-border-focus">
                                            <textarea class="form-control" name="mensajetrabaja" id="mensajetrabaja" placeholder="Ingresar Mensaje" rows="6" required></textarea>
                                        </div>

                                        <button type="submit" class="site-btn" >Enviar</button>
                                        <!-- <button type="button" class="site-btn" id="ok_enviando" disabled style="display: none;"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enviando ... </button> -->

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section Begin -->

    <!-- <footer class="footer spad"> -->
    <?php
    include_once 'php/footer.php';
    ?>
    <!-- </footer> -->
    <!-- Footer Section End -->

    <!-- Js Plugins -->

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- <script src="js/jquery.nice-select.min.js"></script> -->
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>
    <script src="main/js/main-service.js"></script>
    <!-- <script src="main/js/prueba.js"></script> -->
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/buscarGlobal.js"></script>

    <script src="js/megaMenu.js"></script>
    <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>
    <script src="main/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>


</body>

</html>