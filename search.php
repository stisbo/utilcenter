<?php

include_once "conexion2.php";
// peticion tipo get con parametro s=cadena de busqueda
if(!isset($_GET['s'])){
  header("Location: index.php");
  die();
}
$buscar = $_GET['s'];
$parametros = explode(" ",$buscar);
$cad = array();
foreach($parametros as $p){
  $cad[] = "nombreComercial COLLATE Latin1_General_CI_AI LIKE '%$p%' OR nombreGenerico COLLATE Latin1_General_CI_AI LIKE '%$p%' OR palabrasClaves COLLATE Latin1_General_CI_AI LIKE '%$p%' ";
}
$buscarSQL = "(".implode(" OR ",$cad).")";
$sql = "SELECT TOP 16 * FROM tblProductos WHERE $buscarSQL AND conFoto like 'SI';";
$sentencia = $base_de_datos->query($sql);
$sentencia->execute();
$productos = $sentencia->fetchAll(PDO::FETCH_OBJ);


?>
<!DOCTYPE html>
<html lang="zxx">

<head>
  <meta charset="UTF-8">
  <meta name="description" content="Utilcenter">
  <meta name="keywords" content="Utilcenter, html, utiles, tecnologia, manualidades, bazar">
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
  <link rel="stylesheet" href="main/css/mystyle.css" type="text/css">
  <link rel="stylesheet" href="css/usuario.css" type="text/css">
  <link rel="stylesheet" href="css/megaMenu.css">
</head>

<body>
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
    <div class="col-lg-12 col-md-12 col-sm-12" id="imagenes_promocion">
      <div class="row">
        <?php
        $cantidad = count($productos);
        if($cantidad > 0){
          foreach($productos as $producto){
          ?>
          <div class="col-md-3 col-sm-12">
            <div class="banner__pic ofertafondo productoimagen">
              <div class="row">
                <div class="col-sm-12">
                  <a onclick="ver_detalle(<?=$producto->idProducto?>, <?=$producto->idLinea?>)">
                    <img class="img-responsive"
                      src="https://webinventario.com/producto/base_imagen/utilcenter/normal/1_<?=$producto->idProducto?>.jpg?t=<?=time()?>"
                      onerror="<?php echo 'this.src=\'https://webinventario.com/producto/base_imagen/utilcenter/normal/1_0.jpg\''; ?>"
                      alt="<?=$producto->nombreComercial?>" style="height:100%;"
                      title="<?=$producto->nombreComercial?>">
                  </a>
                </div>
              </div>
              <div class="row">
                <div class="col-sm-12 altura_texto">
                  <output><b><?=$producto->nombreComercial?></b></output><br>
                  <output> Bs. <?=number_format($producto->precioU1,2)?></output>
                </div>
              </div>
            </div>
          </div>
        <?php 
          } 
        }else{
        ?>
        <p style="text-align:center;margin-top:20px;">No hay resultados para su búsqueda</p>
        <?php }?>
      </div>
    </div>

    <div id="pagina_imagenes_promocion" class="espacio">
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.nice-select.min.js"></script>
  <script src="js/jquery-ui.min.js"></script>
  <script src="js/jquery.slicknav.js"></script>
  <script src="js/mixitup.min.js"></script>
  <script src="main/js/main-service.js"></script>
  <!-- <script src="main/js/prueba.js"></script> -->
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/main.js"></script>
  <script src="js/buscarGlobal.js"></script>

  <script src="js/megaMenu.js"></script>
  <script src="main/js/app.js"></script>
  <script src="js/close.js"></script>
  <!-- <script src="js/forceReload.js"></script> -->
</body>

</html>