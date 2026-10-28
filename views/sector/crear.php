<?php
include_once "core/walls.php";
require_once "controllers/sectores_controller.php";
if (str_contains($_SESSION["error"], "correctamente")){
	CONT_sect::borrar_intentos_anteriores();
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style> body { background-image: url(<?= get_wall() ?>); } </style>
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Añadir sector a FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action="TRY_anadir_sector" method="post" class="pantalla p_sector">
	<div class="h j_beetw">
		<h1>Añadir sector</h1>
		<a href="/lista_roles" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="v gap_partes">
		<div class="v">
			<label for="nombre_sector">Nombre:</label>
			<input id="nombre_sector" name="nombre_sector" type="text" value="<?=  $_SESSION["temp_SECnombre"]?>" autofocus required>
		</div>
		<div class="v">
			<label for="ubicacion">Ubicación:</label>
			<input id="ubicacion" name="ubicacion" type="text" value="<?=  $_SESSION["temp_SECubicac"]?>" required>
		</div>
	</div>
	<button type="submit" class="primario">Añadir</button>
	<div class="facha">Añadir sector</div>
</form>
</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>