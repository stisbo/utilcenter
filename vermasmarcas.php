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
    <title>Ver mas</title>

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
    <link rel="stylesheet" href="main/css/mystyle.css?v=<?php echo $version?>" type="text/css">
    <link rel="stylesheet" href="css/usuario.css" type="text/css">
    <link rel="stylesheet" href="css/megaMenu.css">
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

<br>
  
    <div class="container marcasfondo cont-ajuste-menu">
        <div class="col-lg-12 col-md-12 col-sm-12" id="imagenes_promocion_marcas">
        </div>
        <div id="pagina_imagenes_promocion_marca" class="espacio">
        </div>
    </div>
    <br>
    <br>
    <br>

    <!-- Footer Section Begin -->
    <!-- <footer class="footer spad"> -->
    <?php
        include_once 'php/footer.php';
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
    <script src="main/js/main-service.js"></script>
    <!-- <script src="main/js/prueba.js"></script> -->
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js?v=<?php echo $version?>"></script>
    <script src="js/buscarGlobal.js"></script>

    <script src="js/megaMenu.js"></script>
    <script src="main/js/app.js"></script>
    <script src="js/close.js"></script>
    <script src="js/forceReload.js"></script>
    <script>
        $(document).ready(function () {
            listar_marcas(12,1,1);
        });
    </script>
</body>

</html>