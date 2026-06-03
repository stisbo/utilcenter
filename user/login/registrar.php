<!DOCTYPE html>
<html lang="en">
<head>
	<title>Inicio de Sesi&oacute;n</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
	<link rel="stylesheet" href="../../css/usuario.css" type="text/css">
	<link rel="stylesheet" href="../../alertify/css/alertify.min.css" type="text/css">
</head>
<body>
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100-registro">
				<form class="login100-form validate-form">
					<span class="login100-form-title p-b-26">
						Registro de usuario
					</span>
					<span class="login100-form-title p-b-48">
						<a href="./index.php"><img src="../../img/logob.png" alt="" width="109" height="35"></a>
					</span>

					<!-- <div class="wrap-input100 validate-input" style="visibility: hidden;">
						<input class="input100" type="hidden" name="nombre" id="nombre" >
						<span class="focus-input100" data-placeholder="Nombre"></span>
					</div> -->

					<div class="wrap-input100 validate-input" data-validate="Correo electr&oacute;nico requerida">
						<input class="input100" type="text" name="email" id="email">
						<span class="focus-input100" data-placeholder="Correo Electr&oacute;nico"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Contrase&ntilde;a requerida (min 6 caracteres)">
						<span class="btn-show-pass">
							<i class="zmdi zmdi-eye"></i>
						</span>
						<input class="input100" type="password" name="pass" id="pass">
						<span class="focus-input100" data-placeholder="Contrase&ntilde;a"></span>
					</div>

					<div id="respuesta_server"></div>
					<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn btn-main">
								Registrar
							</button>
						</div>
					</div>

					<div class="text-center p-t-115">
						<a class="txt2" style="font-size: large;" href="../../index.php">
							Volver
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	
<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>
	<script src="js/app.js"></script>
	<script src="../../alertify/alertify.min.js"></script>
</body>
</html>