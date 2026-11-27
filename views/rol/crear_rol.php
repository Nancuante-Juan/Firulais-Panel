<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once "core/walls.php";
require_once "controllers/sectores_controller.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/roles_controller.php";
require_once "views/sector/VIST_sector.php";

if (!empty($_POST["fuck_hash_id"])){
	if (key_exists($_POST["fuck_hash_id"], $_SESSION["ROL_REFS"])){
		$_SESSION["EDIT_ROL"] = $_SESSION["ROL_REFS"][$_POST["fuck_hash_id"]];
	}
}
$e_id = empty($_SESSION["EDIT_ROL"])?-99:$_SESSION["EDIT_ROL"];
$editando = $e_id > 0;
$e_dat = [
	"rol_id"     => "",
	"rol_nombre" => "",
	"rol_sector" => "",
	"rol_empl_editar"   => "",
	"rol_empl_contacto" => "",
	"rol_tare_editar"   => "",
	"rol_pase_editar"   => "",
];

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";
$result_url = "TRY_anadir_rol";
if ($editando){
	UTIL::revisar_int($e_id, "el ID del rol");
	if ($_SESSION["error"] != ""){ header('Location: /lista_roles'); return; }
	
	$result_url = "TRY_modificar_rol";
	$e_dat = CONT_roles::recuperar_rol($e_id);
	if ($e_dat == []){
		$_SESSION["error"] .= "ERROR: el rol no existe.<br/>";
		header('Location: /lista_roles');
		return;
	}
}

if (!SEX::ver_permiso_y_redigir("rol_empl_editar", intval($e_dat["rol_sector"]), $editando)) { return; }

if(SEX::perm_es("rol_empl_editar", "no")){ $_SESSION["error"] .= "ERROR: no tienes permiso para editar roles.<br/>"; header('Location: /lista'); return; }

if ($editando){
if (SEX::perm_es("rol_empl_editar", 'sector')){
	if ($e_dat["rol_empl_editar"] == "todos"){ $_SESSION["error"] .= "ERROR: no puedes editar roles con permisos más altos.<br/>"; header('Location: /lista_roles'); return; }
	if ($e_dat["rol_tare_editar"] == "todos"){ $_SESSION["error"] .= "ERROR: no puedes editar roles con permisos más altos.<br/>"; header('Location: /lista_roles'); return; }
	if ($e_dat["rol_pase_editar"] == "todos"){ $_SESSION["error"] .= "ERROR: no puedes editar roles con permisos más altos.<br/>"; header('Location: /lista_roles'); return; }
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
				<div class="v w_full max_w_50%">
					<label for="rol_nombre">Nombre:</label>
					<div class="h a_cen">
						<img src="assets/icons/job.png" class="icon_sobreizq">
						<input class="icon_debajizq w_full" id="rol_nombre" name="rol_nombre" type="text" value="<?= UTIL::corr($e_dat["rol_nombre"]) ?>" maxlength="62" <?= (($_SESSION["usuario"]["usu_rol"] == $e_id) && (!str_contains($prev_error,"ERROR")))?"":"autofocus" ?> required>
					</div>
				</div>
				<div class="v w_full max_w_50% <?= SEX::perm_es("rol_empl_editar",'sector')?"no_display":"" ?>">
					<label for="rol_sector">Sector:</label>
					<div class="h a_cen">
						<img src="assets/icons/room.png" class="icon_sobreizq">
						<select class="icon_debajizq w_full" name="rol_sector" id="rol_sector" required>
							<option value="" hidden>── Selecciona una opción ──</option>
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
		<div class="seccion">
			<h2>Permisos</h2>
			<div class="v w_full">
				<label for="rol_ctrl_empleados">Control sobre los demás empleados:</label>
				<div class="h a_cen">
					<img src="assets/icons/people.png" class="icon_sobreizq">
					<select class="icon_debajizq w_full" name="rol_ctrl_empleados" id="rol_ctrl_empleados" required>
						<option value="" hidden>── Selecciona una opción ──</option>
						
						<!-- el primer valor indica si puede editar y el segundo si puede contactar -->
						<?php if (SEX::perm_es("rol_empl_editar", 'todos')): ?>
						<option value="todos-todos" <?= $e_dat["rol_empl_editar"]=="todos"&&$e_dat["rol_empl_contacto"]=="todos"?"selected":"" ?>>
							Puede ver, contactar y editar a todos los empleados
						</option>
						<?php endif; ?>
						<option value="sector-todos" <?= $e_dat["rol_empl_editar"]=="sector"&&$e_dat["rol_empl_contacto"]=="todos"?"selected":"" ?>>
							Puede ver y contactar a todos los empleados, pero solo puede editar a los del mismo sector
						</option>
						<option value="no-sector" <?= $e_dat["rol_empl_editar"]=="no"&&$e_dat["rol_empl_contacto"]=="sector"?"selected":"" ?>>
							Solo puede ver y contactar a los empleados del mismo sector
						</option>
						<option value="no-no" <?= $e_dat["rol_empl_editar"]=="no"&&$e_dat["rol_empl_contacto"]=="no"?"selected":"" ?>>
							Solo puede ver a los empleados del mismo sector
						</option>
					</select>
				</div>
			</div>
			<div class="v w_full">
				<label for="rol_gestion_tareas">Gestión de tareas:</label>
				<div class="h a_cen">
					<img src="assets/icons/todo.png" class="icon_sobreizq">
					<select class="icon_debajizq w_full" name="rol_gestion_tareas" id="rol_gestion_tareas" required>
						<option value="" hidden>── Selecciona una opción ──</option>
						<?php if (SEX::perm_es("rol_empl_editar", 'todos')): ?>
						<option value="todos" <?= $e_dat["rol_tare_editar"]=="todos"?"selected":"" ?>>
							Puede ver y editar todas las tareas de todos los sectores
						</option>
						<?php endif; ?>
						<option value="sector" <?= $e_dat["rol_tare_editar"]=="sector"?"selected":"" ?>>
							Puede ver y editar las tareas del mismo sector
						</option>
						<option value="no" <?= $e_dat["rol_tare_editar"]=="no"?"selected":"" ?>>
							Solo puede ver y hacer las tareas del mismo sector
						</option>
					</select>
				</div>
			</div>
			<div class="v w_full">
				<label for="rol_estadisticas">Estadisticas de los empleados:</label>
				<div class="h a_cen">
					<img src="assets/icons/stats.png" class="icon_sobreizq">
					<select class="icon_debajizq w_full" name="rol_estadisticas" id="rol_estadisticas" required>
						<option value="" hidden>── Selecciona una opción ──</option>
						<?php if (SEX::perm_es("rol_empl_editar", 'todos')): ?>
						<option value="todos" <?= $e_dat["rol_pase_editar"]=="todos"?"selected":"" ?>>
							Puede ver y editar el desempeño de todos los empleados
						</option>
						<?php endif; ?>
						<option value="sector" <?= $e_dat["rol_pase_editar"]=="sector"?"selected":"" ?>>
							Puede ver y editar el desempeño de los empleados del mismo sector
						</option>
						<option value="no" <?= $e_dat["rol_pase_editar"]=="no"?"selected":"" ?>>
							Solo puede ver su desempeño propio
						</option>
					</select>
				</div>
			</div>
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
	
	const editando = <?= json_encode($e_id) ?>; //pasar el id crudo es una vulnerabilidad, lo sabemos
	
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
	
	const solo_mismo_sector = <?= json_encode(SEX::perm_es("rol_empl_editar", 'sector')) ?>;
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
		<h1>¿Deseas borrar el rol <?= $e_dat["rol_nombre"] ?>?</h1>
		<div class="desc">Esta acción no se puede deshacer.</div>
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<button class="primario" onclick="location.href='/TRY_borrar_rol'"> <img src="assets/icons/delete.png"> Borrar</button>
		</div>
	</div>
</div>


<?php if (($_SESSION["usuario"]["usu_rol"] == $e_id) && (!str_contains($prev_error,"ERROR"))): ?>
	<div class='popup mostrar' id='self_mod_popup'>
		<div>
			<h1>ACCIÓN PELIGROSA: Estás a punto de modificar tu propio rol</h1>
			<div class='desc'>Si reduces los permisos de este rol, tambien reducirás tus propios permisos, pudiendo dejar a tu cuenta en un estado sin retorno (al menos que pidas ayuda a otro empleado con permisos más altos). <br/> Ten cuidado al navegar este menú, y revisa dos veces antes de confirmar los cambios.</div>
			<div class='h gap_partes'>
				<a href='/lista_roles' id='gobak' autofocus> <img src='assets/icons/undo.png'> Volver a la lista</a>
				<button class='primario' id='self_mod_popup_hide'> <img src='assets/icons/right.png'> Entiendo, proseguir</button>
			</div>
		</div>
	</div>
	<script>
	try{
		const self_mod_popup = document.getElementById('self_mod_popup');
	} catch (e){}
	var self_mod_popup_shown = true;
	function self_mod_popup_hide(){
		if (self_mod_popup_shown === false) {return;}
		self_mod_popup_shown = false;
		self_mod_popup.classList.replace('mostrar','ocultar');
		self_mod_popup.animate([
			{
				visibility: 'visible',
				opacity: '1'
			},{
				opacity: '0',
				visibility: 'hidden',
			}
		],{ fill: 'forwards', duration: 200, easing: 'cubic-bezier(0.11, 0, 0.5, 0)'});
		document.getElementById("rol_nombre").focus();
	}
	try{
		document.getElementById('self_mod_popup_hide').addEventListener('click',self_mod_popup_hide);
	}catch(e){}
	
	
	// PREVENIR FOCO
	document.addEventListener('focusin', evt => {
		if (!self_mod_popup.contains(evt.target) && self_mod_popup_shown) {
			document.getElementById("gobak").focus();
		}
	});
	</script>
<?php endif; ?>

<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>
</html>