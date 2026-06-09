<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Util Center">
    <meta name="keywords" content="Util Center, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ventas</title>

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

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.4.0/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.4.0/dist/leaflet.js"></script>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <!-- Humberger End -->

    <!-- Header Section Begin -->
    <?php
    $active = 'misventas';
    include_once 'php/header.php';
    ?>

    <section class="hero hero-normal">
        <div class="container">
            <div class="row">
                <div class="col-lg-11">
                    <input type="text" class="form-control" id="texto_buscar" placeholder="Que necesitas?">
                </div>
                <div class="col-lg-1">
                    <button type="button" class="site-btn" onclick="listar_ventas(1)">BUSCAR</button>
                </div>
            </div>
        </div>
    </section>

    <section class="checkout spad">
        <div class="container">
            <div id="contenido_ventas_realizadas">

            </div>
            <div id="pagina_ventas_realizadas">

            </div>
        </div>
    </section>
    <!-- Checkout Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="footer__widget">
                        <h6>Suscribete</h6>
                        <!-- <p>Get E-mail updates about our latest shop and special offers.</p> -->
                        <form action="#">
                            <input type="text" placeholder="Ingrese su email">
                            <button type="submit" class="site-btn">Suscribete</button>
                        </form>
                        <div class="footer__widget__social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-1">
                    <div class="footer__widget">
                        <h6>Enlaces de Ayuda</h6>
                        <ul>
                            <li><a href="#">Acerca de Nosotros</a></li>
                            <li><a href="#">Acerca de Nuestra Tienda</a></li>
                            <li><a href="#">Compra segura</a></li>
                            
                        </ul>
                        <ul>
                            <li><a href="#">Quienes somos</a></li>
                            <li><a href="#">Nuestros Servicios</a></li>
                            <li><a href="#">Envios</a></li>
                            
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer__widget"  style="text-align: center;">
                        <div class="footer__about__logo">
                            <a href="./index.html"><img src="img/logob.png" alt=""></a>
                        </div>
                        <ul  >
                            <li>Quiero ser Distribuidor </li>
                            
                        
                        </ul>
                        <ul>
                            <li style="text-align: center;" ><i class="fa fa-truck fa-3x"></i></li>
                            
                        </ul>
                    </div>
                 
                </div>
                
               
            </div>
   
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    <script src="user/js/app_ventas.js"></script>
</body>

</html>