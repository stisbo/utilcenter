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
    <meta name="description" content="Util Center">
    <meta name="keywords" content="Util Center, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Terminos y Condiciones</title>
    <link rel="icon" type="image/png" href="user/login/images/icons/favicon.ico"/>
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

    <section class="checkout spad cont-ajuste-menu">
        <div class="col-lg-12">
            <div class="row" style="margin-right:0px;">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="checkout__form">
                        <h4>Terminos y Condiciones</h4>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="contexto espaciado">
                                <span class="contexto">Este contenido indica cómo serán utilizados y protegidos tus datos personales por UTIL CENTER S.R.L. al suministrar información personal, cuando navegues por este sitio web, tú estarás aceptando automáticamente las reglas de uso, protección y seguridad que aquí se mencionan.<p> </span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">1. Seguridad y Protección de tus Datos Personales <p> La seguridad de tus datos personales son una prioridad para UTIL CENTER S.R.L. Este sitio web pretende ofrecer el más alto nivel de seguridad. <p> En la práctica, puedes reconocer que la transacción que estás realizando está protegida por un servidor seguro cuando en tu navegador aparece una llave o un candado cerrado en la parte izquierda. <p> demás, en nuestra tienda virtual, tú podrás verificar que está presente el certificado de seguridad que contamos. </span>                              
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">2. Tu Privacidad <p> UTIL CENTER respeta tu privacidad. Toda información que nos sea proporcionada será tratada con cuidado manteniendo su integridad conforme a las disposiciones legales aplicables del Estado Plurinacional del Bolivia.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">3.¿Cómo es obtenida tu información? <p> UTIL CENTER respeta tu privacidad. Toda información que nos sea proporcionada será tratada con cuidado manteniendo su integridad conforme a las disposiciones legales aplicables del Estado Plurinacional del Bolivia.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">4. Comercialización de productos a través del Sitio Web <p> A través del Sitio Web, el usuario podrá adquirir cualquiera de los productos ofrecidos por UTIL CENTER, en caso de que el Usuario así lo desee, podrá ingresar su e-mail en el Sitio Web a fin de recibir mensajes publicitarios, promociones y/o descuentos sobre los productos disponibles en UTIL CENTER.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">5. Derechos de Propiedad Intelectual sobre el Sitio Web <p> El contenido y diseño del Sitio Web como programa de cómputo son derechos reservados y propiedad de UTIL CENTER S.R.L. <p> Todos los derechos sobre el Sitio Web como programa de cómputo, herramientas y su contenido, incluidos guiones, personajes, gráficos u otros análogos, se encuentran protegidos por las leyes bolivianas e internacionales, por lo que queda prohibida la copia, reproducción, adaptación, modificación, distribución o comercialización, total o parcial, por cualquier medio y forma, sin la previa autorización por escrito de UTIL CENTER S.R.L. Incluso la reproducción sin fines de lucro del Sitio Web requerirá ser del conocimiento de UTIL CENTER S.R.L. <p> El Usuario no adquiere ningún derecho de propiedad intelectual sobre el Sitio Web y acepta que el uso de este no será considerado como una autorización o licencia para explotar de manera independiente los servicios y sus contenidos con fines distintos a los que se contemplan en los presentes Términos y Condiciones.<p> De igual forma, queda prohibida, total o parcialmente, la traducción, adaptación, arreglo o cualquier otra modificación a cualquier programa resultante del original. UTIL CENTER S.R.L. tendrá todos los derechos morales y patrimoniales de cualquier programa derivado del Sitio Web. <p> UTIL CENTER prohíbe al Usuario utilizar dispositivos, software o cualquier otro medio tendiente a interferir tanto en las actividades y/o servicios del Sitio Web o en las bases de datos y/o información que se contenga en la misma. Asimismo, queda prohibida cualquier técnica de desembalaje, compilación o aplicación de alguna técnica de ingeniería inversa o decodificación del Sitio Web.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">6. Registro del usuario o cliente<p> Para que puedas adquirir productos en nuestro sitio web deberás registrarte como cliente creando tu usuario, aceptando estos Términos de Uso. <p> Otra opción si lo deseas, podrás comprar sin registra (Solo se preguntaran datos acerca del nombre y dirección del beneficiario).</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">7. Clave Secreta (Para Registrados)<p> El usuario elegirá, una vez registrado, un correo electrónico, nombre y contraseña que le permitirá el acceso personalizado, confidencial y seguro. El usuario tendrá la posibilidad de cambiar la clave de acceso, para lo cual deberá sujetarse al procedimiento establecido en el sitio respectivo. El usuario asume totalmente la responsabilidad por el mantenimiento de la confidencialidad de su clave secreta registrada en este sitio web, la cual le permite efectuar compras, solicitar servicios y obtener información. Dicha clave es de uso personal y su entrega a terceros, no involucra responsabilidad de UTIL CENTER en caso de mala utilización.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto">8. ¿Cómo utilizamos tu información?<p> UTIL CENTER utilizará la información para:<p> El propósito específico para el cual tú la has suministrado. Conocer gustos, preferencias y características de nuestro mercado.<p> Cuando suministres datos personales, tú estarás automáticamente autorizando a UTIL CENTER a usar tus datos personales de conformidad con nuestros términos y condiciones.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto"> 9. Recomendaciones generales sobre la protección de tu privacidad<p> Te recomendamos que, al momento de abandonar nuestro sitio web, termines tu sesión de cliente registrado y cierres la ventana de tu navegador, de modo que terceras personas no puedan tener acceso a tus datos personales, especialmente cuando utilices computadores públicos o éstos sean compartidos. Tibo.bo no será responsable si tú haces caso omiso de estas recomendaciones, ni por cualquier daño causado por tal negligencia.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto"> 10. Leyes Aplicables y Jurisdicción<p> El Usuario reconoce que todas las interacciones que realice a través del Sitio Web, se regirán por las leyes y jurisdicción de los tribunales de la ciudad de EL ALTO, renunciando expresamente a cualquier otro fuero que pudiese ser competente.<p> Nos reservamos el derecho a realizar cambios en cualquier momento en nuestro sitio Web, así como en estos términos y condiciones.</span>
                            </div>
                            <div class="contexto espaciado">
                                <span class="contexto"><p><p> UTIL CENTER S.R.L.<p> Avenida F, #882, Zona Pacajes Caluyo <p> El Alto - Bolivia <P> Email: info@superaswan.com <p> Al utilizar esta página, das tu consentimiento a los términos y condiciones indicada arriba.</span>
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
    

</body>

</html>