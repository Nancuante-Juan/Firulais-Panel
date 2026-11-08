<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once "core/walls.php";
require_once "controllers/sectores_controller.php";
require_once "controllers/roles_controller.php";
require_once "views/sector/VIST_sector.php";

$editando = isset($_GET["e"]);
$e_id = -99;
$e_dat = [
	"rol_id"     => "",
	"rol_nombre" => "",
	"rol_sector" => ""
];

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";
$result_url = "TRY_anadir_rol";
if ($editando){
	$e_id  = $_GET["e"];
	UTIL::revisar_int($e_id, "el ID del rol");
	if ($_SESSION["error"] != ""){ header('Location: /lista_roles'); return; }
	
	$result_url = "TRY_modificar_rol?e=".$e_id;
	$e_dat = CONT_roles::recuperar_rol($e_id);
	if ($e_dat == []){
		$_SESSION["error"] .= "ERROR: el rol no existe.<br/>";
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
	<title><?= $editando ? "Modificar" : "Añadir"?> rol en FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action="<?= $result_url ?>" method="post" class="pantalla p_rol" autocomplete="off">
	<div class="h j_beetw a_cen" style="gap:1.6rem;">
		<h1 class="w_full"><?= $editando ? "Modificar" : "Añadir"?> rol</h1>
		<?= $editando ? "<button type='button' class='cerrar_btn' id='dlt_popup_show'><img src='assets/icons/delete.png' alt='Eliminar'></button>" : ""?>
		<a href="/lista_roles" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="v gap_margen w_full">
		<div class="seccion">
			<div class="h gap_partes">
				<div class="v w_full">
					<label for="rol_nombre">Nombre:</label>
					<input id="rol_nombre" name="rol_nombre" type="text" value="<?= UTIL::corr($e_dat["rol_nombre"]) ?>" maxlength="62" autofocus required>
				</div>
				<div class="v w_full">
					<label for="rol_sector">Sector:</label>
					<select name="rol_sector" id="rol_sector" required>
						<option value="">──Selecciona una opción──</option>
						<?php
							VIST_sector::listar_sectores_como_opciones(UTIL::corr($e_dat["rol_sector"]));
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
	
	<div class="h j_end gap_partes">
		<button type="submit" class="primario">
			<img src="assets/icons/accept.png">
			<?= $editando ? "Modificar" : "Añadir"?>
		</button>
	</div>
	<div class="facha"><?= $editando ? "Modificar" : "Añadir"?> rol</div>
</form>
</div>


<script type="module">
	import * as almac from "./scripts/almacenamiento.js";
	import * as gen from "./scripts/genrandom.js";
	import * as dlt from "./scripts/delete_popup.js";
	import * as util from "./scripts/utilidades.js";
	dlt.set_back_site("/lista_roles");
	
	const editando = <?= json_encode($e_id) ?>;
	
	const campos = ["rol_nombre", "rol_sector"];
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
		<h1>¿Deseas borrar el rol <?= $e_dat["rol_nombre"] ?>?</h1>
		<div class="color_min">Esta acción no se puede deshacer.</div>
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<a class="primario" href="/TRY_borrar_rol?e=<?= $e_id ?>"> <img src="assets/icons/delete.png"> Borrar</a>
		</div>
	</div>
</div>



<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>
</html>