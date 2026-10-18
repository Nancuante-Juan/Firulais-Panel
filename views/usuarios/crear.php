<?php
include_once("core/walls.php");
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style>
		body{
			background-image: url(<?= get_wall() ?>);
			background-position: center;
			background-size: cover;
		}
	</style>
</head>
<body>
<div class="filtro">
<div class="pantalla">
	<h1>Añadir usuario</h1>
	<div class="v">
		<label for="nombre_ingresado">Nombre de usuario:</label>
		<input id="nombre_ingresado" name="nombre_ingresado" type="text" required autofocus>
	</div>
	<div class="v">
		<label for="contrasena_ingresada">Contraseña:</label>
		<input id="contrasena_ingresada" name="contrasena_ingresada" type="password" required>
	</div>
</div>
</div>
</body>
</html>