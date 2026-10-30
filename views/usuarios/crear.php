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
	<div class="h a_cen" style="gap:1.6rem;">
		<h1 class="w_full"><?= $editando ? "Modificar usuario" : "Añadir usuario"?></h1>
		<?= $editando ? "<button type='button' class='cerrar_btn'><img src='assets/icons/delete.png' alt='Eliminar'></button>" : ""?>
		<a href="/" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="h gap_margen">
		<div class="v gap_margen w_full">
			<div class="seccion">
				<h2>Información para iniciar sesión</h2>
				<div class="v gap_partes">
					<div class="v">
						<label for="usu_nombre">Nombre de usuario (generado automáticamente):</label>
						<input id="usu_nombre" name="usu_nombre" type="text" required>
					</div>
					<div class="v">
						<label for="usu_contra">Contraseña:</label>
						<div class="h grupo">
							<input id="usu_contra" name="usu_contra" type="text" class="w_full" required>
							<button type="button" id="pass_btn"><img src="assets/icons/retry.png" style="width: 1.6rem;" alt="Reintentar"></button>
						</div>
					</div>
				</div>
			</div>
			<div class="h gap_partes">
				<div class="seccion w_full">
					<h2>Equipo y permisos</h2>
					<div class="v gap_partes w_full">
						<div class="v">
							<label for="usu_sector">Sector:</label>
							<select name="usu_sector" id="usu_sector" autofocus>
								<option value="">---Selecciona una opción---</option>
								<?php 
									CONT_sect::listar_como_opciones();
								?>
								<option disabled>────────────────────</option>
								<option value="+">+ Nuevo sector</option>
							</select>
						</div>
						<div class="v">
							<label for="usu_rol">Rol:</label>
							<select name="usu_rol" id="usu_rol">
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
					<label for="usu_nomb_comp">Apellido y nombre completo:</label>
					<input id="usu_nomb_comp" name="usu_nomb_comp" type="text" required>
				</div>
				<div class="v">
					<label for="usu_dni">DNI:</label>
					<input id="usu_dni" name="usu_dni" type="text" inputmode="numeric" pattern="[0-9]*" required>
				</div>
				<div class="v">
					<label for="usu_cuil">CUIL:</label>
					<input id="usu_cuil" name="usu_cuil" type="text" inputmode="numeric" pattern="[0-9]*" required>
				</div>
				<div class="v">
					<label for="usu_telef">Teléfono:</label>
					<input id="usu_telef" name="usu_telef" type="tel" required>
				</div>
				<div class="v">
					<label for="usu_correo">Correo electrónico:</label>
					<input id="usu_correo" name="usu_correo" type="email" required>
				</div>
			</div>
		</div>
	</div>
	<div class="h j_end">
		<button type="submit" class="primario">
			<img src="assets/icons/accept.png">
			<?= $editando ? "Modificar" : "Añadir"?>
		</button>
	</div>
	<div class="facha"><?= $editando ? "Modificar usuario" : "Añadir usuario"?></div>
</form>
</div>

<script type="module">
	import * as almac from "./scripts/almacenamiento.js";
	import * as gen from "./scripts/genrandom.js"

	const editando = <?= json_encode($editando) ?>;

	const campos = ["usu_nombre", "usu_contra", "usu_sector", "usu_rol", "usu_nomb_comp", "usu_dni", "usu_cuil", "usu_telef", "usu_correo"];
	var components = [];

	for(const elem of campos){
		var comp = document.getElementById(elem);
		comp.addEventListener("input",guardar);
		components.push(comp);

		if (!editando){
			comp.value = almac.obtener_datos(elem);
		}
	}

	function guardar(){
		var i = 0;
		for(const elem of components){
			almac.guardar_datos(campos[i],elem.value);
			i++;
		}
	}

	function resetear(){
		for(const elem of campos){
			almac.guardar_datos(elem,"");
		}
	}

	if (<?= json_encode(str_contains($_SESSION["error"], "correctamente")) ?>){ resetear(); }

	
	/************************/
	/* GENERACION ALEATORIA */
	/************************/

	function gen_contra(){
		components[1].value = gen.regenerar_contra();
	}
	function gen_nombre(){
		components[0].value = gen.regenerar_nombre(components[4].value);
	}
	document.getElementById("pass_btn").addEventListener("click",gen_contra)
	if (!editando) { 
		gen_contra();
		components[4].addEventListener("input",gen_nombre);
	}



	/***************/
	/* SELECCIONES */
	/***************/
	components[2].addEventListener("input",sector_selected);
	components[3].addEventListener("input",rol_selected);

	function sector_selected(){
		components[3].disabled = components[2].value === "";
		if (components[2].value === "+") {
			window.location.href = "/anadir_sector";
			return;
		}
	}

	function rol_selected(){
		if (components[3].value === "+") {
			window.location.href = "/anadir_rol";
			return;
		}
	}

	sector_selected();
</script>

<?php include("views/mensaje.php"); ?>
</body>
</html>