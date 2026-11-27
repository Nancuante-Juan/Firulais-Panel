<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

include_once "core/walls.php";
require_once "controllers/sectores_controller.php";
require_once "controllers/usuarios_controller.php";
require_once "controllers/roles_controller.php";
require_once "views/sector/VIST_sector.php";
require_once "views/rol/VIST_rol.php";
require_once "controllers/sesiones_controller.php";

if (!empty($_POST["fuck_hash_id"])){
	if (key_exists($_POST["fuck_hash_id"], $_SESSION["USU_REFS"])){
		$_SESSION["EDIT_USU"] = $_SESSION["USU_REFS"][$_POST["fuck_hash_id"]];
	}
}

$e_id = empty($_SESSION["EDIT_USU"])?-99:$_SESSION["EDIT_USU"];
$editando = $e_id > 0;
$e_dat = [
	"usu_id"      => "",
	"usu_nombre"  => "",
	"usu_contra"  => "",
	"usu_rol"     => "",
	"usu_nombre_completo" => "",
	"usu_dni"     => "",
	"usu_cuil"    => "",
	"usu_tel"     => "",
	"usu_correo"  => "",
	"rol_id"      => "",
	"rol_nombre"  => "",
	"rol_sector"  => "",
	"sect_id"     => "",
	"sect_nombre" => "",
	"sect_ubicac" => "",
	"usu_entrada" => "00:00",
	"usu_salida"  => "00:00"
];

$prev_error = $_SESSION["error"];
$_SESSION["error"] = "";
$result_url = "TRY_anadir_usuario";
if ($editando){
	UTIL::revisar_int($e_id, "el ID del usuario");
	if ($_SESSION["error"] != ""){
		header('Location: /lista');
		return;
	}
	$result_url = "TRY_modificar_usuario";
	$e_dat = CONT_usu::recuperar_usuario($e_id);
	if ($e_dat == []){
		$_SESSION["error"] .= "ERROR: el usuario no existe.<br/>";
		header('Location: /lista');
		return;
	}
}

if (!SEX::ver_permiso_y_redigir("rol_empl_editar", intval($e_dat["rol_sector"]), $editando)) { return; }
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_anadir.css">
	<style> body { background-image: url(<?= get_wall() ?>); } </style>
	<link rel="icon" href="assets/FP_Icon.svg">
	<title><?= $editando ? "Modificar" : "Añadir"?> usuario de FIRULAIS PANEL</title>
</head>
<body>
<div class="filtro">
<form action="<?= $result_url ?>" method="post" class="pantalla" autocomplete="off">
	<div class="h j_beetw a_cen" style="gap:1.6rem;">
		<h1 class="w_full"><?= $editando ? "Modificar" : "Añadir"?> usuario</h1>
		<?= $editando ? "<button type='button' class='cerrar_btn' id='dlt_popup_show'><img src='assets/icons/delete.png' alt='Eliminar'></button>" : ""?>
		<a href="/lista" class="cerrar_btn"><img src="assets/icons/close.png" alt="X Cerrar"></a>
	</div>
	<div class="main_h gap_margen h_full">
		<div class="seccion w_full">
			<h2>Datos personales</h2>
			<div class="v gap_partes">
				<div class="v">
					<label for="usu_nomb_comp">Apellido y nombre completo:</label>
					<div class="h a_cen">
						<img src="assets/icons/user.png" class="icon_sobreizq">
						<input id="usu_nomb_comp" name="usu_nomb_comp" type="text" maxlength="62" value="<?= UTIL::corr($e_dat["usu_nombre_completo"]) ?>" class="icon_debajizq w_full" required autofocus>
					</div>
				</div>
				<div class="v">
					<label for="usu_dni">DNI:</label>
					<div class="h a_cen">
						<img src="assets/icons/dni.png" class="icon_sobreizq">
						<input id="usu_dni" name="usu_dni" type="text" inputmode="numeric" pattern="[0-9]*" minlength="8" maxlength="8" value="<?= UTIL::corr($e_dat["usu_dni"]) ?>" required class="icon_debajizq w_full">
					</div>
				</div>
				<div class="v">
					<label for="usu_cuil">CUIL:</label>
					<div class="h a_cen">
						<img src="assets/icons/cuil.png" class="icon_sobreizq">
						<input id="usu_cuil" name="usu_cuil" type="text" inputmode="numeric" pattern="[0-9]*" minlength="11" maxlength="11" value="<?= UTIL::corr($e_dat["usu_cuil"]) ?>" class="icon_debajizq w_full" required>
					</div>
				</div>
				<div class="v">
					<label for="usu_telef">Teléfono:</label>
					<div class="h a_cen">
						<img src="assets/icons/call.png" class="icon_sobreizq">
						<input id="usu_telef" name="usu_telef" type="tel" inputmode="numeric" pattern="[0-9]*" minlength="6" maxlength="14" value="<?= $e_dat["usu_tel"] == 0 ? "":UTIL::corr($e_dat["usu_tel"]) ?>" class="icon_debajizq w_full">
					</div>
				</div>
				<div class="v">
					<label for="usu_correo">Correo electrónico:</label>
					<div class="h a_cen">
						<img src="assets/icons/mail.png" class="icon_sobreizq">
						<input id="usu_correo" name="usu_correo" type="email" maxlength="254" value="<?= UTIL::corr($e_dat["usu_correo"]) ?>" class="icon_debajizq w_full">
					</div>
				</div>
				<div class="h gap_partes a_cen">
					<div class="v w_full">
						<label for="usu_entrada">Hora de entrada:</label>
						<div class="h a_cen">
							<img src="assets/icons/right.png" class="icon_sobreizq">
							<input id="usu_entrada" name="usu_entrada" type="time" value="<?= UTIL::hora($e_dat["usu_entrada"]) ?>" step="60" class="icon_debajizq w_full" required>
						</div>
					</div>
					<div class="texto_no_separar">
					> > >
					</div>
					<div class="v w_full">
						<label for="usu_salida">Hora de salida:</label>
						<div class="h a_cen">
							<img src="assets/icons/left.png" class="icon_sobreizq">
							<input id="usu_salida" name="usu_salida" type="time" value="<?= UTIL::hora($e_dat["usu_salida"]) ?>" step="60" class="icon_debajizq w_full" required>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="v gap_margen w_full">
			<div class="seccion">
				<h2>Inicio de sesión</h2>
				<div class="v gap_partes">
					<div class="v">
						<label for="usu_nombre">Nombre de usuario (generado automáticamente):</label>
						<div class="h a_cen">
							<img src="assets/icons/enter_user.png" class="icon_sobreizq">
							<input id="usu_nombre" name="usu_nombre" type="text" class="w_full icon_debajizq" value="<?= UTIL::corr($e_dat["usu_nombre"]) ?>" required>
						</div>
					</div>
					<div class="v">
						<label for="usu_contra">Contraseña:</label>
						<div class="h a_cen">
							<img src="assets/icons/password.png" class="icon_sobreizq">
							<div class="h grupo w_full">
								<input id="usu_contra" name="usu_contra" type="text" class="w_full icon_debajizq" placeholder="<?= UTIL::corr($e_dat["usu_contra"]) != '' ? 'La contraseña no se ha modificado' : '' ?>">
								<button type="button" id="pass_btn"><img src="assets/icons/retry.png" style="width: 1.6rem;" alt="Reintentar"></button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="h gap_partes">
				<div class="seccion w_full rol_corto">
					<h2>Equipo y permisos</h2>
					<div class="v gap_partes w_full">
						<div class="v <?= SEX::perm_es("rol_empl_editar",'sector')?"no_display":"" ?>">
							<label for="usu_sector">Sector:</label>
							<div class="h a_cen">
								<img src="assets/icons/room.png" class="icon_sobreizq">
								<select class="icon_debajizq w_full" name="usu_sector" id="usu_sector" required>
									<option value="" hidden>── Elige una opción ──</option>
									<?php 
										VIST_sector::listar_sectores_como_opciones(UTIL::corr($e_dat["rol_sector"]));
									?>
									<option disabled>────────────────────</option>
									<option value="+">+ Nuevo sector</option>
								</select>
							</div>
						</div>
						<div class="v <?= SEX::perm_es("rol_empl_editar",'sector')?"":"no_display" ?>">
							<label for="usu_sector">Sector:</label>
							<div class="h a_cen">
								<img src="assets/icons/room.png" class="icon_sobreizq">
								<div class="elem disabled def_padd w_full icon_debajizq cut_text"><?= $_SESSION["usuario"]["sect_nombre"] ?></div>
							</div>
						</div>
						<div class="v">
							<label for="usu_rol">Rol:</label>
							<div class="h a_cen">
								<img src="assets/icons/job.png" class="icon_sobreizq">
								<select class="icon_debajizq w_full" name="usu_rol" id="usu_rol" required>
									<option value="" id="sinsector" hidden>── Elige un sector ──</option>
									<option value="" id="norolselected" hidden>── Sector sin roles ──</option>
									<?php 
										VIST_rol::listar_roles_como_opciones(UTIL::corr($e_dat["usu_rol"]));
									?>
									<option disabled>────────────────────</option>
									<option value="+">+ Nuevo rol</option>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="v w_full texto_peque color_min" id="perm_info">
					Selecciona un sector primero.
				</div>
			</div>
			
		</div>
	</div>

	<div class="h j_end a_end">
		<button type="submit" class="primario">
			<img src="assets/icons/accept.png">
			<?= $editando ? "Modificar" : "Añadir"?>
		</button>
	</div>
	<div class="facha"><?= $editando ? "Modificar usuario" : "Añadir usuario"?></div>
</form>
</div>

<div class="popup ocultar" id="dlt_popup">
	<div>
		<?php if ($_SESSION["usuario"]["usu_id"] == $e_id): ?>
			<h1>¡¿Deseas <i>BORRARTE</i> a <i>TI MISMO</i>?!</h1>
			<div class='desc'><i>Tú eres el usuario al que estas intentando borrar</i> ¿Enserio deseas hacerlo?<br/> Si lo haces, se cerrará sesión automáticamente y no podrás volver a acceder a Firulais Panel NUNCA.</div>
		<?php else: ?>
			<h1>¿Deseas borrar al usuario <?= $e_dat["usu_nombre_completo"]?>?</h1>
			<div class='desc'>Esta acción no se puede deshacer.</div>
		<?php endif; ?>
		
		<div class="h gap_partes">
			<button type="button" id="dlt_popup_hide"> <img src="assets/icons/undo.png"> Cancelar</button>
			<button class="primario" onclick="location.href='/TRY_borrar_usuario'"><img src="assets/icons/delete.png"> Borrar</button>
		</div>
	</div>
</div>
</html>


<script type="module">
	import * as almac from "./scripts/almacenamiento.js";
	import * as gen from "./scripts/genrandom.js";
	import * as dlt from "./scripts/delete_popup.js";
	import * as util from "./scripts/utilidades.js";
	
	const editando = <?= json_encode($e_id) ?>; //pasar el id crudo es una vulnerabilidad, lo sabemos
	
	const campos = ["usu_nomb_comp", "usu_dni", "usu_cuil", "usu_telef", "usu_correo", "usu_nombre", "usu_contra", "usu_sector", "usu_rol", "usu_entrada", "usu_salida"];
	var components = [];
	
	function resetear(){
		for(const elem of campos){
			almac.borrar_datos(elem + editando);
		}
	}
	if (<?= json_encode(str_contains($prev_error, "correctamente")) ?>){ resetear(); }
	if (<?= json_encode($prev_error == "") ?> && editando > 0){ resetear(); }
	
	for(const elem of campos){
		var comp = document.getElementById(elem);
		components.push(comp);
		comp.value = util.corr(almac.obtener_datos(elem + editando, comp.value));
		comp.addEventListener("input",guardar);
	}
	
	function guardar(){
		var i = 0;
		for(const elem of components){
			almac.guardar_datos(campos[i] + editando, elem.value);
			i++;
		}
	}
	
	

 

	/************************/
	/* GENERACION ALEATORIA */
	/************************/

	function gen_contra(){
		components[campos.indexOf("usu_contra")].value = gen.regenerar_contra();
		guardar();
	}
	function gen_nombre(){
		components[campos.indexOf("usu_nombre")].value = gen.regenerar_nombre(components[campos.indexOf("usu_nomb_comp")].value);
	}
	document.getElementById("pass_btn").addEventListener("click",gen_contra)
	if (editando === -99) {
		if (<?= json_encode(!str_contains($prev_error,"ERROR")) ?>){
			gen_contra();
		}
		components[campos.indexOf("usu_nomb_comp")].addEventListener("input",gen_nombre);
	}



	/***************/
	/* SELECCIONES */
	/***************/
	components[campos.indexOf("usu_sector")].addEventListener("input",sector_selected);
	components[campos.indexOf("usu_rol")].addEventListener("input",rol_selected);

	const lista_roles = <?= json_encode(VIST_rol::$lista_roles) ?>;

	const solo_mismo_sector = <?= json_encode(SEX::perm_es("rol_empl_editar", 'sector')) ?>;
	if (solo_mismo_sector){
		components[campos.indexOf("usu_sector")].value = <?= json_encode($_SESSION["usuario"]["rol_sector"]) ?>;
	}
	
	function sector_selected(autoseleccionar = true){
		console.log(components[campos.indexOf("usu_sector")].value);
		components[campos.indexOf("usu_rol")].disabled = components[campos.indexOf("usu_sector")].value === "";
		if (components[campos.indexOf("usu_sector")].value === "+") {
			window.location.href = "/anadir_sector";
			return;
		}

		var encontro_rol = false;
		if (!autoseleccionar){ encontro_rol = true; }
		for (const elem of lista_roles){
			document.getElementById("rol_id"+elem.rol_id).hidden = !(elem.rol_sector == components[campos.indexOf("usu_sector")].value);

			if ((document.getElementById("rol_id"+elem.rol_id).hidden === true) && document.getElementById("rol_id"+elem.rol_id).selected === true){
				document.getElementById("rol_id"+elem.rol_id).selected = true;
				encontro_rol = false;
			}

			if (!autoseleccionar){ continue; }
			if (elem.rol_sector == components[campos.indexOf("usu_sector")].value){
				if (!encontro_rol){
					document.getElementById("rol_id"+elem.rol_id).selected = true;
				}
				encontro_rol = true;
			}
		}
		if (!encontro_rol){
			document.getElementById("norolselected").selected = true;
		}
		if (components[campos.indexOf("usu_sector")].value == ""){
			document.getElementById("sinsector").selected = true;
		}
		rol_selected();
	}

	function rol_selected(){
		if (components[campos.indexOf("usu_rol")].value === "+") {
			window.location.href = "/anadir_rol";
			return;
		}

		var rol = [];
		for (const elem of lista_roles){
			if (elem["rol_id"] == components[campos.indexOf("usu_rol")].value){
				rol = elem;
				break;
			}
		}
		console.log(rol);
		var perm_info = document.getElementById("perm_info");
		perm_info.innerHTML = rol.length === 0 ?"No hay un rol seleccionado.":"El usuario podrá:<br/>";
		if (rol == []){ return; }

		var empl_editar   = rol["rol_empl_editar"];
		var empl_contacto = rol["rol_empl_contacto"];
		var tare_editar   = rol["rol_tare_editar"];
		var pase_editar   = rol["rol_pase_editar"];
		switch (empl_editar+"-"+empl_contacto){
			case "todos-todos":
				perm_info.innerHTML += "- Ver, contactar y editar a todos los usuarios.</br>";
				break;
			case "sector-todos":
				perm_info.innerHTML += "- Ver y contactar a todos, pero solo editar a los del mismo sector.</br>";
				break;
			case "no-sector":
				perm_info.innerHTML += "- Solo ver y contactar a los usuarios del mismo sector.</br>";
				break;
			case "no-no":
				perm_info.innerHTML += "- Solo ver a los usuarios del mismo sector. </br>";
				break;
		}

		switch (tare_editar){
			case "todos":
				perm_info.innerHTML += "- Ver y editar todas las tareas.</br>";
				break;
			case "sector":
				perm_info.innerHTML += "- Ver y editar las tareas del mismo sector.</br>";
				break;
			case "no":
				perm_info.innerHTML += "- Solo ver y hacer las tareas del mismo sector.</br>";
				break;
		}

		switch (pase_editar){
			case "todos":
				perm_info.innerHTML += "- Ver y editar el desempeño de todos los usuarios.</br>";
				break;
			case "sector":
				perm_info.innerHTML += "- Ver y editar el desempeño de los del mismo sector.</br>";
				break;
			case "no":
				perm_info.innerHTML += "- Solo ver su desempeño propio.</br>";
				break;
		}
	}

	sector_selected(editando < 1 && <?= json_encode(!str_contains($prev_error,"ERROR")) ?>);
</script>

<?php
	$_SESSION["error"] = $prev_error;
	include("views/mensaje.php");
?>
</body>