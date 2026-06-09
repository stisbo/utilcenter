<?php
include_once "../conexion2.php";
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
    <meta name="description" content="Util center">
    <meta name="keywords" content="Util center, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mi perfil</title>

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
    <!-- <script src="../js/md5.min.js"></script> -->
    <style>
        /* .header__logo .btn.menu-btn {
            display: none;
        }
        @media screen and (max-width: 980px){
            .header__logo .btn.menu-btn {
                display: block;
            }
        } */
    </style>
</head>

<body>
    <input type="hidden" id="versionamiento" value="<?php echo $version ?>">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <?php
    // session_start();
    $active = 'miperfil';
    include_once '../php/header_usuario.php';
    ?>



    <section class="checkout spad cont-ajuste-menu">
        <div class="container">
            <div class="row">
                <div class="col-lg-11">
                    <label class="control-label titulos">Mi informaci&oacute;n personal </label>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <form id="informacion_cliente">
                <div class="row espaciado">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-8 cliente_data">

                        <div class="row" id="avisos_dato_cliente">

                        </div>
                        <div class="row espaciado">
                            <input type="hidden" id="id_user_cliente" name="id_user_cliente" value="">
                            <div class="col-sm-6">
                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Nombres*</label>
                                    <input class="form-control" type="text" name="nombres" id="nombres" value="" placeholder="Nombres" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                                </div>

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Apellido Materno</label>
                                    <input class="form-control" type="text" name="materno" id="materno" placeholder="Apellido Materno" onkeyup="javascript:this.value=this.value.toUpperCase();">
                                </div>

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Raz&oacute;n social</label>
                                    <input class="form-control" type="text" name="razon" id="razon" placeholder="Raz&oacute;n social" onkeyup="javascript:this.value=this.value.toUpperCase();">
                                </div>

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Usuario*</label>
                                    <input class="form-control" type="text" name="usuario" id="usuario" placeholder="Usuario" required>
                                </div>

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Tel&eacute;fono / Celular</label>
                                    <input class="form-control" type="phone" name="phone" id="phone" placeholder="Tel&eacute;fono / Celular">
                                </div>

                            </div>

                            <div class="col-sm-6">
                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Apellido Paterno*</label>
                                    <input class="form-control" type="text" name="paterno" id="paterno" placeholder="Apellido Paterno" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                                </div>

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">CI</label>
                                    <div class="row">
                                        <div class="col-sm-9">
                                            <input class="form-control" type="number" name="cedula" id="cedula" placeholder="CI">
                                        </div>
                                        <div class="col-sm-3">
                                            <input class="form-control" type="text" name="complemento" id="complemento" placeholder="Compl.">
                                        </div>
                                    </div>
                                </div>

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">NIT</label>
                                    <input class="form-control" type="number" name="nit" id="nit" placeholder="NIT">
                                </div>

                                <!-- <div class="campos" data-validate="Enter password">
                                        <label class="subtitulos control-label col-sm-10">Contrase&ntilde;a*</label>			
                                        <input class="form-control" type="password" name="pass" id="pass" placeholder="Contrase&ntilde;a" required>
                                    </div> -->

                                <div class="campos">
                                    <label class="subtitulos control-label col-sm-10">Correo Electr&oacute;nico*</label>
                                    <input class="form-control" type="email" name="email" id="email" placeholder="Correo Electr&oacute;nico" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row espaciado">
                    <input type="hidden" name="latitud" maxlength="15" id="inputLatitud">
                    <input type="hidden" name="longitud" maxlength="15" id="inputLongitud">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-8 cliente_data">
                        <div class="row">
                            <div class="col-sm-12 campos">
                                <label class="subtitulos control-label col-sm-10">Direcci&oacute;n de Envio</label>
                                <input class="form-control" type="text" name="direccion" id="direccion" placeholder="Direcci&oacute;n" ;>
                            </div>
                        </div>
                        <div class="row espaciado">
                            <div class="col-sm-12" id="map"></div>
                        </div>
                    </div>
                </div>
        </div>
        <div class="row espaciado" style="width:100%">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 text-center">
                <button type="submit" class="btn btn-lg site-btn" id="save_cliente"> Guardar</button>
                <!-- <button type="button" class=" botonfondo" onclick="cambiar_contrasena($('#email').val())"> Cambiar contraseña</button> -->
                <button type="button" class="btn botonfondo" data-toggle="modal" data-target="#modal_contrasena"> Cambiar contraseña</button>
                <button type="button" class="btn botonfondo" id="btn_ubicacion"> Mi ubicación</button>
            </div>
        </div>
        </div>
        </form>
        </div>
    </section>
    <!-- Checkout Section End -->

    <!-- Modal -->
    <div class="modal fade" id="modal_contrasena" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #FCE300;">
                    <h5 class="modal-title" id="exampleModalLabel"><b>Cambiar contraseña</b></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- Formulario -->
                <form id="form_contrasena">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="subtitulos control-label" for="contrasena_actual">Contraseña actual*</label>
                            <input type="password" class="form-control" id="contrasena_actual" placeholder="Escriba su contraseña actual" required>
                        </div>
                        <div class="form-group">
                            <label class="subtitulos control-label" for="contrasena_nueva">Nueva contraseña*</label>
                            <input type="password" class="form-control" id="contrasena_nueva" placeholder="Escriba su contraseña nueva" required>
                        </div>
                        <div class="form-group">
                            <label class="subtitulos control-label" for="contrasena_confirmar">Confirmar contraseña*</label>
                            <input type="password" class="form-control" id="contrasena_confirmar" placeholder="Confirme su contraseña nueva" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger botonfondo" style="background: red !important;" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn botonfondo">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Footer Section Begin -->
    <?php
    include('../php/footer-usuario.php');
    ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/jquery.nice-select.min.js"></script>
    <script src="../js/jquery-ui.min.js"></script>
    <script src="../js/jquery.slicknav.js"></script>
    <script src="../js/mixitup.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/main.js"></script>
    <script type="text/javascript" language="javascript" src="../js/sweetalert.min.js"></script>
    <script src="../js/md5.min.js"></script>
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