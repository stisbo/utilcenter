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
    <meta name="description" content="Utilcenter">
    <meta name="keywords" content="Utilcenter, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nosotros</title>
    <link rel="icon" type="image/png" href="user/login/images/icons/favicon.ico" />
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
    <link rel="stylesheet" href="main/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="css/usuario.css" type="text/css">
    <link rel="stylesheet" href="css/megaMenu.css">
    <style>
        @media (max-width: 768px) {
            .row{
                margin-right: 10px !important;
                margin-left: 10px !important;
            }
        }
    </style>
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
            <div class="row" style="width:100%;">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <!-- <div class="checkout__form">
                        <h4>Acerca de Nosotros</h4>
                    </div> -->
                    <div class="row">

                        <div class="col-lg-12">
                            <!-- <div id="img-nosotros"> -->
                            <div>
                                <img src="img\banner\imagen 1 acerca de nosotros.jpg">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="contexto_nosotros espaciado">
                                <span>Util Center nació en el Departamento de La Paz, Bolivia, como expresión del sueño de los accionistas por ofrecer a los consumidores una variedad de productos a un buen precio, afianzando la vocación de servicio.<br><br>
                                    Dicho sueño se hizo realidad a partir del 1ro de julio de 2017, con la inauguración de la primera sucursal Util Center en la Calle Raul Salmon y a partir de ahí con una política de reinversión permanente, la empresa logro una importante evolución, ampliando el surtido de productos, sucursales y el alcance de las entregas.<br><br>
                                    En los últimos años UTIL CENTER ha realizado inversiones en tecnología, implementando nuevos canales de venta como el E- Commerce, implementación de métodos alternos de pago, infraestructura, capacitación, mejoramiento de los sistemas de trabajo y otros, lo que ha permitió una evolución significativa.<br><br>
                                    Hoy Util Center Cumple 6 años en funcionamiento, manteniendo la vocación de servicio, respeto y compromiso hacia sus consumidores, con una política empresarial de reinversión y expansión permanente, reforzando la calidad, innovación, profesionalismo, integración, compromiso, ética y vocación de servicio que fue la principal característica de un inicio.
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="text-nosotros espaciado">
                                        <span class="titulo-plantilla">Misi&oacute;n</span><br>
                                        <span class="contexto_nosotros">Expandir nuestra variedad de productos y hacer que comprar y ahorrar sea más fácil que nunca.</span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="text-nosotros espaciado">
                                        <span class="titulo-plantilla">Visi&oacute;n</span><br>
                                        <span class="contexto_nosotros">Ser una empresa con responsabilidad social y el deseo de tener un impacto positivo en nuestros asociados y clientes, actuando de manera responsable y con integridad, dirigiendo nuestro negocio como un ciudadano corporativo y vecino, priorizando el trato justo y una sólida ética comercial.</span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="text-nosotros espaciado">
                                        <span class="titulo-plantilla">Valores</span><br>
                                        <span class="contexto_nosotros">
                                            <lu>
                                                <li>Trabajo en equipo</li>
                                                <li>Ética</li>
                                                <li>Innovación</li>
                                            </lu>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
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
    <script src="js/jquery.nice-select.min.js"></script>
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
    <script src="main/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>


</body>

</html>