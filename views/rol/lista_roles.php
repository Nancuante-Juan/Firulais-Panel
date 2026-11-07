<?php
	require_once "controllers/roles_controller.php";
	require_once "controllers/sectores_controller.php";
	require_once "views/sector/VIST_sector.php";
	require_once "views/rol/VIST_rol.php";
?>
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
			<button><img src="assets/icons/todo.png" alt="Quehaceres"></button>
			<button><img src="assets/icons/stats.png" alt="Estadísticas"></button>
			<button><img src="assets/icons/settings.png" alt="Configuración"></button>
		</div>
		<div class="navtitlesplacement">
			<div class="navtitles">
				<div class="logo">Firulais Panel</div>
				<div>Empleados</div>
				<div>Quehaceres</div>
				<div>Estadisticas</div>
				<div>Configuración</div>
			</div>
		</div>
	</div>
	<div class="v">
		<div class="topbar">
			<form method="get" class="<?= isset($_GET["b"]) ? "" : "sin_buscar" ?>">
				<button type="submit"><img src="assets/icons/search.png"></button>
				<input type="text" name="b" id="b" placeholder="Buscar..." value="<?= htmlspecialchars($_GET["b"]) ?>" autofocus onFocus="this.select()">
				<select class="autohide" id="t" name="t">
					<option value="rol" <?= $_GET["t"]=="rol" ? "selected":""?>>Buscar rol</option>
					<option value="sector" <?= $_GET["t"]=="sector" ? "selected":""?>>Buscar sector</option>
					<option value="sector_norol" <?= $_GET["t"]=="sector_norol" ? "selected":""?>>Buscar sector - Ocultar roles </option>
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
						window.location.href = "/lista_roles?b="+b.value+"&t="+t.value;
					}
				}

				addEventListener("keyup", exit);
				function exit(e){ if(e.code === "Escape"){ window.location.assign("/lista_roles"); }}
			</script>
			<a class="secundario" href="anadir_sector"><img src="assets/icons/add.png" alt="+"> Añadir sector</a>
			<a class="primario" href="anadir_rol"><img src="assets/icons/add.png" alt="+"> Añadir rol</a>
		</div>
		<div class="view">
			<div class="content">
				<div class="h gap_partes a_cen">
					<h1 class="w_full"><?= $_GET["t"]=="sector_norol" ? "Sectores":"Sectores y roles"?></h1>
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
<div class="facha">Sectores y roles</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>