<?php
include_once("core/walls.php");
require_once "controllers/sectores_controller.php";
require_once "controllers/usuarios_controller.php";
require_once "controllers/roles_controller.php";

$e_id = -99;
$editando = isset($_GET["e"]);
if ($editando){
	$e_id = $_GET["e"];
} 

if (str_contains($_SESSION["error"],"correctamente")){
	CONT_usu::borrar_intentos_anteriores();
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
<form action="TRY_anadir_usuario" method="post" class="pantalla">
	<div class="h j_beetw">
		<h1><?= $editando ? "Modificar usuario" : "Añadir usuario"?></h1>
		<a href="/" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="h gap_margen">
		<div class="v gap_margen w_full">
			<div class="seccion">
				<h2>Información para iniciar sesión</h2>
				<div class="v gap_partes">
					<div class="v">
						<label for="nombre_ingresado">Nombre de usuario (generado automáticamente):</label>
						<input id="nombre_ingresado" name="nombre_ingresado" type="text" required>
					</div>
					<div class="v">
						<label for="contrasena_ingresada">Contraseña:</label>
						<div class="h grupo">
							<input id="contrasena_ingresada" name="contrasena_ingresada" type="text" class="w_full" required>
							<button type="button" onclick="regenerar_contra()"><img src="assets/icons/retry.png" style="width: 1.6rem;" alt="Reintentar"></button>
						</div>
					</div>
				</div>
			</div>
			<div class="h gap_partes">
				<div class="seccion w_full">
					<h2>Equipo y permisos</h2>
					<div class="v gap_partes w_full">
						<div class="v">
							<label for="sector">Sector:</label>
							<select name="sector" id="sector" autofocus>
								<option value="">---Selecciona una opción---</option>
								<?php 
									CONT_sect::listar_como_opciones();
								?>
								<option disabled>────────────────────</option>
								<option value="+">+ Nuevo sector</option>
							</select>
						</div>
						<div class="v">
							<label for="rol">Rol:</label>
							<select name="rol" id="rol">
								<option value="">---Primero seleccione un rol---</option>
								<?php 
									CONT_roles::listar_como_opciones();
								?>
								<option disabled>────────────────────</option>
								<option value="+">+ Nuevo rol</option>
							</select>
						</div>
					</div>
				</div>
				<div class="v w_full texto_peque color_min">
					El usuario tendrá permiso a:<br/>
					-yoquese
				</div>
			</div>
			
		</div>

		<div class="seccion w_full">
			<h2>Datos personales</h2>
			<div class="v gap_partes">
				<div class="v">
					<label for="nomb_comp">Apellido y nombre completo:</label>
					<input id="nomb_comp" name="nomb_comp" type="text"  value="<?= $_SESSION["temp_LOGnom_co"] ?>" required>
				</div>
				<div class="v">
					<label for="dni">DNI:</label>
					<input id="dni" name="dni" type="text" inputmode="numeric" pattern="[0-9]*" value="<?= $_SESSION["temp_LOGdni"] ?>" required>
				</div>
				<div class="v">
					<label for="cuil">CUIL:</label>
					<input id="cuil" name="cuil" type="text" inputmode="numeric" pattern="[0-9]*" value="<?= $_SESSION["temp_LOGcuil"] ?>" required>
				</div>
				<div class="v">
					<label for="telef">Teléfono:</label>
					<input id="telef" name="telef" type="tel"  value="<?= $_SESSION["temp_LOGtelef"] ?>" required>
				</div>
				<div class="v">
					<label for="correo">Correo electrónico:</label>
					<input id="correo" name="correo" type="email" value="<?= $_SESSION["temp_LOGcorreo"] ?>" required>
				</div>
			</div>
		</div>
	</div>
	<button type="submit" class="primario">Añadir</button>
	<div class="facha"><?= $editando ? "Modificar usuario" : "Añadir usuario"?></div>
</form>
</div>
<?php include("views/mensaje.php"); ?>

<script src="scripts/gen_login.js"></script>
<script src="scripts/login_redir.js"></script>
<script>
	var array = <?php echo json_encode(CONT_roles::listar()); ?>;
	console.log (array);
</script>
</body>
</html>