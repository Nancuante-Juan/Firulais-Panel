<?php
include_once "core/walls.php";
require_once "controllers/sectores_controller.php";
require_once "controllers/usuarios_controller.php";
require_once "controllers/roles_controller.php";

$editando = isset($_GET["e"]);
$e_id = -99;
$e_dat = [
	"usu_id"      => "",
	"usu_nombre"  => "",
	"usu_contra"  => "",
	"usu_rol"     => "",
	"usu_nombre_completo" => "",
	"usu_dni"     => "",
	"usu_cuil"    => "",
	"usu_tel"     => "",
	"usu_correo"  => "",
	"rol_id"      => "",
	"rol_nombre"  => "",
	"rol_sector"  => "",
	"sect_id"     => "",
	"sect_nombre" => "",
	"sect_ubicac" => ""
];

$result_url = "TRY_anadir_usuario";
if ($editando){
	$e_id  = $_GET["e"];
	UTIL::revisar_int($e_id, "el ID del usuario");
	if ($_SESSION["error"] != ""){
		$_SESSION["error"] = "ERROR: el usuario no es válido.";
		header('Location: /lista');
		return;
	}
	$result_url = "TRY_modificar_usuario?e=".$e_id;
	$e_dat = CONT_usu::recuperar_usuario($e_id);
	if ($e_dat == []){
		$_SESSION["error"] = "ERROR: el usuario no existe.";
		header('Location: /lista');
		return;
	}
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
<form action="<?= $result_url ?>" method="post" class="pantalla">
	<div class="h a_cen" style="gap:1.6rem;">
		<h1 class="w_full"><?= $editando ? "Modificar usuario" : "Añadir usuario"?></h1>
		<?= $editando ? "<button type='button' class='cerrar_btn' id='dlt_popup_show'><img src='assets/icons/delete.png' alt='Eliminar'></button>" : ""?>
		<a href="/" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="h gap_margen">
		<div class="seccion w_full">
			<h2>Datos personales</h2>
			<div class="v gap_partes">
				<div class="v">
					<label for="usu_nomb_comp">Apellido y nombre completo:</label>
					<input id="usu_nomb_comp" name="usu_nomb_comp" type="text" value="<?= $e_dat["usu_nombre_completo"] ?>" required autofocus>
				</div>
				<div class="v">
					<label for="usu_dni">DNI:</label>
					<input id="usu_dni" name="usu_dni" type="text" inputmode="numeric" pattern="[0-9]*" value="<?= $e_dat["usu_dni"] ?>" required>
				</div>
				<div class="v">
					<label for="usu_cuil">CUIL:</label>
					<input id="usu_cuil" name="usu_cuil" type="text" inputmode="numeric" pattern="[0-9]*" value="<?= $e_dat["usu_cuil"] ?>" required>
				</div>
				<div class="v">
					<label for="usu_telef">Teléfono:</label>
					<input id="usu_telef" name="usu_telef" type="tel" value="<?= $e_dat["usu_tel"] ?>" required>
				</div>
				<div class="v">
					<label for="usu_correo">Correo electrónico:</label>
					<input id="usu_correo" name="usu_correo" type="email" value="<?= $e_dat["usu_correo"] ?>" required>
				</div>
			</div>
		</div>
		
		<div class="v gap_margen w_full">
			<div class="seccion">
				<h2>Información para iniciar sesión</h2>
				<div class="v gap_partes">
					<div class="v">
						<label for="usu_nombre">Nombre de usuario (generado automáticamente):</label>
						<input id="usu_nombre" name="usu_nombre" type="text" value="<?= $e_dat["usu_nombre"] ?>" required>
					</div>
					<div class="v">
						<label for="usu_contra">Contraseña:</label>
						<div class="h grupo">
							<input id="usu_contra" name="usu_contra" type="text" class="w_full" placeholder="<?= $e_dat["usu_contra"] != '' ? 'La contraseña no se ha modificado' : '' ?>">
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
							<select name="usu_sector" id="usu_sector" required>
								<option value="">---Selecciona una opción---</option>
								<?php 
									CONT_sect::listar_como_opciones($e_dat["rol_sector"]);
								?>
								<option disabled>────────────────────</option>
								<option value="+">+ Nuevo sector</option>
							</select>
						</div>
						<div class="v">
							<label for="usu_rol">Rol:</label>
							<select name="usu_rol" id="usu_rol" required>
								<option value="">---Primero seleccione un rol---</option>
								<?php 
									CONT_roles::listar_como_opciones($e_dat["usu_rol"]);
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

<div class="popup ocultar" id="dlt_popup">
	<div>
		<h1>¿Deseas borrar al usuario <?= $e_dat["usu_nombre_completo"] ?>?</h1>
		<div class="color_min">Esta acción no se puede deshacer.</div>
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<a class="primario" href="/TRY_borrar_usuario?e=<?= $e_id ?>"> <img src="assets/icons/delete.png"> Borrar</a>
		</div>
	</div>
</div>


<script type="module">
	import * as almac from "./scripts/almacenamiento.js";
	import * as gen from "./scripts/genrandom.js"

	const editando = <?= json_encode($editando) ?>;

	const campos = ["usu_nomb_comp", "usu_dni", "usu_cuil", "usu_telef", "usu_correo", "usu_nombre", "usu_contra", "usu_sector", "usu_rol"];
	var components = [];

	for(const elem of campos){
		var comp = document.getElementById(elem);
		components.push(comp);

		if (!editando){
			comp.value = almac.obtener_datos(elem);
			comp.addEventListener("input",guardar);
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
		components[campos.indexOf("usu_contra")].value = gen.regenerar_contra();
	}
	function gen_nombre(){
		components[campos.indexOf("usu_nombre")].value = gen.regenerar_nombre(components[campos.indexOf("usu_nomb_comp")].value);
	}
	document.getElementById("pass_btn").addEventListener("click",gen_contra)
	if (!editando) {
		gen_contra();
		components[campos.indexOf("usu_nomb_comp")].addEventListener("input",gen_nombre);
	}



	/***************/
	/* SELECCIONES */
	/***************/
	components[campos.indexOf("usu_sector")].addEventListener("input",sector_selected);
	components[campos.indexOf("usu_rol")].addEventListener("input",rol_selected);

	function sector_selected(){
		components[campos.indexOf("usu_rol")].disabled = components[campos.indexOf("usu_sector")].value === "";
		if (components[campos.indexOf("usu_sector")].value === "+") {
			window.location.href = "/anadir_sector";
			return;
		}
	}

	function rol_selected(){
		if (components[campos.indexOf("usu_rol")].value === "+") {
			window.location.href = "/anadir_rol";
			return;
		}
	}

	sector_selected();



	/****************/
	/* POPUP BORRAR */
	/****************/
	const dlt_popup = document.getElementById("dlt_popup");
	var dlt_popup_shown = false;
	function dlt_popup_show(){
		if (dlt_popup_shown === true) {return;}
		dlt_popup_shown = true;
		dlt_popup.classList.replace("ocultar","mostrar");
		dlt_popup.animate([
			{
				visibility: "visible",
				opacity: "0"
			},
			{
				opacity: "1"
			}
		],{ fill: "forwards", duration: 200,});
	}
	function dlt_popup_hide(){
		if (dlt_popup_shown === false) {return;}
		dlt_popup_shown = false;
		dlt_popup.classList.replace("mostrar","ocultar");
		dlt_popup.animate([
			{
				visibility: "visible",
				opacity: "1"
			},
			{
				opacity: "0",
				visibility: "hidden",
			}
		],{ fill: "forwards", duration: 200,});
	}
	document.getElementById("dlt_popup_show").addEventListener("click",dlt_popup_show);
	document.getElementById("dlt_popup_hide").addEventListener("click",dlt_popup_hide);
</script>

<?php include("views/mensaje.php"); ?>
</body>
</html>