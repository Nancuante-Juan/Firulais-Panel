<?php
include_once("core/walls.php");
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
			<input id="nombre_sector" name="nombre_sector" type="text" required>
		</div>
		<div class="v">
			<label for="ubicacion">Ubicación:</label>
			<input id="ubicacion" name="ubicacion" type="text" required>
		</div>
	</div>
	<button type="submit" class="primario">Añadir</button>
</form>
</div>
</body>
</html>