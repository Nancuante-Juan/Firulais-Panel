<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once "core/walls.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/tareas_controller.php";

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";

if (empty($_POST["fuck_hash_id"])){
	$_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return;
}
if (!key_exists($_POST["fuck_hash_id"], $_SESSION["TAR_REFS"])){
	$_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return;
}
$_SESSION["EDIT_TAR"] = $_SESSION["TAR_REFS"][$_POST["fuck_hash_id"]];
$rid = $_POST["fuck_hash_id"];
$e_id = $_SESSION["EDIT_TAR"];
UTIL::revisar_int($e_id, "el ID del rol");
if ($_SESSION["error"] != ""){ header('Location: /tareas'); return; }
$e_dat = CONT_tar::tarea_compleja_especifica($e_id);
if ($e_dat == []){ $_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; header('Location: /tareas'); return; }

if (!SEX::perm_es("rol_tare_editar", "todos")){
	if ($_SESSION["usuario"]["rol_sector"] != $e_dat["tar_sector"]){
		$_SESSION["error"] .= "ERROR: no tienes acceso a esta tarea.<br/>"; header('Location: /tareas'); return;
	}
}

$ests = [
	"incompleto"      => "INCOMPLETO",
	'sin_iniciar'     => "Sin iniciar",
	'en_proceso'      => "En proceso",
	'para_evaluacion' => "Para evaluación",
	'completo'        => "Completo"
];


$puede_mod_estado = true;
if(SEX::perm_es("rol_tare_editar", "no")){
	if (($e_dat["tar_asignado"] != $_SESSION["usuario"]["usu_id"]) && !empty($e_dat["tar_asignado"])){
		$puede_mod_estado = false;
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
	<title>Tarea de FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<div class="pantalla p_tarea">
	<div class="h j_beetw a_cen" style="gap:1.6rem;">
		<h1 class="w_full"><?= $e_dat["tar_nombre"] ?></h1>
		<a href="/tareas" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="h gap_margen w_full">
		<div class="v lat_izq">
			<div class="apretao arr"><div class="grad_fade"></div></div>
			<div class="seccion desc">
				<?php if(empty($e_dat["tar_descripcion"])):?>
					<i class="color_min"> La tarea no tiene descripción. </i>
				<?php else: ?>
					<?= str_replace("\n","<br/>",$e_dat["tar_descripcion"]) ?>
				<?php endif; ?>
			</div>
			<div class="apretao aba"><div class="grad_fade"></div></div>
		</div>
		<div class="seccion info">
			<div class="v w_full">
				<label for="tar_estado">Estado:</label>
				<?php if($puede_mod_estado): ?>
					<form action='TRY_modestado_tarea' method='post' class="h a_cen w_full">
						<img src="assets/icons/todo.png" class="icon_sobreizq">
						<select onchange='this.form.submit()' name='tar_estado' id ='tar_estado' class="icon_debajizq w_full">
							<option value='sin_iniciar'     <?= $e_dat["tar_estado"]=='sin_iniciar'?"selected":""     ?> >Sin iniciar</option>
							<option value='en_proceso'      <?= $e_dat["tar_estado"]=='en_proceso'?"selected":""      ?> >En proceso...</option>
							<option value='para_evaluacion' <?= $e_dat["tar_estado"]=='para_evaluacion'?"selected":"" ?> >Para evaluación</option>
							<option value='completo'        <?= $e_dat["tar_estado"]=='completo'?"selected":""        ?> >Completo</option>
						</select>
						<input type='text' value='<?= $rid ?>' class='fuckthisshit' name='fuck_hash_id' id='fuck_hash_id'>
					</form>
				<?php else: ?>
					<div class="h a_cen">
						<img src="assets/icons/todo.png" class="icon_sobreizq">
						<div class="elem disabled def_padd w_full icon_debajizq cut_text"><?= $ests[$e_dat["tar_estado"]] ?></div>
					</div>
				<?php endif; ?>
			</div>
			<div class="v w_full">
				<label>Fecha límite:</label>
				<div class="h a_cen">
					<img src="assets/icons/alarm.png" class="icon_sobreizq">
					<div class="elem disabled def_padd w_full icon_debajizq cut_text"><?= UTIL::fecha_hora($e_dat["tar_limite"]) ?></div>
				</div>
			</div>
			<div class="v w_full">
				<label>Asignado:</label>
				<div class="h a_cen">
					<img src="assets/icons/user.png" class="icon_sobreizq">
					<div class="elem disabled def_padd w_full icon_debajizq cut_text"><?= empty($e_dat["usu_nombre_completo"])?"Sin asignar":$e_dat["usu_nombre_completo"] ?></div>
				</div>
			</div>
			<div class="v w_full">
				<label>Sector:</label>
				<div class="h a_cen">
					<img src="assets/icons/room.png" class="icon_sobreizq">
					<div class="elem disabled def_padd w_full icon_debajizq cut_text"><?= $e_dat["sect_nombre"] ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="facha">Tarea Tarea Tarea Tarea Tarea</div>
	<script>
	addEventListener("keyup", exit);
	function exit(e) { if(e.code === "Escape"){ 
		window.location.assign("/tareas");
	}}
	</script>
</div>
</div>

<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>
</html>