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
    <title>Tiempo y Costos de Envio</title>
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

<!-- Comando GIT para deshacer el ultimo commit:   git reset --hard HEAD^ -->
    <!-- Hero Section Begin -->

    <section class="checkout spad cont-ajuste-menu">
        <div class="col-lg-12">
            <div class="row" style="margin-right:0px">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <!-- <div class="checkout__form">
                        <h4>Política de Envíos</h4>
                    </div> -->
                    <div class="row">

                        <div class="col-lg-12">
                            <!-- <div id="mapsucursal"> -->
                            <div>
                                <img src="img\banner\imagen 2 politica de envio.jpg">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="contexto_nosotros espaciado">
                                <span>Util Center para sus Clientes pone a conocimiento su política de envios.<br><br>
                                    <ul>
                                        <li>Tanto para pedidos Nacionales y locales, asegúrese de ingresar los datos correctos (Nombre, dirección de entrega, numero de contacto y referencia geográfica).</li>
                                        <li>Al momento de la compra, está aceptando los términos y condiciones de entrega detallados a continuación:</li>
                                    </ul>
                                    <br><br>
                                    <h3><b>Despacho de pedidos:</b></h3>
                                    <br>
                                    Los despachos de las categorías de Escolares, Oficina, Arte, Manualidades y misceláneos se realizan de lunes a sábados en el horario de 10 a.m. a 18 p.m.<br><br>
                                    La entrega por delivery a nivel local, para el caso de condominios, viviendas multifamiliares, edificios, almacenes o afines, se realizará en la puerta principal del acceso a los mismos. En el supuesto de evidenciarse inconvenientes durante la entrega del pedido como consecuencia de calles en construcción, restricciones de acceso por vallas de seguridad, restricciones por disposiciones legales, situaciones de peligro o afines; UTIL CENTER estará facultado a realizar la anulación del pedido y procederá con devolver el importe total de la compra.<br><br>

                                    En caso el pedido tenga un volumen o peso que exceda las capacidades habituales de nuestro sistema de reparto, estaremos cotizando una unidad apropiada a su pedido, y será inmediatamente comunicado a su correo electrónico.<br><br><br>
                                    <h3><b>Entregas:</b></h3>
                                    <br>
                                    Esta opción de entrega a domicilio en ámbito local (Viacha, el Alto y La Paz) sera en un plazo máximo de 36 horas, para lo cual deberá cumplir las siguientes condiciones:<br><br>
                                    <ul>
                                        <li>Realizar el pedido hasta las 5 pm, cualquier pedido ingresado con posterioridad se entenderá como recibido a las 9 am del día siguiente hábil. </li>
                                        <li>El plazo de 36 horas será contabilizado a partir de la confirmación de la compra y luego de haber validado el pago del pedido.</li>
                                        <li>La cobertura de entrega local es para los municipios de Viacha, El Alto y La Paz.</li>
                                        <li>Los pedidos que no sean locales tienen un lapso de envio de 48 horas.</li>
                                        <li>Los Pedidos se procesaran y entregaran de Lunes a Sábado (no incluye feriados) de 9 am a 8 pm.</li>
                                        <li>Si realizas el pedido el domingo o feriado, tu pedido se entregará en un máximo de 72 horas.</li>
                                    </ul>
                                    <br>
                                    Si el cliente no se encuentra en domicilio dentro del plazo de entrega de 24 horas, UTIL CENTER no será responsable del plazo de reprogramación ni cualquier otro concepto.
                                    <br><br><br>
                                    <h3><b>Envíos Interprovinciales e interdepartamentales: </b></h3>
                                    <br>
                                    Las condiciones de entrega de pedidos web en provincias y otros departamentos corresponden al siguiente detalle:<br><br>
                                    <ul>
                                        <li>La entrega se realizará en el plazo máximo de 72 horas, contadas a partir de generado y haber pagado el pedido web.</li>
                                        <li>La entrega de pedidos no locales aplican para todo el territorio boliviano, según el siguiente detalle:<br><br>
                                            <b>Precios de Envió:</b>
                                            Los precios de envió serán calculados según al monto final de pedido, además de la dirección de envió y/o entrega.
                                        </li>

                                        <br><br><br>
                                </span>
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