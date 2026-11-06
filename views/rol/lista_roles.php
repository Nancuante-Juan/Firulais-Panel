<?php
	require_once "controllers/roles_controller.php";
	require_once "controllers/sectores_controller.php";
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
						VIS_roles::listar_roles($t);
						break;
					case "sector":
						VIS_roles::listar_roles($t);
						break;
					case "sector_norol":
						VIS_sectores::listar_sectores();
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

<?php
class VIS_roles {
	public static function listar_roles(string $t):void{
		$lista = CONT_roles::listar_por_sectores_en_lista($t);
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron ".$t."es con ese nombre</div>";
			return;
		}
		$sectores_ya_mostrados = [];
		$prev_sector = -1;
		foreach ($lista as $elem){
			if ($prev_sector != $elem["sect_id"]){
				if ($prev_sector != -1){ echo "</div></div>";}
				echo "
				<div class='v gap_partes'>
				<div class='h gap_partes a_cen'>
					<div class='v w_full'>
						<h2>".$elem["sect_nombre"]."</h2>
						<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
					</div>
					<a href='anadir_sector?e=".$elem["sect_id"]."'><img src='assets/icons/edit.png'></a>
				</div>
				<div class='lista'>";
				$sectores_ya_mostrados[] = ($elem["sect_id"]);
				$prev_sector = $elem["sect_id"];
			}

			echo "
			<div class='item'>
				<div class='vtext'>
					<div>".$elem["rol_nombre"]."</div>
				</div>
				<a href='anadir_rol?e=".$elem["rol_id"]."'><img src='assets/icons/edit.png'></a>
			</div>";
		}
		echo "</div></div>";

		if ($t == "sector"){return;}

		# SECTORES SIN MOSTRAR
		$lista_sectores = CONT_sect::listar();
		foreach ($lista_sectores as $elem){
			if (in_array($elem["sect_id"], $sectores_ya_mostrados)) { continue; }

			echo "
			<div class='h gap_partes a_cen'>
				<div class='v w_full'>
					<h2>".$elem["sect_nombre"]."</h2>
					<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
				</div>
				<a href='anadir_sector?e=".$elem["sect_id"]."'><img src='assets/icons/edit.png'></a>
			</div>";
		}
		
	}
}

class VIS_sectores {
	public static function listar_sectores():void{
		$lista = CONT_sect::listabusca_sectores();
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron sectores con ese nombre</div>";
			return;
		}
		
		echo "<div class='lista'>";
		foreach ($lista as $elem){
			echo "
			<div class='item'>
				<div class='vtext'>
					<div>".$elem["sect_nombre"]."</div>
				</div>
				<div class='vtext tert'>
					<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
				</div>
				<a href='anadir_sector?e=".$elem["sect_id"]."'><img src='assets/icons/edit.png'></a>
			</div>";
		}
		echo "</div>";
	}
}