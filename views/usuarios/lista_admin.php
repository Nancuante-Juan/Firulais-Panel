<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "controllers/usuarios_controller.php";
require_once "controllers/sesiones_controller.php";
require_once "views/usuarios/VIST_usu.php";
require_once "core/utilidades.php"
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
			<a class="nav_seleccionado"><img src="assets/icons/people.png" alt="Empleados"></a>
			<a href="/tareas"><img src="assets/icons/todo.png" alt="Quehaceres"></a>
			<a href="/pases"><img src="assets/icons/stats.png" alt="Estadísticas"></a>
			<a class="ultimo" href="/TRY_cerrar_sesion"><img src="assets/icons/exit.png" alt="Estadísticas"></a>
		</div>
		<div class="navtitlesplacement">
			<div class="navtitles">
				<div class="logo">Firulais Panel</div>
				<div>Empleados</div>
				<div>Quehaceres</div>
				<div>Estadisticas</div>
				<div class="ultimo">Cerrar sesión</div>
			</div>
		</div>
	</div>
	<div class="v">
		<div class="topbar">
			<form method="get" class="<?= isset($_GET["b"]) ? "" : "sin_buscar" ?>">
				<button type="submit"><img src="assets/icons/search.png"></button>
				<input type="text" id="b" name="b" placeholder="Buscar..." value="<?= UTIL::corr($_GET["b"]) ?>" autofocus onFocus="this.select()">
				<?php if($_GET["b"] != ""): ?>
				<a class="borrar_btn" href="/lista" title="Borrar búsqueda"><img src="assets/icons/backspace.png" alt="Borrar"></a>
				<?php endif; ?>
				<select id="t" name="t">
					<option value="usu_nombre_completo" <?= $_GET["t"]=="usu_nombre_completo" ? "selected":""?>>Buscar por nombre completo</option>
					<option value="usu_nombre" <?= $_GET["t"]=="usu_nombre" ? "selected":""?>>Buscar por nombre de usuario</option>
					<option value="usu_dni" <?= $_GET["t"]=="usu_dni" ? "selected":""?>>Buscar por DNI</option>
					<option value="usu_tel" <?= $_GET["t"]=="usu_tel" ? "selected":""?>>Buscar por teléfono</option>
					<option value="usu_correo" <?= $_GET["t"]=="usu_correo" ? "selected":""?>>Buscar por correo</option>
					<option value="rol_nombre" <?= $_GET["t"]=="rol_nombre" ? "selected":""?>>Buscar por rol</option>
					<?php if(SEX::perm_es("rol_empl_editar", "todos")): ?>
					<option value="sect_nombre" <?= $_GET["t"]=="sect_nombre" ? "selected":""?>>Buscar por sector</option>
					<?php endif; ?>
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
				function exit(e){ if(e.code === "Escape"){ window.location.assign("/lista"); }}
			</script>
			<a class="primario" href="anadir_usuario"><img src="assets/icons/add.png" alt="+"> Añadir empleado</a>
		</div>
		<div class="view">
			<div class="content">
				<div class="h gap_partes a_cen">
					<h1 class="w_full">Empleados</h1>
					<?php if(!SEX::perm_es("rol_empl_editar", "no")): ?>
					<a href="/lista_roles"><img src="assets/icons/permissions.png"> Administrar roles</a>
					<?php endif; ?>
				</div>

				<?php
					VIST_usu::listar_por_sector();
				?>

			</div>
		</div>
	</div>
</div>
<div class="username">
	¡Buenas, <?= $_SESSION["usuario"]["usu_nombre_completo"] ?>!
</div>
<div class="facha">Empleados</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>