<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title> Roles en FIRULAIS PANEL</title>
</head>
<body>
<div class="h">
	<div class="navparent">
		<div class="navbar">
			<img src="assets/FP_Icon.svg" alt="FP">
			<button class="nav_seleccionado"><img src="assets/icons/people.png" alt="Empleados"></button>
			<button><img src="assets/icons/chat.png" alt="Chat"></button>
			<button><img src="assets/icons/todo.png" alt="Quehaceres"></button>
			<button><img src="assets/icons/stats.png" alt="Estadísticas"></button>
			<button><img src="assets/icons/settings.png" alt="Configuración"></button>
		</div>
		<div class="navtitlesplacement">
			<div class="navtitles">
				<div class="logo">Firulais Panel</div>
				<div>Empleados</div>
				<div>Chat</div>
				<div>Quehaceres</div>
				<div>Estadisticas</div>
				<div>Configuración</div>
			</div>
		</div>
	</div>
	<div class="v">
		<div class="topbar">
			<img src="assets/icons/search.png" class="icon_sobreizq">
			<input type="text" placeholder="Buscar..." class="icon_debajizq">
			<select name="" id="">
				<option value="">Agrupar por sector</option>
			</select>
			<a class="secundario" href="anadir_sector"><img src="assets/icons/add.png" alt="+"> Añadir sector</a>
			<a class="primario" href="anadir_rol"><img src="assets/icons/add.png" alt="+"> Añadir rol</a>
		</div>
		<div class="view">
			<div class="content">
				<div class="h gap_partes">
					<h1 class="w_full">Sectores y roles</h1>
					<a href="/lista"><img src="assets/icons/people.png">Volver a empleados</a>
				</div>

				<?php 
					require_once "controllers/roles_controller.php";
					CONT_roles::listar_por_sectores_en_lista();
				?>

			</div>
		</div>
	</div>
</div>
<div class="facha">Sectores y roles</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>