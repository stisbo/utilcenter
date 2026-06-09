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
    <meta name="description" content="Util center">
    <meta name="keywords" content="Util center, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sucursales</title>
    <link rel="icon" type="image/png" href="user/login/images/icons/favicon.ico"/>
    <!-- Google Font -->
    <!-- <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet"> -->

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
        #map { 
            width: 100%;
            height: 400px;
            box-shadow: 5px 5px 5px #888;
        }
    </style>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.4.0/dist/leaflet.css" />
    
</head>

<body>
<input type="hidden" id="versionamiento" value="<?php echo $version?>">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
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
                        <h4>Nuestras Tiendas</h4>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="row espaciado">
                                <div class="col-sm-12 salto">
                                        <a class="contexto" style="color: #000000;" onclick="mapa_open('-16.53046643744904','-68.1904435157776')"><i class="fa fa-map-marker colrin" aria-hidden="true"></i><span> Sucursal PACAJES</span></a><br>
                                        <span>Direccion: Avenida F #882, Zona Pacajes Caluyo</span><br>
                                        <a class="contexto" style="color: #68478D;" href="https://www.google.com.bo/maps/place/16%C2%B031'49.6%22S+68%C2%B011'25.3%22W/@-16.5304382,-68.1925583,17z/data=!4m5!3m4!1s0x0:0x74bf5bec96ab6f31!8m2!3d-16.5304434!4d-68.1903696?hl=es" target="_blank"><i class="fa fa-map colrin-mo" aria-hidden="true"></i><span> MAPA </a><br>
                                        <span>Telefonos: 72525801</span><br>
                                        <span>Horarios: 9:00 - 20:30</span><br>
                                        <span>Email: ventas@superaswan.com</span><br>

                                </div>
                                <div class="col-sm-12 salto">
                                        <br><a class="contexto" style="color: #000000;" onclick="mapa_open('-16.507322905427877','-68.16170096397401')"><i class="fa fa-map-marker colrin" aria-hidden="true"></i><span> Sucursal CEJA</span></a><br>
                                        <span>Direccion: Calle Raul Salmon, entre calles 3 y 2, Galería ROMA, Zona 12 de Octubre</span><br>
                                        <a class="contexto" style="color: #68478D;" href="https://www.google.com.bo/maps/place/16%C2%B030'26.4%22S+68%C2%B009'42.2%22W/@-16.5073198,-68.1639107,17z/data=!3m1!4b1!4m5!3m4!1s0x0:0x57ed2fa5e66d53b0!8m2!3d-16.507325!4d-68.161722?hl=es" target="_blank"><i class="fa fa-map colrin-mo" aria-hidden="true"></i><span> MAPA </a><br>
                                        <span>Telefonos: 76777535</span><br>
                                        <span>Horarios: 9:00 - 20:30</span><br>
                                        <!-- <span>Email: ventas@superaswan.com</span><br> -->

                                </div>
                                <div class="col-sm-12 salto">
                                        <br><a class="contexto" style="color: #000000;" onclick="mapa_open('-16.4892576','-68.2010911')"><i class="fa fa-map-marker colrin" aria-hidden="true"></i><span> Sucursal RIO SECO</span></a><br>
                                        <span>Avenida Manuel Belgrano #248, Zona Villa Esperanza </span><br>
                                        <a class="contexto" style="color: #68478D;" href="https://www.google.com/maps/place/16%C2%B029'21.3%22S+68%C2%B012'03.9%22W/@-16.4894055,-68.2014881,19z/data=!4m5!3m4!1s0x0:0x24afda202ed6d5b8!8m2!3d-16.4892576!4d-68.2010911" target="_blank"><i class="fa fa-map colrin-mo" aria-hidden="true"></i><span> MAPA </a><br>
                                        <span>Telefonos: 69740844</span><br>
                                        <span>Horarios: 8:30 - 20:00</span><br>
                                        <!-- <span>Email: ventas@superaswan.com</span><br> -->
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row" id="mapa_ubicacion_cliente">
                                <div class="col-sm-12">
                                    <div class="row">
                                        <output class="titulo-output"> MAPA</output>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div id="map"></div>
                                        </div>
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
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" ></script> -->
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
    <script type="text/javascript" language="javascript" src="https://unpkg.com/leaflet@1.4.0/dist/leaflet.js"></script>
    <script>
        $(document).ready(function () {
            var latitud = '-16.53046643744904';
            var longitud = '-68.1904435157776';
            console.log('Encontrar buscando: ',latitud,longitud);
            var map = L.map('map').setView([latitud, longitud], 16);
            L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18
            }).addTo(map);
            L.control.scale().addTo(map);
            L.marker([latitud, longitud],{draggable: true}).addTo(map).on('move',function (event) {
                console.log("ENTRNADO AQUI ?",this.getLatLng().lat)
                $('#latitud').val(this.getLatLng().lat)
                $('#longitud').val(this.getLatLng().lng)
                console.log("INPUT Latitud VALOR : ",latitud)
            })
        });
    </script>
</body>

</html>