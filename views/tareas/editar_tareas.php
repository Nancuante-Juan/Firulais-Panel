<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once "core/walls.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/tareas_controller.php";
require_once "views/sector/VIST_sector.php";
require_once "views/usuarios/VIST_usu.php";

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";

$recargar = $prev_error == "";

if (!empty($_POST["fuck_hash_id"])){
	if (!key_exists($_POST["fuck_hash_id"], $_SESSION["TAR_REFS"])){
		$_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return;
	}
	$_SESSION["EDIT_TAR"] = $_SESSION["TAR_REFS"][$_POST["fuck_hash_id"]];
}
if (empty($_SESSION["EDIT_TAR"])){
	$_SESSION["error"] .= "ERROR: no se seleccionó ninguna tarea para editar.<br/>"; header('Location: /tareas'); return;
}
$e_id = $_SESSION["EDIT_TAR"];
UTIL::revisar_int($e_id, "el ID de la tarea");
if ($_SESSION["error"] != ""){ header('Location: /tareas'); return; }
$e_dat = CONT_tar::tarea_compleja_especifica($e_id);
if ($e_dat == []){ $_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return; }

if (!SEX::ver_permiso_y_redigir("rol_tare_editar", $e_dat["tar_sector"])){ return; }

?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style> body { background-image: url(<?= get_wall() ?>); } </style>
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Tarea de FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action='TRY_anadir_tarea' method='post' class="pantalla p_tarea editando">
	<div class="h j_beetw a_cen title" style="gap:1.6rem;">
		<textarea class="w_full" name="tar_nombre" id="tar_nombre" maxlength="62" placeholder="Título..."><?= $e_dat["tar_nombre"] ?></textarea>
		<button type='button' class='cerrar_btn' id='dlt_popup_show'><img src='assets/icons/delete.png' alt='Eliminar'></button>
		<a href="/tareas" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="h gap_margen w_full">
		<div class="v lat_izq editando">
			<div class="apretao arr"><div class="grad_fade"></div></div>
			<textarea class="desc" name="tar_descripcion" id="tar_descripcion" maxlength="5999" placeholder="Escribe aquí la descripción..."><?= $e_dat["tar_descripcion"] ?></textarea>
			<div class="apretao aba"><div class="grad_fade"></div></div>
		</div>
		<div class="seccion info editando">
			<div class="v w_full">
				<label for="tar_estado">Estado:</label>
				<div class="h a_cen w_full">
					<img src="assets/icons/todo.png" class="icon_sobreizq">
					<select name='tar_estado' id ='tar_estado' class="icon_debajizq w_full">
						<option value='sin_iniciar'     <?= $e_dat["tar_estado"]=='sin_iniciar'?"selected":""     ?> >Sin iniciar</option>
						<option value='en_proceso'      <?= $e_dat["tar_estado"]=='en_proceso'?"selected":""      ?> >En proceso...</option>
						<option value='para_evaluacion' <?= $e_dat["tar_estado"]=='para_evaluacion'?"selected":"" ?> >Para evaluación</option>
						<option value='completo'        <?= $e_dat["tar_estado"]=='completo'?"selected":""        ?> >Completo</option>
					</select>
				</div>
			</div>
			<div class="v w_full">
				<label for="tar_limite">Fecha límite:</label>
				<div class="h a_cen">
					<img src="assets/icons/alarm.png" class="icon_sobreizq">
					<input type="datetime-local" name="tar_limite" id="tar_limite" class="w_full icon_debajizq" value="<?= $e_dat["tar_limite"] ?>" required>
				</div>
			</div>
			<div class="v w_full">
				<label for="tar_asignado">Asignado:</label>
				<div class="h a_cen">
					<img src="assets/icons/user.png" class="icon_sobreizq">
					<select name="tar_asignado" id="tar_asignado" class="icon_debajizq w_full">
						<option value="" <?= empty($e_dat["tar_asignado"])?"selected":"" ?>>── Sin asignar ──</option>
						<?php $lista_usuarios = VIST_usu::listar_como_opciones_para_tareas(0,$e_dat["tar_asignado"], $recargar) ?>
					</select>
				</div>
			</div>
			<div class="v w_full ">
				<label for="tar_sector">Sector:</label>
				<div class="h a_cen">
					<img src="assets/icons/room.png" class="icon_sobreizq">
					<select class="icon_debajizq w_full <?= (SEX::perm_es("rol_tare_editar",'sector')?"no_display":"") ?>" name="tar_sector" id="tar_sector" required>
						<?php
							VIST_sector::listar_sectores_como_opciones_bien_hecho($e_dat["tar_sector"], $recargar);
							VIST_sector::vincular_usuarios_y_sectores($lista_usuarios);
						?>
					</select>
					<div class="elem disabled def_padd w_full icon_debajizq cut_text <?= (SEX::perm_es("rol_tare_editar",'sector')?"":"no_display") ?>"><?= $_SESSION["usuario"]["sect_nombre"] ?></div>
				</div>
			</div>
			<div class="h_full"></div>
			<button class="primario"><img src="assets/icons/accept.png">Modificar</button>
		</div>
	</div>
	<div class="facha">Tarea Tarea Tarea Tarea Tarea</div>
</div>



<script type="module">
import * as almac from "./scripts/almacenamiento.js";
import * as util from "./scripts/utilidades.js";
import * as dlt from "./scripts/delete_popup.js";
dlt.set_back_site("/tareas");

const campos = ["tar_nombre", "tar_descripcion", "tar_limite", "tar_asignado", "tar_sector" ];
var components = [];
const editando = "32453";

function resetear(){
	for(const elem of campos){
		almac.borrar_datos(elem + editando);
	}
}
if (<?= json_encode(str_contains($_SESSION["error"], "correctamente")) ?>){ resetear(); }
if (<?= json_encode($prev_error == "") ?>){ resetear(); }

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



/***************************/
/* ALARGAR CAMPOS DE TEXTO */
/***************************/
var title = document.getElementById("tar_nombre");
title.addEventListener("input",alargar);
function alargar(){
	title.style.height = title.scrollHeight + "px";
}
alargar();



/***********************/
/* SELECCIONAR USUARIO */
/***********************/
const usu_sect_links = <?= json_encode($_SESSION["USU_SECT_LINKS"]) ?>;
var comp_tar_asignado = components[campos.indexOf("tar_asignado")];
var comp_tar_sector = components[campos.indexOf("tar_sector")];
comp_tar_sector.addEventListener("input", sector_selected);
var prev_value = tar_sector.value;

function sector_selected(){
	for (const elem in usu_sect_links){
		var opt = document.getElementById("usu_id"+elem);
		opt.hidden = !(usu_sect_links[elem] == comp_tar_sector.value);

		if (prev_value !== tar_sector.value){
			comp_tar_asignado.value = "";
			prev_value = tar_sector.value;
		}
	}
}
sector_selected();
</script>

<div class="popup ocultar" id="dlt_popup">
	<div>
		<h1>¿Deseas borrar la tarea <?= $e_dat["tar_nombre"] ?>?</h1>
		<div class="desc">Esta acción no se puede deshacer.</div>
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<button class="primario" type="button" onclick="location.href='/TRY_borrar_tarea'"> <img src="assets/icons/delete.png"> Borrar</button>
		</div>
	</div>
</div>

<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>
</html>