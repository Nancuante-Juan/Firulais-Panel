<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "controllers/roles_controller.php";
require_once "controllers/sectores_controller.php";
require_once "controllers/sesiones_controller.php";
require_once "views/sector/VIST_sector.php";
require_once "views/rol/VIST_rol.php";
require_once "core/utilidades.php";

if(SEX::perm_es("rol_empl_editar", "no")){ $_SESSION["error"] .= "ERROR: no tienes permiso para ver los roles.<br/>"; header('Location: /lista'); return; }
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Roles en FIRULAIS PANEL</title>
</head>
<body>
<div class="h">
	<div class="navparent">
		<div class="navbar">
			<img src="assets/FP_Icon.svg" alt="FP">
			<a href="/lista" class="nav_seleccionado"><img src="assets/icons/people.png" alt="Empleados"></a>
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
				<input type="text" name="b" id="b" placeholder="Buscar..." value="<?= UTIL::corr($_GET["b"]) ?>" autofocus onFocus="this.select()">
				<?php if($_GET["b"] != ""): ?>
				<a class="borrar_btn" href="/lista_roles" title="Borrar búsqueda"><img src="assets/icons/backspace.png" alt="Borrar"></a>
				<?php endif; ?>
				<?php if(SEX::perm_es("rol_empl_editar", "todos")): ?>
				<select id="t" name="t">
					<option value="rol" <?= $_GET["t"]=="rol" ? "selected":""?>>Buscar rol</option>
					<option value="sector" <?= $_GET["t"]=="sector" ? "selected":""?>>Buscar sector</option>
					<option value="sector_norol" <?= $_GET["t"]=="sector_norol" ? "selected":""?>>Buscar sector - Ocultar roles </option>
				</select>
				<?php endif; ?>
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
						window.location.href = "/lista_roles?b="+b.value+"&t="+t.value;
					}
				}

				addEventListener("keyup", exit);
				function exit(e){ if(e.code === "Escape"){ window.location.assign("/lista_roles"); }}
			</script>
			
			<?php if(SEX::perm_es("rol_empl_editar", "todos")): ?>
			<a class="secundario" href="anadir_sector"><img src="assets/icons/add.png" alt="+"> Añadir sector</a>
			<?php endif; ?>
			<a class="primario" href="anadir_rol"><img src="assets/icons/add.png" alt="+"> Añadir rol</a>
		</div>
		<div class="view">
			<div class="content">
				<div class="h gap_partes a_cen">
					<h1 class="w_full">
					<?php if(!SEX::perm_es("rol_empl_editar", "todos")): ?>
						Roles
					<?php elseif($_GET["t"]=="sector_norol"): ?>
						Sectores
					<?php else: ?>
						Sectores y roles
					<?php endif; ?>
					</h1>
					<a href="/lista"><img src="assets/icons/people.png">Volver a empleados</a>
				</div>

				<?php
				$t = "rol";
				
				if (isset($_GET["t"])){
					if (!empty($_GET["t"])){
						$TIPOS = ["rol","sector","sector_norol"];
						if (in_array($_GET["t"],$TIPOS)){
							$t = $_GET["t"];
						}
					}
				}
				if(!SEX::perm_es("rol_empl_editar", "todos")){ $t = "rol"; }

				switch ($t){
					case "rol":
						VIST_rol::listar_roles($t);
						break;
					case "sector":
						VIST_rol::listar_roles($t);
						break;
					case "sector_norol":
						VIST_sector::listar_sectores();
						break;
				}
				?>

			</div>
		</div>
	</div>
</div>
<div class="username">
	¡Buenas, <?= $_SESSION["usuario"]["usu_nombre_completo"] ?>!
</div>
<div class="facha">
<?php if(!SEX::perm_es("rol_empl_editar", "todos")): ?>
	Roles Roles Roles
<?php elseif($_GET["t"]=="sector_norol"): ?>
	Sectores Sectores
<?php else: ?>
	Sectores y roles
<?php endif; ?>
</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>