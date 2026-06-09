<?php
session_start();
$categoria = strtolower($_SESSION['clasificacionCliente'] ?? '');
// $id_precio = $_SESSION['idPrecio'] ?? '1';
// $id_precio = $categoria == "mayorista" ? $id_precio : '1';
$id_precio = 1;
// echo "<div style='position:fixed; top:0; left:0;background-color: red;'>".$id_precio."------------------</div>";
$idTienda = "1";
if (isset($_SESSION["tienda_seleccionada"])) {
  $idTienda = $_SESSION["tienda_seleccionada"]["id"];
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_POST["id"])) {
    $idproducto = $_POST["id"];
  } else {
    $idproducto = "0";
  }
  $idLinea = '';
  if(isset($_POST['idLinea'])){
    $idLinea = '<input type="hidden" id="idLinea" value="'.$_POST['idLinea'].'">';
  }
  if (isset($_POST["pagina"])) {
    $paginaproducto = $_POST["pagina"];
  } else {
    $paginaproducto = "0";
  }
  if (isset($_POST["busca"])) {
    $buscaproducto = $_POST["busca"];
  } else {
    $buscaproducto = "";
  }
  if (isset($_POST["marca"])) {
    $marcaproducto = $_POST["marca"];
  } else {
    $marcaproducto = "0";
  }
  if (isset($_POST["categoria"])) {
    $categoriaproducto = intval($_POST["categoria"]);
  } else {
    $categoriaproducto = 0;
  }
} else {
  $idproducto = "0";
  $paginaproducto = "0";
  $buscaproducto = "";
  $marcaproducto = "0";
  $categoriaproducto = "0";
}
?>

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
  <meta name="description" content="UtilCenter">
  <meta name="keywords" content="UtilCenter, html, utiles, tecnologia, manualidades, bazar">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>UtilCenter</title>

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

  <link rel="stylesheet" href="details/css/mystyle.css" type="text/css">
  <link rel="stylesheet" href="alertify/css/alertify.min.css" type="text/css">
  <link rel="stylesheet" href="css/megaMenu.css">
  <style>
    .etiqueta-nuevo {
      position: absolute;
      top: 0;
      right: 0px;
      background: green;
      color: white;
      padding: 4px 8px 4px 5px;
      font-size: 20px;
      /* z-index: 100000; */
      clip-path: polygon(0% 0%, 82% 0%, 100% 50%, 82% 100%, 0% 100%);
      border-radius: 5px;
    }

    .etiqueta-oferta {
      position: absolute;
      top: 0;
      right: 0px;
      background: orange;
      color: white;
      padding: 4px 8px 4px 5px;
      font-size: 21px;
      /* z-index: 100000; */
      clip-path: polygon(0% 0%, 82% 0%, 100% 50%, 82% 100%, 0% 100%);
      border-radius: 5px;
    }
    .ajs-message.ajs-success.ajs-visible {
      color: white !important;
      text-align: center;
    }
    #muestra {
      position: relative; 
      margin: 1rem auto; 
      width: 100%; 
      height: 442px;
      background-color: #fff;
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      grid-template-rows: repeat(5, 1fr);
      grid-column-gap: 0px;
      grid-row-gap: 0px;
      /* overflow: hidden;  */
      /* box-shadow: 0 0 0 10px #a03271, 10px 10px 20px 8px rgba(0,0,0,.2);  */
    }
    #selectores {
      grid-area: 1 / 1 / 6 / 2;
      display: flex;
      flex-direction: column;
      position: absolute; 
      overflow-y: scroll;
      left: 0px; top: 0; 
      width: 75px; height: 440px; 
      font-size: 0; 
      /* overflow: hidden;  */
      background-color: #fff; 
      scrollbar-width: thin;
      scrollbar-color: #888 #eee;
      background-color: #efedec;
      border-radius: 5px;
    }
    #selectores::-webkit-scrollbar {
      width: 7px;
    }
    #selectores::-webkit-scrollbar-thumb {
      background-color: #888;
      border-radius: 5px;
    }
    #selectores::-webkit-scrollbar-thumb:hover {
      background-color: #555;
    }
    #selectores img{
      margin: none; 
      border: solid 3px transparent; 
      cursor: pointer; 
      filter: brightness(82%);
    }
    #visor {
      grid-area: 1 / 1 / 6 / 6;
      position: absolute; 
      font-size: 0; 
      left: 100px; top: 0; 
      width: 590px; height: 430px;
      max-width: calc(100% - 90px);
    }
    #visor:before {
      content: 'Sin imágenes';
      position: absolute;
      left: 0; right: 0; top: 48%;
      font-size: 1.7rem;
      color: #202020;
      text-align: center;
    }
    /* #visor{
      background-color: #fff;
    } */
    #visor img {
      width: 590px; height: 430px; 
      min-width: 100%;
      object-fit: fill;
      position: absolute; 
      top: 0; left: 0; 
    }
    p {
      font-weight: bold; 
    }
    .img-selector{
      border-radius: 7px;
      margin-left: 3px;
      margin-top:3px;
    }
    @media (max-width: 740px) {
      #visor{
        grid-area: 2 / 1 / 6 / 6;
        left: 0px;
        height: 360px;
        margin: 20px 40px;
      }
      #visor img {
        width: 100%;
        height: 335px;
        
      }
      #selectores{
        grid-area: 1 / 1 / 2 / 6;
        display: flex;
        flex-direction: row;
        height: 80px;
        margin: 0;
        width:100%;
        justify-content: center;
      }
      #selectores::-webkit-scrollbar {
        height: 6px;
      }
      .img-selector{
        margin: 0px;

      }
    }
  </style>
</head>

<body>
  <input type="hidden" id="versionamiento" value="<?php echo $version ?>">
  <input type="hidden" id="num_imagen" value="0">
  <input type="hidden" id="id_producto" value="<?php echo $idproducto ?>">
  <input type="hidden" id="marcaID" value="<?php echo $marcaproducto; ?>">
  <input type="hidden" id="idPrecio" value="<?php echo $id_precio; ?>">
  <input type="hidden" id="idTienda" value="<?php echo $idTienda; ?>">
  <?php echo $idLinea; ?>
  <!-- Page Preloder -->
  <div id="preloder">
    <div class="loader" id="idProducto" data-value="<?php echo $idproducto ?>"></div>
  </div>

  <!-- Humberger Begin -->
  <div class="humberger__menu__overlay"></div>
  <div class="humberger__menu__wrapper">
  </div>
  <!-- Humberger End -->

  <!-- Header Section Begin -->
  <?php
  include_once 'php/header.php';

  ?>
  <div class="container-fluid fluidproductos" style="margin-top:140px;">
    <div class="col-lg-12 col-md-12 col-sm-12">
      <div class="row rowdetails">
        <div class="col-lg-1 col-md-1 col-sm-1">
          <button type="button" class="btn btn-secondary"
            onclick="history.back();"><i
              class="fa fa-arrow-left colrin" aria-hidden="true"></i> Atras</button>
        </div>
        <div class="col-lg-10 col-md-10 col-sm-10">
          <div class="row">
            <div class="col-lg-6 col-md-6">
              <div class="row">
              <div id="muestra">
                <div id="selectores" >
                  
                </div>
                <div id="visor">
                  
                </div>
              </div>
              </div>
            </div>
            <div class="col-lg-1 col-md-1 ">
            </div>
            <div class="col-lg-5 col-md-5 detallesproduct" id="productodatos">
              <!-- <h5 id="nombreProducto">Nombre Item</h5> -->
              <h5 id="nombreProducto"></h5>
              <h6 id="descripcion"></h6>
              <p id="costoProducto">Bs. 00 </p>
              <p>Descuento 0 % </p>
              <div class="container-fluid ">
                <div class="row">
                  <div class="col-lg-5 col-md-5">
                    <div class="input-group">
                      <span class="input-group-prepend">
                        <button type="button" class="btn btn-outline-secondary btn-number" disabled="disabled"
                          data-type="minus" data-field="quant[<?php echo $idproducto ?>]">
                          <span class="fa fa-minus"></span>
                        </button>
                      </span>
                      <input type="text" name="quant[<?php echo $idproducto ?>]" class="form-control input-number"
                        value="1" min="1" max="100" style="text-align: center;">
                      <span class="input-group-append">
                        <button type="button" class="btn btn-outline-secondary btn-number" data-type="plus"
                          data-field="quant[<?php echo $idproducto ?>]">
                          <span class="fa fa-plus"></span>
                        </button>
                      </span>
                    </div>
                  </div>
                  <div class="col-lg-5 col-md-5">
                    <div class="container-fluid productocarrito">
                      <a href="#" type="button" class="btn site-btn btn-block"
                        data-value="<?php echo $idproducto ?>">Agregar <i class="fa fa-shopping-cart"
                          data-value="<?php echo $idproducto ?>"></i></a>
                    </div>
                  </div>
                </div>
              </div>
              <br>
              <h5>Detalles</h5>
              <p id="descripcion2"> </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<br><br> 
  <div class="container vermas" style="background-color:var(--main-color);border-radius:10px;">
    <h5 style="padding:10px;color:#fff;">Otras personas también llevaron</h5>
  </div>
  <div class="container marcasfondo">
    <div class="col-lg-12 col-md-12 col-sm-12" id="productos-similares">
    </div>
    <div class="row ">
        <div class="col-lg-3 col-md-3 col-sm-3">
            <div class="banner__pic ofertafondo">
            </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-3">
            <div class="banner__pic ofertafondo">
            </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-3">
            <div class="banner__pic ofertafondo">
            </div>
        </div>
    </div>
  </div>
  <br><br>

  <?php
  include_once 'php/footer.php';
  ?>
  <?php 
  // include_once './social_media_button.php';
  ?>
  <!-- Footer Section End -->

  <!-- Js Plugins -->
  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.nice-select.min.js"></script>
  <script src="js/jquery-ui.min.js"></script>
  <script src="js/jquery.slicknav.js"></script>
  <script src="js/mixitup.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/main.js"></script>
  <script src="cart/js/close.js"></script>

  <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>

  <script src="js/megaMenu.js"></script>
  <script src="details/js/shop-service.js"></script>
  <script src="details/js/app.js"></script>
  <script src="js/close.js"></script>
  <script src="js/forceReload.js"></script>
  <script src="alertify/alertify.min.js"></script>
  <script src="js/buscarGlobal.js"></script>

  <?php
  include('./checkout/php/modal_carrusel.php');
  ?>

</body>

</html>