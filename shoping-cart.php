<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
} else {
  $active = "cart";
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
  <meta name="description" content="Util Center">
  <meta name="keywords" content="Util Center, html">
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
  <link rel="stylesheet" href="css/megaMenu.css">

  <link rel="stylesheet" href="shop/css/mystyle.css" type="text/css">
  <style>
    #tabla-prod{
      overflow-x: scroll;
      scrollbar-width: thin;
      scrollbar-color: #888 #eee;
    }
    ::-webkit-scrollbar {
      height: 6px;
    }
    #tabla-prod::-webkit-scrollbar-thumb {
      background-color: #888;
      border-radius: 5px;
    }
    #tabla-prod::-webkit-scrollbar-thumb:hover {
      background-color: #555;
    }
    #tabla-prod::-webkit-scrollbar-track {
      background-color: #eee;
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

  <!-- Header Section Begin -->
  <?php
  include_once 'php/header.php';
  ?>
  <section class="shoping-cart spad cont-ajuste-menu">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <div class="row_personal">
            <div class="col-lg-12 col-md-12 col-sm-12">
              <h4 style="border-top:2px solid black;"> <i class="fa fa-shopping-cart"></i> Carrito de compras</h4>
              <br>
              <div id="tabla-prod" style="overflow-x:scroll;">
                <table class="table" style="min-width:605px;">
                  <thead style="text-align:center;">
                  <tr>
                    <th scope="col">Foto</th>
                    <th scope="col">Nombre del producto</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Cantidad</th>
                    <th scope="col">Total</th>
                    <th scope="col">Eliminar</th>
                  </tr>
                  </thead>
                  <tbody id="tablaCarrito">
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="shoping__checkout">
            <h5>Resumen</h5>
            <ul>
              <li>Subtotal <span id="subtotal" class="color-titulo">Bs. 0 </span></li>
              <li>Envio <span id="envio" class="color-titulo">Bs. 0</span></li>
              <li>Total <span id="total">Bs. 0</span></li>
            </ul>
            <div class="row">
              <div class="col-lg-6 separacion">
                <!-- <button class="btn btn-block primary-btn" id="efectuar_pago_disa" disabled>Pagar</button> -->
                <a href="checkout.php" id="efectuar_pago" class="primary-btn">Pagar</a>
              </div>

              <div class="col-lg-6 separacion">
                <a href="#" class="primary-btn" id="vaciarcarrito">Vaciar carrito</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
  include_once 'php/footer.php';
  ?>
  <!-- Footer Section End -->

  <!-- Js Plugins -->
  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.nice-select.min.js"></script>
  <script src="js/jquery-ui.min.js"></script>
  <script src="js/jquery.slicknav.js"></script>
  <script src="js/mixitup.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script type="text/javascript" language="javascript" src="js/sweetalert.min.js"></script>
  <script src="js/main.js"></script>
  <script src="js/buscarGlobal.js"></script>

  <script src="js/megaMenu.js"></script>
  <script src="cart/js/shop-service.js"></script>
  <script src="cart/js/app.js"></script>

  <script src="js/close.js"></script>
  <script src="js/forceReload.js"></script>

  <script>
    // Validar que el usuario esté logueado antes de permitir el pago
    $(document).ready(function() {
      $('#efectuar_pago').on('click', function(e) {
        e.preventDefault(); // Prevenir la redirección por defecto
        
        // Verificar si el usuario está logueado
        var id_cliente = localStorage.getItem('user_id_cliente');
        
        if (id_cliente == null || id_cliente == 0 || id_cliente == '0') {
          // Usuario NO está logueado - mostrar alerta
          swal({
            title: "Debe iniciar sesión",
            text: "Para poder realizar el pago, debe iniciar sesión en su cuenta.",
            icon: "warning",
            buttons: {
              cancel: {
                text: "Cancelar",
                value: null,
                visible: true,
                className: "",
                closeModal: true,
              },
              confirm: {
                text: "Ir al Login",
                value: true,
                visible: true,
                className: "",
                closeModal: true
              }
            }
          }).then((willLogin) => {
            if (willLogin) {
              // Redirigir al login
              window.location.href = './user/login/index.php';
            }
          });
        } else {
          // Usuario SÍ está logueado - permitir redirección
          window.location.href = './checkout.php';
        }
      });
    });
  </script>

</body>

</html>