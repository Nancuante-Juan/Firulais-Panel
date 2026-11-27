<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
require_once "controllers/sesiones_controller.php";
if (!SEX::ver_permiso_y_redigir("rol_empl_editar")) { return; }


include_once "core/walls.php";
require_once "controllers/sectores_controller.php";

if (!empty($_POST["fuck_hash_id"])){
	if (key_exists($_POST["fuck_hash_id"], $_SESSION["SECT_REFS"])){
		$_SESSION["EDIT_SECT"] = $_SESSION["SECT_REFS"][$_POST["fuck_hash_id"]];
	}
}
$e_id = empty($_SESSION["EDIT_SECT"])?-99:$_SESSION["EDIT_SECT"];
$editando = $e_id > 0;
$e_dat = [
	"sect_id"     => "",
	"sect_nombre" => "",
	"sect_ubicac" => ""
];

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";
$result_url = "TRY_anadir_sector";
if ($editando){
	UTIL::revisar_int($e_id, "el ID del sector");
	if ($_SESSION["error"] != ""){ header('Location: /lista_roles'); return; }
	
	$result_url = "TRY_modificar_sector";
	$e_dat = CONT_sect::recuperar_sector($e_id);
	if ($e_dat == []){
		$_SESSION["error"] .= "ERROR: el sector no existe.<br/>";
		header('Location: /lista_roles');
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
	<title><?= $editando ? "Modificar" : "Añadir"?> sector de FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action="<?= $result_url ?>" method="post" class="pantalla p_sector" autocomplete="off">
	<div class="h j_beetw a_cen" style="gap:1.6rem;">
		<h1 class="w_full"><?= $editando ? "Modificar" : "Añadir"?> sector</h1>
		<?= $editando ? "<button type='button' class='cerrar_btn' id='dlt_popup_show'><img src='assets/icons/delete.png' alt='Eliminar'></button>" : ""?>
		<a href="/lista_roles" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="v gap_partes">
		<div class="v">
			<label for="sect_nombre">Nombre:</label>
			<div class="h a_cen">
				<img src="assets/icons/room.png" class="icon_sobreizq">
				<input class="icon_debajizq w_full" id="sect_nombre" name="sect_nombre" type="text" value="<?= UTIL::corr($e_dat["sect_nombre"]) ?>" maxlength="62" autofocus required>
			</div>
		</div>
		<div class="v">
			<label for="sect_ubicac">Ubicación:</label>
			<div class="h a_cen">
				<img src="assets/icons/location.png" class="icon_sobreizq">
				<input class="icon_debajizq w_full" id="sect_ubicac" name="sect_ubicac" type="text" value="<?= UTIL::corr($e_dat["sect_ubicac"]) ?>" maxlength="62" required>
			</div>
		</div>
	</div>
	<div class="h gap_partes j_end">
		<button type="submit" class="primario">
			<img src="assets/icons/accept.png">
			<?= $editando ? "Modificar" : "Añadir"?>
		</button>
	</div>
	<div class="facha"><?= $editando ? "Modificar" : "Añadir"?> sector</div>
</form>
</div>


<script type="module">
	import * as almac from "./scripts/almacenamiento.js";
	import * as gen from "./scripts/genrandom.js";
	import * as dlt from "./scripts/delete_popup.js";
	import * as util from "./scripts/utilidades.js";
	dlt.set_back_site("/lista_roles");
	
	const editando = <?= json_encode($e_id) ?>; //pasar el id crudo es una vulnerabilidad, lo sabemos
	
	const campos = ["sect_nombre", "sect_ubicac"];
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
</script>



<div class="popup ocultar" id="dlt_popup">
	<div>
		<h1>¿Deseas borrar al sector <?= $e_dat["sect_nombre"] ?>?</h1>
		<div class="desc">Esta acción no se puede deshacer.</div>
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<button class="primario" onclick="location.href='TRY_borrar_sector'"> <img src="assets/icons/delete.png"> Borrar</button>
		</div>
	</div>
</div>



<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>
</html>