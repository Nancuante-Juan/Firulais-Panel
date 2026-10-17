<?php
include_once("core/walls.php");
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_login.css">
</head>
<body>
	<div class="h">
		<img src=<?= get_wall() ?>  class="arte">
		<img src="assets/FP_Logo.svg" alt="Firulais Panel" width="160" class="logo">

		<img src="assets/CyA_MIN.svg" class="dev" alt="Carcamo y Asociados INC." width="50">

		<form action="index?action=try_login" method="POST">
			<div class="v espacio_normal contenedor_espec fond1">
				<h1>Inicia sesión</h1>
					<div class="v">
						<label for="nombre_ingresado">Nombre de usuario:</label>
						<input id="nombre_ingresado" name="nombre_ingresado" type="text" required autofocus>
					</div>
					<div class="v">
						<label for="contrasena_ingresada">Contraseña:</label>
						<input id="contrasena_ingresada" name="contrasena_ingresada" type="password" required>
					</div>
				<button type="submit">Entrar</button>
			</div>
			<!--
			<br />
			<br />
			<h1>Prueba paleta de colores</h1>
			<div style="background-color: var(--color_fond0); padding: 3rem; border: solid #000;">
				<div style="background-color: var(--color_fond1); padding: 3rem;">
					<div style="background-color: var(--color_fond2); padding: 3rem;">
						<div style="background-color: var(--color_eleme); height: 4rem; padding: 3rem;">
							EJEMPLO. Obviamente esto despues lo quito
						</div>
					</div>
				</div>
			</div>
			-->
		</form>
	</div>
</body>
</html>