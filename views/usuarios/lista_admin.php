<?php
	require_once "controllers/usuarios_controller.php";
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
				<input type="text" id="b" name="b" placeholder="Buscar..." value="<?= htmlspecialchars($_GET["b"]) ?>" autofocus onFocus="this.select()">
				<a class="borrar_btn" href="/lista" title="Borrar búsqueda"><img src="assets/icons/backspace.png" alt="Borrar"></a>
				<select class="autohide" id="t" name="t">
					<option value="usu_nombre_completo" <?= $_GET["t"]=="usu_nombre_completo" ? "selected":""?>>Buscar por nombre completo</option>
					<option value="usu_nombre" <?= $_GET["t"]=="usu_nombre" ? "selected":""?>>Buscar por nombre de usuario</option>
					<option value="usu_dni" <?= $_GET["t"]=="usu_dni" ? "selected":""?>>Buscar por DNI</option>
					<option value="usu_tel" <?= $_GET["t"]=="usu_tel" ? "selected":""?>>Buscar por teléfono</option>
					<option value="usu_correo" <?= $_GET["t"]=="usu_correo" ? "selected":""?>>Buscar por correo</option>
					<option value="rol_nombre" <?= $_GET["t"]=="rol_nombre" ? "selected":""?>>Buscar por rol</option>
					<option value="sect_nombre" <?= $_GET["t"]=="sect_nombre" ? "selected":""?>>Buscar por sector</option>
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
					<a href="/lista_roles"><img src="assets/icons/permissions.png"> Administrar roles y sectores</a>
				</div>

				<?php
					VIS_usuario::listar_por_sector();
				?>

			</div>
		</div>
	</div>
</div>
<div class="facha">Empleados</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>

<?php
class VIS_usuario{
	public static function listar_por_sector():void{
		$lista = CONT_usu::listar_por_sector_en_lista();
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron usuarios con esa información</div>";
			return;
		}

		$prev_sector = -1;
		foreach ($lista as $elem){
			if ($prev_sector != $elem["sect_id"]){
				if ($prev_sector != -1){
					echo "</div></div>";
				}
				echo "
				<div class='v gap_partes'>
				<h2 class='w_full'>".$elem["sect_nombre"]."</h2>
				<div class='lista'>";
				$prev_sector = $elem["sect_id"];
			}

			echo "
			<div class='item'>
				<div class='vtext'>
					<div>".$elem["usu_nombre_completo"]."</div>
					<div class='texto_peque color_min'>".number_format($elem["usu_dni"],0," ", ".")." (".number_format($elem["usu_cuil"],0," ", ".").")</div>
				</div>
				<div class='vtext tert'>
					<div class='texto_peque color_min'>".$elem["rol_nombre"]."</div>
				</div>
				<div class='grupo h'>
					<a href='tel:+".$elem["usu_tel"]."' title='+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>
					<a href='mailto:".$elem["usu_correo"]."' title='".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>
				</div>
				<a href='anadir_usuario?e=".$elem["usu_id"]."'><img src='assets/icons/edit.png'></a>
			</div>";
		}
		
		echo "</div></div>";
	}
}