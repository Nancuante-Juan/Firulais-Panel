<?php
include_once("core/walls.php");
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style> body { background-image: url(<?= get_wall() ?>); } </style>
</head>
<body>
<div class="filtro">
<form class="pantalla">
	<div class="h j_beetw">
		<h1>Añadir usuario</h1>
		<a href="index" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="contenido">
		<div class="seccion">
			<h2>Información de ingreso para iniciar sesión</h2>
			<div class="v gap_partes">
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
		<div class="seccion">
		<h2>Equipo y permisos</h2>
			<div class="h gap_partes">
				<div class="v gap_partes w_full">
					<div class="v">
						<label for="sector">Sector:</label>
						<select name="sector" id="sector">
							<option value="">ADMIN</option>
							<option disabled>────────────────────</option>
							<option value="">+ Nuevo sector</option>
						</select>
					</div>
					<div class="v">
						<label for="rol">Rol:</label>
						<select name="rol" id="sector">
							<option value="">ADMIN</option>
   							<option disabled>────────────────────</option>
							<option value="">+ Nuevo rol</option>
						</select>
					</div>
				</div>
				<div class="v w_full texto_peque">
					El usuario tendrá permiso a:<br/>
					-yoquese
				</div>
			</div>
		</div>

		<div class="seccion col_exp2">
			<h2>Datos personales</h2>
			<div class="grid_4">
				<div class="v">
					<label for="nomb_comp">Apellido y nombre completo:</label>
					<input id="nomb_comp" name="nomb_comp" type="text" required>
				</div>
				<div class="v">
					<label for="dni">DNI:</label>
					<input id="dni" name="dni" type="text" required>
				</div>
				<div class="v">
					<label for="cuil">CUIL:</label>
					<input id="cuil" name="cuil" type="text" required>
				</div>
				<div class="v">
					<label for="telef">Teléfono:</label>
					<input id="telef" name="telef" type="text" required>
				</div>
				<div class="v">
					<label for="correo">Correo electrónico:</label>
					<input id="correo" name="correo" type="text" required>
				</div>
			</div>
		</div>
	</div>
	<button type="submit" class="primario">Añadir</button>	
</form>
</div>
</body>
</html>