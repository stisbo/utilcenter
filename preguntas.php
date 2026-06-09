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
    <meta name="keywords" content="Utilcenter, html, utiles, tecnologia, manualidades, bazar">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contactos</title>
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
    <link rel="stylesheet" href="css/preguntas.css" type="text/css">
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

    <div class="container divpreguntas cont-ajuste-menu">
        <h4>Preguntas Frecuentes</h4>
        <br>
        <div id="accordion">
            <div class="card espaciocard">
                <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                        <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <h5>¿Cómo Hacer Un Pedido?</h3>
                        </button>
                    </h5>
                </div>

                <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                    <div class="card-body">
                        <ol class="olaswan">
                            <li> Crea tu cuenta en <a href="https://superaswan.com" target="_blank">superaswan.com</a> </li>
                            <li> Una vez creada la cuenta, agrega productos al carrito de compras </li>
                            <li> Llena los campos para el envío, selecciona tu método de pago preferido y finaliza tu compra.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="card espaciocard">
                <div class="card-header" id="headingTwo">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <h5>¿Qué hago si tengo problemas con el envio o compra? </h3>
                        </button>
                    </h5>
                </div>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                    <div class="card-body">
                        En caso de situarte en una dirección remota no contemplada en nuestra área de cobertura, o tener problemas con finalizar la compra puedes ponerte en contacto al WhatsApp <a href="https://wa.me/59172525801" target="_blank"></a>, para procesar tu pedido.

                    </div>
                </div>
            </div>
            <div class="card espaciocard">
                <div class="card-header" id="headingThree">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <h5>¿Cuáles son los costos de envío?</h3>
                        </button>
                    </h5>
                </div>
                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                    <div class="card-body">
                        Los costos de envío, fluctúan en función al volumen de compra y la distancia en la cual debe ser entregado el pedido.
                        Los pedidos locales con un valor superior a 750 bs. Y pedidos al interior mayores a 1000 Bs. Tienen cobertura de entrega gratuita.
                        También se puede recoger el pedido en nuestras tiendas sin recargo alguno.
                        Para mayores referencias puede visitar nuestros <a href="envios.php">“políticas de envío”</a>.
                    </div>
                </div>
            </div>

            <div class="card espaciocard">
                <div class="card-header" id="headingOne">
                    <h5 class="mb-0">
                        <button class="btn btn-link" data-toggle="collapse" data-target="#collapse4" aria-expanded="true" aria-controls="collapseOne">
                            <h5>¿En qué tiempo recibiré mi pedido?</h3>
                        </button>
                    </h5>
                </div>

                <div id="collapse4" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                    <div class="card-body">
                        Todos los pedidos locales hechos antes de las 17:00 hrs, serán entregados en un lapso de 36 horas, siendo los pedidos efectuados los días sábado, entregados hasta en 48 horas.<br>
                        En caso de pedidos en los cuales la logística de envió repercuta demora, estos serán entregados en ciudades capitales hasta en 72 horas y ciudades intermedias en 96 horas.


                    </div>
                </div>
            </div>

            <div class="card espaciocard">
                <div class="card-header" id="headingTwo">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse5" aria-expanded="false" aria-controls="collapseTwo">
                            <h5>¿Cuáles son las formas de pago disponibles?</h3>
                        </button>
                    </h5>
                </div>
                <div id="collapse5" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                    <div class="card-body">
                        Entre las formas de pago aceptadas son:
                        <ul class="olaswan">
                            <!-- <li> Pago con tarjeta de débito o crédito </li> -->
                            <li> Pago con Código qr </li>
                            <li> Transferencia bancaria </li>
                            <li> Efectivo </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card espaciocard">
                <div class="card-header" id="headingThree">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse6" aria-expanded="false" aria-controls="collapseThree">
                            <h5>¿Entregan a todo el país?</h3>
                        </button>
                    </h5>
                </div>
                <div id="collapse6" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                    <div class="card-body">
                        Si, comprando en Util Center, podrás recibir tu pedido en cualquier del parte del país.
                    </div>
                </div>
            </div>

            <div class="card espaciocard">
                <div class="card-header" id="headingThree">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse7" aria-expanded="false" aria-controls="collapseThree">
                            <h5>¿Encuentro los mismos productos en el sitio web que en la tienda?</h3>
                        </button>
                    </h5>
                </div>
                <div id="collapse7" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                    <div class="card-body">
                        La mayoría de los productos que se publican en el sitio web de util center, se encuentran disponibles en las tiendas, previa confirmación de stock.
                    </div>
                </div>
            </div>

            <div class="card espaciocard">
                <div class="card-header" id="headingThree">
                    <h5 class="mb-0">
                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse8" aria-expanded="false" aria-controls="collapseThree">
                            <h5>¿Cómo hago para cambiar o devolver un producto? </h3>
                        </button>
                    </h5>
                </div>
                <div id="collapse8" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                    <div class="card-body">
                        Para devoluciones o cambios de productos adquiridos en el sitio web de util center, se deberá iniciar el proceso, reportando el inconveniente a nuestro servicio de atención al cliente suporte@utilcenter.com
                    </div>
                </div>
            </div>
            <br>
            <p><b>IMPORTANTE:</b> Todos los productos deberán ser devueltos en las mismas condiciones en que fueron recibidos sin uso alguno.
                        Los productos devueltos deberán entregarse junto a los embalajes originales y en perfecto estado de conservación, con los accesorios, manuales e instructivos del mismo. En el caso de productos recibidos por error, los embalajes deberán estar intactos, sin abrir.
                        Los reclamos por errores de facturación deberán efectuarse en forma expresa dentro de los 2 días hábiles de recibida la factura.

            </p>
        </div>
    </div>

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