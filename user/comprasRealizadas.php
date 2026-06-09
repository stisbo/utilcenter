<?php
    include_once "../conexion2.php";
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
    <meta name="keywords" content="Util center, html, utiles, tecnologia, manualidades, bazar">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mis Compras</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="../css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="../css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="../css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="../css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="../css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="../css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="../css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="../css/style.css" type="text/css">
    <link rel="stylesheet" href="../css/usuario.css" type="text/css">
    <link rel="stylesheet" href="../css/megaMenu.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.4.0/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.4.0/dist/leaflet.js"></script>
</head>

<body>
    <input type="hidden" id="versionamiento" value="<?php echo $version?>">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <?php
        $active = 'misCompras';
        include_once '../php/header_usuario.php';
    ?>
    <br><br>
    <section class="hero hero-normal cont-ajuste-menu">
        <div class="container">
            <div class="row">
                <div class="col-lg-11">
                    <input type="text" class="form-control" id="texto_buscar" placeholder="&#191;Qu&eacute; necesitas?">
                </div>
                <div class="col-lg-1">
                    <button type="button" class="site-btn" onclick="listar_ventas(1)">BUSCAR</button>
                </div>
            </div>
        </div>
    </section>

    <section class="checkout spad">
        <div class="row_personal">
            <div class="container-fluid">
                <div id="contenido_ventas_realizadas">

                </div>
                <div id="pagina_ventas_realizadas" class="espacio">

                </div>
            </div>
        </div>
    </section>
    <!-- Checkout Section End -->

    <!-- Footer Section Begin -->
    <?php
        include('../php/footer-usuario.php');
    ?>
    <!-- Footer Section End -->
    <?php
        include('./php/modal_qr_confirmacion.php');
        include('./php/modal_anular.php');
        include('./php/modal_voucher.php');
    ?>
    <!-- Js Plugins -->
    <script src="../js/jquery-3.3.1.min.js"></script>

    <script src="../boostrap4/js/bootstrap.bundle.min.js"></script>

    <script src="../js/jquery.nice-select.min.js"></script>
    <script src="../js/jquery-ui.min.js"></script>
    <script src="../js/jquery.slicknav.js"></script>
    <script src="../js/mixitup.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/main.js"></script>
    <script type="text/javascript" language="javascript" src="../js/sweetalert.min.js"></script>
    <script src="./js/app_ventas.js"></script>
    <script src="./js/app_perfil.js"></script>
    <script src="./js/panel_close.js"></script>
    <script src="../js/forceReload.js"></script>
    <script>
        $(document).ready(() =>{
            var nombre_cliente = localStorage.getItem("user_cliente");
            console.log('CARGADO', nombre_cliente)
            if(nombre_cliente != ''){
                $("#inicio_sesion_texto").html(nombre_cliente);
                $("#inicio_sesion_texto").attr('href', './perfil.php');
            }
        })
        function redirect(url){
            window.location.href = `${url}.php`;
        }
    </script>
</body>

</html>