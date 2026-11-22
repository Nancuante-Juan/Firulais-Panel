<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once("core/walls.php");

foreach($_SESSION as $key => $value){
	if($key == "error"){ continue; }
	if($key == "temp_LOGnombre"){ continue; }
	unset($_SESSION[$key]);
}

?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_login.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Iniciar sesión en FIRULAIS PANEL</title>
</head>
<body>
	<div class="h">
		<img src=<?= get_wall() ?>  class="arte">
		<img src="assets/FP_Logo.svg" alt="Firulais Panel" width="160" class="logo">
		
		<img src="assets/CyA_MIN.svg" class="dev" alt="Carcamo y Asociados INC." width="50">
		
		<form action="try_login" method="POST" autocomplete="off">
			<div class="v espacio_normal contenedor_espec fond1">
				<h1>Inicia sesión</h1>
					<div class="v">
						<label for="nombre_ingresado">Nombre de usuario:</label>
						<div class="h a_cen">
							<img src="assets/icons/enter_user.png" class="icon_sobreizq">
							<input id="nombre_ingresado" name="nombre_ingresado" type="text" value="<?= htmlspecialchars($_SESSION["temp_LOGnombre"])?>" class="icon_debajizq w_full" required <?= $_SESSION["temp_LOGnombre"]==""?"autofocus":"" ?>>
						</div>
					</div>
					<div class="v">
						<label for="contrasena_ingresada">Contraseña:</label>
						<div class="h a_cen">
							<img src="assets/icons/password.png" class="icon_sobreizq">
							<input id="contrasena_ingresada" name="contrasena_ingresada" type="password" class="icon_debajizq w_full" required <?= $_SESSION["temp_LOGnombre"]==""?"":"autofocus" ?>>
						</div>
					</div>
				<button type="submit" class="primario">Entrar <img src="assets/icons/right.png"></button>
			</div>
		</form>
	</div>
	<div class="facha">Inicia sesión</div>
	<?php include("views/mensaje.php"); ?>
</body>
</html>