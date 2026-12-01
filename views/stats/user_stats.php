<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "core/utilidades.php";
require_once "views/tareas/VIST_tarea.php";
require_once "views/stats/VIST_estadisticas.php";
require_once "controllers/usuarios_controller.php";

$usu_act = $_SESSION["usuario"]["usu_id"];
if(!empty($_POST["fuck_hash_id"])){
	$_SESSION["stat_revisando"] = $_SESSION["USU_REFS"][$_POST["fuck_hash_id"]];
} else {
	$_SESSION["stat_revisando"] = $usu_act;
}
$rev_usu = $_SESSION["stat_revisando"];

$usuario = CONT_usu::recuperar_usuario($rev_usu);

if (!SEX::ver_permiso_y_redigir("rol_pase_editar", $usuario["rol_sector"])){
	return;
}

VIST_sta::refrescar($rev_usu);

?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>FIRULAIS PANEL</title>
</head>
<body>
<div class="navbar">
	<a class="logo">
		<img src="assets/FP_Icon.svg">
		<div>Firulais Panel</div>
	</a>
	<a class="nav_seleccionado" href="/bienvenida">
		<img src="assets/icons/stats.png" alt="Estadísticas">
		<div>Estadisticas</div>
	</a>
	<a href="/tareas" tabindex="0">
		<img src="assets/icons/todo.png" alt="Quehaceres">
		<div>Quehaceres</div>
	</a>
	<a href="/lista" tabindex="0">
		<img src="assets/icons/people.png" alt="Empleados">
		<div>Empleados</div>
	</a>
	<div class="tint"></div>
</div>
<div class="h">
<div class="navplaceholder"></div>
<div class="v">
	<div class="view no_topbar">
		<div class="content">
			<div class="h a_cen">
				<div class="v w_full">
					<?php if($rev_usu == $usu_act): ?>
					<div class="color_min">¡Bienvenido de vuelta,</div>
					<h1 class="w_full"><?= $_SESSION["usuario"]["usu_nombre_completo"] ?>!</h1>
					<?php else: ?>
					<div class="color_min">Estadisticas de</div>
					<h1 class="w_full"><?= $usuario["usu_nombre_completo"] ?></h1>
					<?php endif; ?>
				</div>
				<?php if($rev_usu == $usu_act): ?>
				<a href="/TRY_cerrar_sesion"><img src="assets/icons/exit.png"> Cerrar sesión</a>
				<?php else: ?>
				<a href="/bienvenida"><img src="assets/icons/left.png">Ver estadisticas propias</a>
				<?php endif; ?>
			</div>

			<?php VIST_sta::jornada(); ?>

			<?php VIST_sta::calor_pases(); ?>
			
			<?php VIST_sta::calor_tareas(); ?>
		</div>
	</div>
</div>
</div>
<?php if($rev_usu == $usu_act): ?>
<div class="facha">Bienvenido</div>
<?php else: ?>
<div class="facha">Estadisticas</div>
<?php endif; ?>
<?php include("views/mensaje.php"); ?>
</body>
</html>