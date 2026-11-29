<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "core/utilidades.php";
require_once "controllers/sesiones_controller.php";
require_once "views/tareas/VIST_tarea.php";
require_once "views/usuarios/VIST_usu.php";
require_once "views/sector/VIST_sector.php";

if ((empty($_SESSION["EDIT_SECT"])) || ($_SESSION["EDIT_SECT"] == -99)){
	$_SESSION["EDIT_SECT"] = $_SESSION["usuario"]["rol_sector"];
}

if (!empty($_POST["ver_sector"])){
	if(key_exists($_POST["ver_sector"], $_SESSION["SECT_REFS"])){
		$_SESSION["EDIT_SECT"] = $_SESSION["SECT_REFS"][$_POST["ver_sector"]];
	}
}

$_SESSION["EDIT_TAR"] = -99;

?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="icon" href="assets/FP_Icon.svg">
	<title>Empleados de FIRULAIS PANEL</title>
</head>
<body>
<div class="navbar">
	<a class="logo">
		<img src="assets/FP_Icon.svg">
		<div>Firulais Panel</div>
	</a>
	<a href="/bienvenida" tabindex="0">
		<img src="assets/icons/stats.png" alt="Estadísticas">
		<div>Estadisticas</div>
	</a>
	<a class="nav_seleccionado">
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
		<div class="topbar">
			<form method="get" class="<?= isset($_GET["b"]) ? "" : "sin_buscar" ?>">
				<button type="submit"><img src="assets/icons/search.png"></button>
				<input type="text" id="b" name="b" placeholder="Buscar..." value="<?= UTIL::corr($_GET["b"]) ?>" autofocus onFocus="this.select()">
				<a class="borrar_btn" href="/lista" title="Borrar búsqueda"><img src="assets/icons/backspace.png" alt="Borrar"></a>
				<select class="autohide" id="t" name="t">
					<option value="tar_nombre" <?= $_GET["t"]=="tar_nombre" ? "selected":""?>>Buscar por nombre</option>
					<option value="tar_descripcion" <?= $_GET["t"]=="tar_descripcion" ? "selected":""?>>Buscar por descripción</option>
					<option value="usu_nombre_completo" <?= $_GET["t"]=="usu_nombre_completo" ? "selected":""?>>Buscar por c. asignado</option>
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
						window.location.href = "/tareas?b="+b.value+"&t="+t.value;
					}
				}
				
				addEventListener("keyup", exit);
				function exit(e){ if(e.code === "Escape"){ window.location.assign("/tareas"); }}
			</script>
		</div>
		<div class="view">
			<div class="content big_ass_padding">
				<div class="h a_cen">
					<h1 class="w_full">Tareas</h1>
					<?php if(SEX::perm_es("rol_tare_editar", "todos")): ?>
					<form action="/tareas" method="post">
						<select onchange="this.form.submit()" name="ver_sector" id="ver_sector">
							<?php 
								$sector = $_SESSION["usuario"]["rol_sector"];
								if (!empty($_SESSION["EDIT_SECT"])){
									$sector = $_SESSION["EDIT_SECT"];
								}
								VIST_sector::listar_sectores_como_opciones_bien_hecho($sector); 
							?>
						</select>
					</form>
					<?php endif; ?>
				</div>

				
				<?php if(!SEX::perm_es("rol_tare_editar", "no")): ?>
				<form action="TRY_anadir_tarea" method="post" class="tarea_rapida">
					<div class="v nombres">
						<input type="text" placeholder="Título..." name="tar_nombre" id="tar_nombre" required maxlength="62">
						<textarea name="tar_descripcion" id="tar_descripcion" placeholder="Descripción..." rows="3" maxlength="5999"></textarea>
					</div>
					<div class="tools">
						<input type="datetime-local" name="tar_limite" id="tar_limite" required>
						<select name="tar_asignado" id="tar_asignado">
							<option value="">── Sin asignar ──</option>
							<?php VIST_usu::listar_como_opciones_para_tareas( $_SESSION["EDIT_SECT"] ) ?>
						</select>
						<div class="w_full"></div>
						<button class="primario"><img src="assets/icons/down.png"> Añadir</button>
					</div>
				</form>
				
				<script type="module">
				import * as almac from "./scripts/almacenamiento.js";
				import * as util from "./scripts/utilidades.js";
				
				const campos = ["tar_nombre", "tar_descripcion", "tar_limite" ];
				var components = [];
				
				function resetear(){
					for(const elem of campos){
						almac.borrar_datos(elem + "-99");
					}
				}
				if (<?= json_encode(str_contains($_SESSION["error"], "correctamente")) ?>){ resetear(); }
				
				for(const elem of campos){
					var comp = document.getElementById(elem);
					components.push(comp);
					comp.value = util.corr(almac.obtener_datos(elem + "-99", comp.value));
					comp.addEventListener("input",guardar);
				}
				
				function guardar(){
					var i = 0;
					for(const elem of components){
						almac.guardar_datos(campos[i] + "-99", elem.value);
						i++;
					}
				}

				var desc = document.getElementById("tar_descripcion");
				desc.addEventListener("input",alargar);
				function alargar(){
					desc.style.height = desc.scrollHeight + "px";
				}
				alargar();
				</script>
				<?php endif; ?>
				
				
				<?php
					VIST_tarea::listar();
				?>
			</div>
		</div>
	</div>
</div>

<div class="username">
	<?= $_SESSION["usuario"]["usu_nombre_completo"] ?>
</div>
<div class="facha">Quehaceres</div>
<?php include("views/mensaje.php"); ?>
</body>
</html>