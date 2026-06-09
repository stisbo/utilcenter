<?php
session_start();
include_once "conexion2.php";
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Credentials: true");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Max-Age: 1785000");
$method = $_SERVER['REQUEST_METHOD'];
if($method == "OPTIONS") {
    die();
}


    $sentencia_ver = $base_de_datos->query("SELECT * FROM tblVersion;");
    $contenido_ver = $sentencia_ver->fetchAll(PDO::FETCH_OBJ);
        if(sizeof($contenido_ver) == 0){
            $version = 0;
        }else{
            foreach ($contenido_ver as $row){
                $version = intval($row->version);
            }
        } 

        $time = time();


?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Util Center">
    <meta name="keywords" content="Util Center, html, Utiles, Tecnologia, Manualidades, Bazar">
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
    <link rel="stylesheet" href="main/css/mystyle.css" type="text/css">
    <link rel="stylesheet" href="css/megaMenu.css" >
    <script type="text/javascript" language="javascript" src="fontawesome/js/fontawesome.min.js"></script>
    <style>
        .carousel-item{
            cursor:pointer;
        }
    </style>
</head>

<body>

    <input type="hidden" id="versionamiento" value="<?php echo $version?>">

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
          
    
    <div class="container-fluid text-center" style="padding-left: 0px;padding-right: 0px; background-color: var(--grey);" id="contenedor_carrusel">
        <img class="img-responsive" src="./img/main-banner.png" style="object-fit: cover;object-position: center;object-view-box: inset(40px 0px 40px 0px);" >  
    </div>
    
    <br>
    <br>
    <br>

<br>
    <!-- OFERTAS: panel fijo + carrusel -->
    <div class="container ofertas-section">
        <div class="row no-gutters align-items-center">
            <!-- Columna izquierda: titulo + boton fijo -->
            <div class="col-12 col-sm-3 col-md-2 ofertas-lateral">
                <div class="ofertas-lateral-inner">
                    <h2 class="ofertas-titulo">Ofertas</h2>
                    <a onclick="lista_prodcutos_busqueda(2)" class="ofertas-btn-vermas">Ver más</a>
                </div>
            </div>
            <!-- Columna derecha: carrusel de productos -->
            <div class="col-12 col-sm-9 col-md-10 ofertas-carrusel-col">
                <div class="owl-carousel ofertas-productos-slider" id="imagenes_promocion">
                    <!-- Items cargados dinámicamente -->
                </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <!-- PRODUCTOS NUEVOS: panel fijo + carrusel -->
    <div class="container ofertas-section">
        <div class="row no-gutters align-items-center">
            <!-- Columna izquierda: titulo + boton fijo -->
            <div class="col-12 col-sm-3 col-md-2 ofertas-lateral">
                <div class="ofertas-lateral-inner">
                    <h2 class="ofertas-titulo">Nuevos</h2>
                    <a onclick="lista_prodcutos_busqueda(5)" class="ofertas-btn-vermas">Ver más</a>
                </div>
            </div>
            <!-- Columna derecha: carrusel de productos -->
            <div class="col-12 col-sm-9 col-md-10 ofertas-carrusel-col">
                <div class="owl-carousel ofertas-productos-slider" id="productos-nuevos">
                    <!-- Items cargados dinámicamente -->
                </div>
            </div>
        </div>
    </div>
    <br><br><br><br>


    <!-- MARCAS: carrusel izquierda + panel fijo derecha -->
    <div class="container ofertas-section">
        <div class="row no-gutters align-items-center">
            <!-- Columna izquierda: carrusel de marcas -->
            <div class="col-12 col-sm-9 col-md-10 ofertas-carrusel-col">
                <div class="owl-carousel ofertas-productos-slider" id="imagenes_promocion_marcas">
                    <!-- Items cargados dinámicamente -->
                </div>
            </div>
            <!-- Columna derecha: titulo + boton fijo -->
            <div class="col-12 col-sm-3 col-md-2 ofertas-lateral ofertas-lateral--right">
                <div class="ofertas-lateral-inner">
                    <h2 class="ofertas-titulo">Marcas</h2>
                    <a href="vermasmarcas.php" class="ofertas-btn-vermas">Ver más</a>
                </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>


    <!-- <div class="banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12" style="background-color: #FFFFFF;">
                
                    <div class="text-center">
                        <img class="img-responsive" src="https://webinventario.com/ecom_img/banner_principal/heading-bg-01.jpg<?php echo '?t='.$time;?>" alt="">
                    </div>
                </div>
            
               
            </div>
            <br>

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12" style="background-color: #FFFFFF;">
                
                    <div class="text-center">
                        <img class="img-responsive" src="https://webinventario.com/ecom_img/banner_principal/heading-bg-02.jpg<?php echo '?t='.$time;?>" alt="">
                    </div>
                </div>
            
               
            </div>
        </div>
    </div> -->
    <br><br><br>


    <?php
    include_once 'php/footer.php';
    ?>
    <?php 
    // include_once './social_media_button.php';
    ?>
    <!-- </footer> -->
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" ></script>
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
    <script src="js/modal_tiendas.js"></script>

    <script>
        $(document).ready(function () {
            listar_productos(6,0,1);
            listar_marcas(8,0,0);
            iniciar_carrusel();

            // Toggle expanded class for altura_texto
            $(document).on('click', '.altura_texto', function (e) {
                e.stopPropagation();
                // Close others
                $('.altura_texto').not(this).removeClass('expanded');
                $(this).toggleClass('expanded');
            });

            // Close when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.altura_texto').length) {
                    $('.altura_texto').removeClass('expanded');
                }
            });
        });
    </script>
</body>

</html>