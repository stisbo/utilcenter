<!DOCTYPE html>
<html lang="en">
<head>
	<title>Inicio de Sesi&oacute;n</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<link rel="stylesheet" href="../../css/usuario.css" type="text/css">
</head>
<body>
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-header">
					<a href="./index.php"><img src="../../img/logo-horizontal-blanco.png" alt="UtilCenter" width="200" height="50"></a>
				</div>
				<form class="login100-form validate-form">
					<span class="login100-form-title p-b-26">
						Bienvenido
					</span>
					<div class="wrap-input100 validate-input">
						<input class="input100" type="email" name="email" id="email">
						<span class="focus-input100" data-placeholder="Email"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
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
							<button class="login100-form-btn btn-main" type="button" onclick="login_cliente()">
								Iniciar sesi&oacute;n
							</button>
						</div>
					</div>

					<div class="text-center p-t-55">
						<span class="txt1" style="font-size: large;">
							&#191;No tiene una cuenta?
						</span>

						<a class="txt2" style="font-size: large;" href="registrar.php">
							Registrar
						</a>
						<br>
						<a class="txt2" style="font-size: large;" href="../../index.php">
							Volver
						</a>
						<br><br>
						<button type="button" class="btn btn-sm btn-main" data-toggle="modal" data-target="#exampleModal"> Olvide mi Contrase&ntilde;a </button>
					</div>
				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	<?php
		include('../php/modal_recuperacion.php');
	?>
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
	<script src="vendor/countdowntime/countdowntime.js"></script>
	<script src="js/main.js"></script>
	<script src="js/app.js"></script>
	<script>
		$(document).ready(()=> {
			const user = localStorage.getItem("user_cliente");
			if(user != '' && user != null){
				window.location.href = "../perfil.php";
			}
		})
	</script>
</body>
</html>