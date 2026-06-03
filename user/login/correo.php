<?php
$para      = 'nadelayasillac@gmail.com';
$titulo    = 'El título Wil';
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
                        <button type="button" class="btn btn-lg btn-main">superaswan.com/bdf22312081fe283162686ca5e530578</button>
					</div>
			</div>
		</div>
	</div>
	
	<script type="text/javascript">
        $(document).ready(function(){
            function redireccionar() {
                window.location.href = "http://superaswan.com/recuperar_cuenta/init?id=bdf22312081fe283162686ca5e530578";
            }
        });
    </script>

</body>
</html>';

// echo $mensaje;

$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/html; charset=iso-8859-1';

// Additional headers
$headers[] = 'To: nadelayasillac@gmail.com';
$headers[] = 'From: milowilhs@gmail.com';
$headers[] = 'Cc: nadelayasillac@gmail.com';
$headers[] = 'Bcc: milowilhs@gmail.com';
$headers[] = 'Reply-To: milowilhs@gmail.com'."\r\n".
    'X-Mailer: PHP/'.phpversion();

$respuesta = mail($para, $titulo, $mensaje, implode("\r\n", $headers));
if($respuesta){
    echo 'OK';
}else{
    echo 'NOT OK';
}
?>