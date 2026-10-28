<?php
include_once("core/walls.php");
require_once "controllers/sectores_controller.php";
require_once "controllers/roles_controller.php";

if (str_contains($_SESSION["error"], "correctamente")){
	CONT_roles::borrar_intentos_anteriores();
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style> body { background-image: url(<?= get_wall() ?>); } </style>
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Añadir empleado a FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action="TRY_anadir_rol" method="post" class="pantalla p_rol">
	<div class="h j_beetw">
		<h1>Añadir rol</h1>
		<a href="/lista_roles" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="v gap_margen w_full">
		<div class="seccion">
			<div class="h gap_partes">
				<div class="v w_full">
					<label for="nombre_rol">Nombre:</label>
					<input id="nombre_rol" name="nombre_rol" type="text" value="<?= $_SESSION["temp_ROlnombre"]?>" autofocus required>
				</div>
				<div class="v w_full">
					<label for="sector_rol">Sector:</label>
					<select name="sector_rol" id="sector_rol" value="<?= $_SESSION["temp_ROLsector"]?>" required>
						<option value="">---Selecciona una opción---</option>
						<?php 
							CONT_sect::listar_como_opciones();
						?>
						<option disabled>────────────────────</option>
						<option value="+">+ Nuevo sector</option>
					</select>
				</div>
			</div>
		</div>
		<div class="seccion">
			<h2>Permisos</h2>
			Aquí iria la lista de permisos. Dejennos cookear.
			<img src="assets/placeholder.jpg" width=300>

		</div>
	</div>

	<button type="submit" class="primario">Añadir</button>
	<div class="facha">Añadir rol</div>
</form>
</div>
<?php include("views/mensaje.php"); ?>
<script>
sector_select = document.getElementById("sector");
sector_select.addEventListener("input",sector_selected);
function sector_selected(){
	if (sector_select.value === "+") {
		window.location.href = "/anadir_sector";
		return;
	}
}
</script>
</body>
</html>