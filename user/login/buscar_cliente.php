     
<?php
    include_once "../../conexion2.php";
    $email = "";
     $sms = '';
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    // pude copiar solamente estos archivos a su proyecto
    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';

    // se crea una instancia, con TRUE se habilitan las excepciones

    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
        $emailmd5 = md5($email);
    }

    $sentencia_buscar = $base_de_datos->query("SELECT * FROM tblClientes WHERE email LIKE '$email';");
    $contenido_buscar = $sentencia_buscar ->fetchAll(PDO::FETCH_OBJ);

    if(sizeof($contenido_buscar ) == 1){

            $para      = $email;
            $titulo    = 'SUPERASWAN';
            $mensaje   = '<!DOCTYPE html>
            <html lang="en">
            <head>
                <title>Inicio de Sesi&oacute;n</title>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <link rel="icon" type="image/png" href="http://superaswan.com/images/icons/favicon.ico"/>
                <link rel="stylesheet" type="text/css" href="http://superaswan.com/user/login/vendor/bootstrap/css/bootstrap.min.css">
                <link rel="stylesheet" type="text/css" href="http://superaswan.com/user/login/vendor/animate/animate.css">
                <link rel="stylesheet" type="text/css" href="http://superaswan.com/user/login/vendor/css-hamburgers/hamburgers.min.css">
                <link rel="stylesheet" type="text/css" href="http://superaswan.com/user/login/vendor/animsition/css/animsition.min.css">
                <link rel="stylesheet" type="text/css" href="http://superaswan.com/user/login/vendor/select2/select2.min.css">
                <link rel="stylesheet" type="text/css" href="http://superaswan.com/user/login/vendor/daterangepicker/daterangepicker.css">
                <style>
                    .limiter {
                        width: 100%;
                        margin: 0 auto;
                    }
                    
                    .container-login100 {
                        width: 100%;  
                        min-height: 100vh;
                        display: -webkit-box;
                        display: -webkit-flex;
                        display: -moz-box;
                        display: -ms-flexbox;
                        display: flex;
                        flex-wrap: wrap;
                        justify-content: center;
                        align-items: center;
                        padding: 15px;
                        background: #f2f2f2;  
                    }
                    
                    .wrap-login100 {
                        width: 750px;
                        height: 300px;
                        background: #FCE300;
                        border-radius: 10px;
                        overflow: hidden;
                        padding: 45px 30px 33px 30px;
                        text-align: center;
                        box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -moz-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -webkit-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -o-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -ms-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                    }
                    
                    .wrap-login100-registro {
                        width: 750px;
                        background: #FCE300;
                        border-radius: 10px;
                        overflow: hidden;
                        padding: 77px 55px 33px 55px;
                    
                        box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -moz-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -webkit-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -o-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                        -ms-box-shadow: 0 5px 10px 0px rgba(0, 0, 0, 0.1);
                    }
                    
                    
                    /*------------------------------------------------------------------
                    [ Form ]*/
                    
                    .login100-form {
                        width: 100%;
                    }
                    
                    .login100-form-title {
                        display: block;
                        font-family: Poppins-Bold;
                        font-size: 30px;
                        color: #333333;
                        line-height: 1.2;
                        text-align: center;
                    }
                    .login100-form-title i {
                        font-size: 60px;
                    }
                    
                    /*------------------------------------------------------------------
                    [ Input ]*/
                    
                    .wrap-input100 {
                        width: 100%;
                        position: relative;
                        border-bottom: 2px solid #adadad;
                        margin-bottom: 37px;
                        text-align: center;
                    }
                    
                    .input100 {
                        font-family: Poppins-Regular;
                        font-size: 15px;
                        color: #555555;
                        line-height: 1.2;
                    
                        display: block;
                        width: 100%;
                        height: 45px;
                        background: transparent;
                        padding: 0 5px;
                    }
                    
                    /*---------------------------------------------*/ 
                    .focus-input100 {
                        position: absolute;
                        display: block;
                        font-size: 20px;
                        font-weight: bold;
                        width: 100%;
                        height: 100%;
                        top: 0;
                        left: 0;
                        pointer-events: none;
                    }
                    
                    .focus-input100::before {
                        content: "";
                        display: block;
                        position: absolute;
                        bottom: -2px;
                        left: 0;
                        width: 0;
                        height: 2px;
                    
                        -webkit-transition: all 0.4s;
                        -o-transition: all 0.4s;
                        -moz-transition: all 0.4s;
                        transition: all 0.4s;
                    
                        background: #6a7dfe;
                        background: -webkit-linear-gradient(left, #21d4fd, #b721ff);
                        background: -o-linear-gradient(left, #21d4fd, #b721ff);
                        background: -moz-linear-gradient(left, #21d4fd, #b721ff);
                        background: linear-gradient(left, #21d4fd, #b721ff);
                    }
                    
                    .focus-input100::after {
                        font-family: Poppins-Regular;
                        font-size: 15px;
                        color: #999999;
                        line-height: 1.2;
                    
                        content: attr(data-placeholder);
                        display: block;
                        width: 100%;
                        position: absolute;
                        top: 16px;
                        left: 0px;
                        padding-left: 5px;
                    
                        -webkit-transition: all 0.4s;
                        -o-transition: all 0.4s;
                        -moz-transition: all 0.4s;
                        transition: all 0.4s;
                    }
                    
                    .input100:focus + .focus-input100::after {
                        top: -15px;
                    }
                    
                    .input100:focus + .focus-input100::before {
                        width: 100%;
                    }
                    
                    .has-val.input100 + .focus-input100::after {
                        top: -15px;
                    }
                    
                    .has-val.input100 + .focus-input100::before {
                        width: 100%;
                    }
                
                    .site-btn {
                        font-size: 20px;
                        color: #68478D;
                        font-weight: 800;
                        text-transform: uppercase;
                        display: inline-block;
                        padding: 13px 30px 12px;
                        background: #FCE300;
                        border: #FCE30F solid 2px;
                        border-radius: 3px;
                    }

                    .btn{display:inline-block;font-weight:400;color:#212529;text-align:center;vertical-align:middle;cursor:pointer;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;background-color:transparent;border:1px solid transparent;padding:.375rem .75rem;font-size:1rem;line-height:1.5;border-radius:.25rem;transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.btn{transition:none}}
                    .btn:hover{color:#212529;text-decoration:none}

                    .btn-lg{padding:.5rem 1rem;font-size:1.25rem;line-height:1.5;border-radius:.3rem}

                    .btn-main{
                        color:#fff;
                        background-color:#68478D;;
                        border-color:#68478D;;
                    }
                    .btn-main:hover{
                        color:#fff;
                        background-color:#895EB8;
                        border-color:#9767CB;
                    }
                </style>
            </head>
            <body>
                <div class="limiter">
                    <div class="container-login100">
                        <div class="wrap-login100">
                                <span class="site-btn">
                                    Bienvenido, inicio de recuperaci&oacute;n de cuenta
                                </span>
                                <br>
                                <span class="login100-form-title p-b-48">
                                    <a href="http://superaswan.com"><img src="http://superaswan.com/img/logob.png" alt="" width="109" height="35"></a>
                                </span>
                                <br>
                                <div class="wrap-input100 validate-input">
                                    <span class="focus-input100">LINK para iniciar</span>
                                    <br>
                                    <br>
                                    <a type="button" class="btn btn-lg btn-main" style="color: #FFFFFF;" href="http://superaswan.com/user/login/recuperar_cuenta.php?ide='.$emailmd5.'">Confirmando Cuenta, restablecer contrase&ntilde;a</a>
                                </div>
                        </div>
                    </div>
                </div>
            </body>
            </html>';

            // echo $mensaje;

            // $headers[] = 'MIME-Version: 1.0';
            // $headers[] = 'Content-type: text/html; charset=iso-8859-1';

            // // Additional headers
            // $headers[] = 'To: '.$email;
            // $headers[] = 'From: milowilhs@gmail.com';
            // $headers[] = 'Cc: '.$email;
            // $headers[] = 'Bcc: milowilhs@gmail.com';
            // $headers[] = 'Reply-To: milowilhs@gmail.com'."\r\n".
            //     'X-Mailer: PHP/'.phpversion();

            // $respuesta = mail($para, $titulo, $mensaje, implode("\r\n", $headers));

            $mail = new PHPMailer(true);

            try {
                // Configuraciones de servidor
                $mail->SMTPDebug = 0;                      // Con 0 se deshabilita la depuracion del envio
                $mail->isSMTP();                                         // Se enviara el correo utilizando SMTP
                // $mail->Host       = 'smtp.gmail.com';                     // Se configura el servidor
                // $mail->Host       = 'webmail.superaswan.com';                     // Se configura el servidor SMTP del cual se enviara el correo
                $mail->Host       = 'mail.superaswan.com';                     // Se configura el servidor SMTP del cual se enviara el correo
                $mail->SMTPAuth   = true;                                   // Se habilita la autentificacion SMTP

                // $mail->SMTPSecure = 'none';
                // $mail->Port       = 2525;

                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;


                $mail->Username   = 'info@superaswan.com';                     //nombre de usuario SMTP (correo de donde se enviara)
                $mail->Password   = 'ASWAN123---';                               //password SMTP (password de la cuenta)


                // $mail->SMTPDebug = 2; 
                // $mail->Debugoutput = 'html';
                $mail->setFrom('info@superaswan.com', 'Util Center');    //correo de donde se envira el correo
                $mail->addAddress($email, $titulo);    //correo a donde se enviara el correo, el nombre es opcional
                                                                                //tambien se puede enviar a otros correos a la vez
                //Attachments - para los archivos adjuntos
                // $mail->addAttachment('/var/tmp/file.tar.gz');         //anadir archivos
                // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //el nombre es opcional
            
                //Para el contenido del correo
                $mail->isHTML(true);                                  //configurar el formato del correo para HTML
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
                $mail->Subject = 'Recuperar cuenta';
                $mail->Body    = $mensaje;
            
                $mail->send();
                $val = 1; $sms = 'Enviado correctamente';
            } catch (Exception $e) {
                $val = 10; $sms = "El mensaje no puede ser enviado. Error Mailer: {$mail->ErrorInfo}";
            }

    }else{
        $val = 0;
    }

    echo json_encode(array('confirma'=>$val,'email'=>$email,'sms'=>$sms),true);
?>  
                