<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once "core/walls.php";
require_once "controllers/sesiones_controller.php";
require_once "views/sector/VIST_sector.php";

if (!empty($_POST["fuck_hash_id"])){
	if (key_exists($_POST["fuck_hash_id"], $_SESSION["ROL_REFS"])){
		$_SESSION["EDIT_ROL"] = $_SESSION["ROL_REFS"][$_POST["fuck_hash_id"]];
	} else {
		$_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return;
	}
} else {
	$_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return;
}
$e_id = $_SESSION["EDIT_ROL"];

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";
UTIL::revisar_int($e_id, "el ID del rol");
if ($_SESSION["error"] != ""){ header('Location: /tareas'); return; }
$e_dat = CONT_roles::recuperar_rol($e_id);
if ($e_dat == []){ $_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return; }

if (!SEX::perm_es("rol_tare_editar", "todos")){
	if ($e_dat["tar_sector"] == $_SESSION["usuario"]["rol_sector"]){ $_SESSION["error"] .= "ERROR: no tienes acceso sobre esta tarea.<br/>"; header('Location: /tareas'); return; }
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style> body { background-image: url(<?= get_wall() ?>); } </style>
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Tareas en FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action="TRY_modificar_tarea" method="post" class="pantalla p_rol" autocomplete="off">
	<div class="h j_beetw a_cen" style="gap:1.6rem;">
		<h1 class="w_full">Tarea</h1>
		<button type='button' class='cerrar_btn' id='dlt_popup_show'><img src='assets/icons/delete.png' alt='Eliminar'></button>
		<a href="/tareas" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="v gap_margen w_full">
		<div class="seccion">
			<div class="h gap_partes">
				<div class="v w_full max_w_50%">
					<label for="rol_nombre">Nombre:</label>
					<div class="h a_cen">
						<img src="assets/icons/job.png" class="icon_sobreizq">
						<input class="icon_debajizq w_full" id="rol_nombre" name="rol_nombre" type="text" value="<?= UTIL::corr($e_dat["rol_nombre"]) ?>" maxlength="62" <?= (($_SESSION["usuario"]["usu_rol"] == $e_id) && (!str_contains($prev_error,"ERROR")))?"":"autofocus" ?> required>
					</div>
				</div>
			</div>
		</div>
		<div class="seccion">
			<h2>Información</h2>
			<div class="v w_full max_w_50% <?= SEX::perm_es("rol_empl_editar",'sector')?"no_display":"" ?>">
				<label for="rol_sector">Sector:</label>
				<div class="h a_cen">
					<img src="assets/icons/room.png" class="icon_sobreizq">
					<select class="icon_debajizq w_full" name="rol_sector" id="rol_sector" required>
						<option value="" hidden>──Selecciona una opción──</option>
						<?php
							VIST_sector::listar_sectores_como_opciones(UTIL::corr($e_dat["rol_sector"]));
						?>
						<option disabled>────────────────────</option>
						<option value="+">+ Nuevo sector</option>
					</select>
				</div>
			</div>
			<div class="v w_full max_w_50% <?= SEX::perm_es("rol_empl_editar",'sector')?"":"no_display" ?>">
				<label for="usu_sector">Sector:</label>
				<div class="h a_cen">
					<img src="assets/icons/room.png" class="icon_sobreizq">
					<div class="elem disabled def_padd w_full icon_debajizq cut_text"><?= $_SESSION["usuario"]["sect_nombre"] ?></div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="h j_end gap_partes">
		<button type="submit" class="primario">
			<img src="assets/icons/accept.png">
			Modificar
		</button>
	</div>
	<div class="facha">Tarea Tarea Tarea Tarea Tarea</div>
</form>
</div>


<script type="module">
	import * as almac from "./scripts/almacenamiento.js";
	import * as gen from "./scripts/genrandom.js";
	import * as dlt from "./scripts/delete_popup.js";
	import * as util from "./scripts/utilidades.js";
	dlt.set_back_site("/tareas");
	
	const editando = <?= json_encode($e_id) ?>;
	
	const campos = ["rol_nombre", "rol_sector", "rol_ctrl_empleados", "rol_gestion_tareas", "rol_estadisticas"];
	var components = [];
	
	function resetear(){
		for(const elem of campos){
			almac.borrar_datos(elem + editando);
		}
	}
	if (<?= json_encode(str_contains($prev_error, "correctamente")) ?>){ resetear(); }
	if (<?= json_encode($prev_error == "") ?> && editando > 0){ resetear(); }
	
	for(const elem of campos){
		var comp = document.getElementById(elem);
		components.push(comp);
		comp.value = util.corr(almac.obtener_datos(elem + editando, comp.value));
		comp.addEventListener("input",guardar);
	}
	
	function guardar(){
		var i = 0;
		for(const elem of components){
			almac.guardar_datos(campos[i] + editando, elem.value);
			i++;
		}
	}



	/***************/
	/* SELECCIONES */
	/***************/
	var sector_select = document.getElementById("rol_sector");
	
	const solo_mismo_sector = <?= json_encode(!SEX::perm_es("rol_tare_editar", 'todos')) ?>;
	if (solo_mismo_sector){
		sector_select.value = <?= json_encode($_SESSION["usuario"]["rol_sector"]) ?>;
	}
	
	sector_select.addEventListener("input",sector_selected);
	function sector_selected(){
		if (sector_select.value === "+") {
			window.location.href = "/anadir_sector";
			return;
		}
	}
</script>



<div class="popup ocultar" id="dlt_popup">
	<div>
		<h1>¿Deseas borrar la tarea <?= $e_dat["rol_nombre"] ?>?</h1>
		<div class="desc">Esta acción no se puede deshacer.</div>
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<button class="primario" onclick="location.href='/TRY_borrar_tarea'"> <img src="assets/icons/delete.png"> Borrar</button>
		</div>
	</div>
</div>

<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>
</html>