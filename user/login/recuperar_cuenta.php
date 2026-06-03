<?php
include_once "../../conexion2.php";
$idcliente = 0;
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  if(isset($_GET["ide"]) && strlen(trim($_GET["ide"])) > 10){
      $emailmd5 = trim($_GET["ide"]);  
      // echo "SELECT * FROM tblClientes WHERE emailmd5 LIKE '$emailmd5';";
      $sentencia_buscar = $base_de_datos->query("SELECT * FROM tblClientes WHERE emailmd5 LIKE '$emailmd5';");
      $contenido_buscar = $sentencia_buscar->fetchAll(PDO::FETCH_OBJ);
  
      if(sizeof($contenido_buscar ) > 0){
        foreach ($contenido_buscar as $row){
					// var_dump($row);
          $idcliente=$row->idCliente;
          $email=$row->email;
        }
        $disabled = '';
      }else{
        $disabled = 'disabled';
      }
  }else{
      $email = '';
      $disabled = 'disabled';
  }
}else{
  $email = '';
  $disabled = 'disabled';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Recuperar</title>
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
			<div class="wrap-login100-registro">
				<form class="login100-form validate-form">
					<span class="login100-form-title p-b-26">
						Recuperando cuenta
					</span>
					<span class="login100-form-title p-b-48">
						<a href="./index.php"><img src="../../img/logob.png" alt="" width="109" height="35"></a>
					</span>

          <div class="wrap-input100 validate-input">
            <label for="correo" class="subtitulo">Correo de la cuenta</label>
						<input class="input100" type="text" value="<?php echo $email;?>" disabled="disabled">
            <input type="hidden" name="idcliente" id="idcliente" value="<?php echo $idcliente;?>">
            <input type="hidden" name="email" id="email" value="<?php echo $email;?>">
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<span class="btn-show-pass">
							<i class="zmdi zmdi-eye"></i>
						</span>
						<input class="input100" type="password" name="pass" id="pass">
						<span class="focus-input100" data-placeholder="Contrase&ntilde;a nueva"></span>
					</div>				

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<span class="btn-show-pass">
							<i class="zmdi zmdi-eye"></i>
						</span>
						<input class="input100" type="password" name="pass_conf" id="pass_conf">
						<span class="focus-input100" data-placeholder="Contrase&ntilde;a confirma"></span>
					</div>

					<div id="respuesta_servicios_restauracion"></div>
					<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn btn-main" type="button" onclick="restaurar_cliente()" <?php echo $disabled;?>>
								Restaurar Contrase&ntilde;a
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
	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
	<script src="vendor/countdowntime/countdowntime.js"></script>
  <script type="text/javascript" language="javascript" src="../../js/sweetalert.min.js"></script>
	<script src="js/main.js"></script>
	<script src="js/app.js"></script>

</body>
</html>