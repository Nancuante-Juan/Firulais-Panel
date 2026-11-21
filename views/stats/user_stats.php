<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "core/utilidades.php";
require_once "views/tareas/VIST_tarea.php";
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Bienvenido a FIRULAIS PANEL</title>
</head>
<body>
<div class="navbar">
	<a class="logo">
		<img src="assets/FP_Icon.svg">
		<div>Firulais Panel</div>
	</a>
	<a class="nav_seleccionado">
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
					<div class="color_min">¡Bienvenido de vuelta,</div>
					<h1 class="w_full"><?= $_SESSION["usuario"]["usu_nombre_completo"] ?>!</h1>
				</div>
				<a href="/TRY_cerrar_sesion"><img src="assets/icons/exit.png"> Cerrar sesión</a>
			</div>

			<div class="v gap_partes">
				<h2>Jornada</h2>
				<div class="container">
					<div class="v gap_partes">
						<div class='v'>
							Has completado un 10% de tu Jornada.
							<div class="progress">
								<div style="width:10%;"></div>
							</div>
						</div>

						<div class="v color_min texto_peque">
							Llegaste 30 minutos tarde.<br/>
							Te tomaste 20 minutos de descanso.<br/>
							Te quedan 420 minutos de jornada.<br/>
						</div>
					</div>
				</div>
			</div>

			<div class="v gap_partes">
				<div class="h a_cen">
					<h2 class="w_full">Regresa al trabajo</h2>
					<a href="/tareas"><img src="assets/icons/right.png">Ver todas las tareas</a>
				</div>
				<div class="lista">
					<?php
						VIST_tarea::tarea_item([
							"tar_id" => 5,
							"tar_nombre" => "Ejemplo",
							"tar_asignado" => "empleado 1",
							"tar_limite" => "2026/10/5",
							"tar_descripcion" => "descripcion"
						]);
						VIST_tarea::tarea_item([
							"tar_id" => 5,
							"tar_nombre" => "Ejemplo",
							"tar_asignado" => "empleado 1",
							"tar_limite" => "2026/10/5",
							"tar_descripcion" => "descripcion"
						]);
						VIST_tarea::tarea_item([
							"tar_id" => 5,
							"tar_nombre" => "Ejemplo",
							"tar_asignado" => "empleado 1",
							"tar_limite" => "2026/10/5",
							"tar_descripcion" => "descripcion"
						]);
						VIST_tarea::tarea_item([
							"tar_id" => 5,
							"tar_nombre" => "Ejemplo",
							"tar_asignado" => "empleado 1",
							"tar_limite" => "2026/10/5",
							"tar_descripcion" => "descripcion"
						]);
					?>
				</div>
			</div>

			<div class="v gap_partes">
				<h2>Pases</h2>
				<div class="container">
					<div class="h">
						<div class="apretao izq"><div class="grad_fade"></div></div>
						<div class="calor">
							<?php
							for ($i = 1; $i <= 1000; $i++) {
								echo "<div class='dia'></div>";
							}
							?>
						</div>
						<div class="apretao der"><div class="grad_fade"></div></div>
						<div class="dias">
							<div>L</div>
							<div>M</div>
							<div>X</div>
							<div>J</div>
							<div>V</div>
						</div>
					</div>
				</div>
			</div>

			
			<div class="v gap_partes">
				<h2>Productividad</h2>
				<div class="container">
					<div class="h">
						<div class="apretao izq"><div class="grad_fade"></div></div>
						<div class="calor">
							<?php
							for ($i = 1; $i <= 1000; $i++) {
								echo "<div class='dia'></div>";
							}
							?>
						</div>
						<div class="apretao der"><div class="grad_fade"></div></div>
						<div class="dias">
							<div>L</div>
							<div>M</div>
							<div>X</div>
							<div>J</div>
							<div>V</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<div class="facha">Bienvenido</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>