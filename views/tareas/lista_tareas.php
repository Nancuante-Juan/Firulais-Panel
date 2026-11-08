<?php
require $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "core/utilidades.php";
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Empleados de FIRULAIS PANEL</title>
</head>
<body>
<div class="h">
	<div class="navparent">
		<div class="navbar">
			<img src="assets/FP_Icon.svg" alt="FP">
			<a href="/lista"><img src="assets/icons/people.png" alt="Empleados"></a>
			<a class="nav_seleccionado"><img src="assets/icons/todo.png" alt="Quehaceres"></a>
			<a href="/pases"><img src="assets/icons/stats.png" alt="Estadísticas"></a>
		</div>
		<div class="navtitlesplacement">
			<div class="navtitles">
				<div class="logo">Firulais Panel</div>
				<div>Empleados</div>
				<div>Quehaceres</div>
				<div>Estadisticas</div>
			</div>
		</div>
	</div>
	<div class="v">
		<div class="topbar">
			<form method="get" class="<?= isset($_GET["b"]) ? "" : "sin_buscar" ?>">
				<button type="submit"><img src="assets/icons/search.png"></button>
				<input type="text" id="b" name="b" placeholder="Buscar..." value="<?= UTIL::corr($_GET["b"]) ?>" autofocus onFocus="this.select()">
				<a class="borrar_btn" href="/lista" title="Borrar búsqueda"><img src="assets/icons/backspace.png" alt="Borrar"></a>
				<select class="autohide" id="t" name="t">
					<option value="" <?= $_GET["t"]=="" ? "selected":""?>>Buscar por tareas</option>
				</select>
			</form>
			<script>
				var buscado = <?= json_encode(isset($_GET["b"])) ?>;
				var deberia_redigir = buscado;
				var t = document.getElementById("t");
				var b = document.getElementById("b");
				b.addEventListener("input",escribio);
				t.addEventListener("input",cambio_tipo);
				
				function escribio() { deberia_redigir = false; }
				function cambio_tipo() {
					if (deberia_redigir){
						window.location.href = "/lista?b="+b.value+"&t="+t.value;
					}
				}
				
				addEventListener("keyup", exit);
				function exit(e){ if(e.code === "Escape"){ window.location.assign("/tareas"); }}
			</script>
			<a class="primario" href="anadir_usuario"><img src="assets/icons/add.png" alt="+"> Añadir empleado</a>
		</div>
		<div class="view">
			<div class="content">
				<h1 class="w_full">Tareas</h1>


			</div>
		</div>
	</div>
</div>
<div class="facha">Quehaceres</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>