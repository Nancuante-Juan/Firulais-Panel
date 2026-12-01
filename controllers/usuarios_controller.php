<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/usuarios_model.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/roles_controller.php";
require_once "controllers/tareas_controller.php";
require_once "core/utilidades.php";
class CONT_usu {
	private static function comprobar():void{
		$_SESSION["temp_LOGnombre"] = UTIL::corr($_POST["nombre_ingresado"]);

		if (!UTIL::revisar_string($_POST["nombre_ingresado"], "el nombre de usuario")){ return; }
		if (!UTIL::revisar_string($_POST["contrasena_ingresada"], "la contraseña")){ return; }

		try {
			$resul = MOD_usu::usuario_especifico($_POST["nombre_ingresado"]);
			
			if (empty($resul)){
				if ($_POST["nombre_ingresado"] == "ADMIN") {
					$_SESSION["error"] .= "ERROR: algún pendejo borró la cuenta de ADMIN xd.<br/>";
					return;
				}
				$_SESSION["error"] .= "ERROR: el usuario no existe.<br/>";
				return;
			} 

			if (!password_verify($_POST["contrasena_ingresada"], $resul['usu_contra'])) {
				$_SESSION["error"] .= "ERROR: contraseña incorrecta.<br/>";
				return;
			}

			SEX::establecer($resul["usu_id"]);

		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}



	public static function intentar_iniciar():void {
		CONT_usu::comprobar();
		header('Location: /');
	}



	private static function crear(): void {
		$_SESSION["error"] = "";

		UTIL::revisar_string($_POST["usu_nombre"],    "el nombre de usuario");
		UTIL::revisar_string($_POST["usu_contra"],    "la contraseña");
		UTIL::revisar_string($_POST["usu_nomb_comp"], "el nombre completo");
		UTIL::revisar_string($_POST["usu_correo"],    "el correo", false, 254);
		UTIL::revisar_string($_POST["usu_entrada"],   "la hora de entrada");
		UTIL::revisar_string($_POST["usu_salida"],    "la hora de usu_salida");

		if (empty($_POST["usu_rol"])){ $_SESSION["error"] .= "ERROR: dele un rol al usuario.<br/>"; }

		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($_POST["usu_sector"]));
		UTIL::revisar_int($_POST["usu_dni"],   "el DNI", [8]);
		UTIL::revisar_int($_POST["usu_cuil"],  "el CUIL", [11]);
		UTIL::revisar_int($_POST["usu_telef"], "el teléfono", [6,10,11,12,13,14], false);

		if ($_SESSION["error"] != "") { return; }

		#verfica que el usuairo no exista
		$resul = MOD_usu::usuario_especifico($_POST["usu_nombre"]);
		if (!empty($resul)){ $_SESSION["error"] .= "ERROR: ya hay otro usuario con el mismo nombre.<br/>"; return; }
		
		$telefono = UTIL::corregir_tel($_POST["usu_telef"]);

		try {
			MOD_usu::anadir(
				$_POST["usu_nombre"],
				password_hash($_POST['usu_contra'], PASSWORD_BCRYPT),
				$_POST["usu_rol"],
				$_POST["usu_nomb_comp"],
				$_POST["usu_dni"],
				$_POST["usu_cuil"],
				$telefono,
				$_POST["usu_correo"],
				$_POST["usu_entrada"],
				$_POST["usu_salida"],
			);
			$_SESSION["error"] = "Se ha añadido el usuario correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	


	public static function intentar_crear_usuario():void{
		CONT_usu::crear();
		header('Location: /anadir_usuario');
	}



	public static function listar(int $sect): array{
		try {
			$list = [];
			if ($sect != 0){
				$list = MOD_usu::listar_solo_sector($sect);
			} else {
				$list = MOD_usu::listar();
			}
			if (empty($list)){
				$list = [];
			}
			$list = CONT_usu::adj_horas($list);
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function listar_por_sector_en_lista(): array{
		try {
			$b = "";
			if (isset($_GET["b"])){
				if (!empty($_GET["b"])){
					if (UTIL::revisar_string($_GET["b"],"la busqueda")){
						$b = $_GET["b"];
					}
				}
			}
			$t = "usu_nombre_completo";
			$convert = false;
			if (isset($_GET["t"])){
				if (!empty($_GET["t"])){
					$TIPOS = [];
					$TIPOS = ["usu_nombre_completo","usu_nombre","usu_dni","rol_nombre","sect_nombre"];
					if (!SEX::perm_es("rol_empl_contacto", "no")){
						$TIPOS[] = ["usu_tel"];
						$TIPOS[] = ["usu_correo"];
					}
					if (SEX::perm_es("rol_empl_contacto", "todos")){
						$TIPOS[] = ["sect_nombre"];
					}
					if (in_array($_GET["t"],$TIPOS)){
						$t = $_GET["t"];
					}
					$TIPOS_NUM = ["usu_dni","usu_tel"];
					if (in_array($t,$TIPOS_NUM)){
						$convert = true;
					}
				}
			}
			
			$lista = [];
			if ($b == "" || $t == ""){
				if (SEX::perm_es("rol_empl_contacto",'no')){
					$lista = MOD_usu::listar_solo_sector($_SESSION["usuario"]["rol_sector"]);
				}else{
					$lista = MOD_usu::listar();
				}
			} else {
				if (SEX::perm_es("rol_empl_contacto",'no')){
					if ($convert){
						$lista = MOD_usu::buscar_numero_solo_sector("%".(string)$b."%", $t, $_SESSION["usuario"]["rol_sector"]);
					} else {
						$lista = MOD_usu::buscar_solo_sector("%".(string)$b."%", $t, $_SESSION["usuario"]["rol_sector"]);
					}
				}else{
					if ($convert){
						$lista = MOD_usu::buscar_numero("%".(string)$b."%", $t);
					} else {
						$lista = MOD_usu::buscar("%".(string)$b."%", $t);
					}
				}
			}
			
			$lista = CONT_usu::adj_horas($lista);

			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function adj_horas(array $lista){
		foreach($lista as $key=>$elem){
			$lista[$key]["x_entrada"]     = UTIL::minus($elem["usu_entrada"]);
			$lista[$key]["x_salida"]      = UTIL::minus($elem["usu_salida"]);
			$lista[$key]["x_salida_orig"] = UTIL::minus($elem["usu_salida"]);
			if ($lista[$key]["x_salida"] < $lista[$key]["x_entrada"]){
				$lista[$key]["x_salida"] += 24*60;
			}
			$lista[$key]["x_horas_debidas"] = $lista[$key]["x_salida"] - $lista[$key]["x_entrada"];
			$lista[$key]["x_dia_trabajando"] = "";
			if (($lista[$key]["x_salida_orig"] < $lista[$key]["x_entrada"]) && (UTIL::minus(date("H:i")) < $lista[$key]["x_entrada"])) {
				$lista[$key]["x_dia_trabajando"] = date("Y-m-d", (time() - 24*60*60));
			} else {
				$lista[$key]["x_dia_trabajando"] = date("Y-m-d");
			}
		}
		return $lista;
	}

	public static function recuperar_usuario(int $u_id):array{
		try {
			$resul = MOD_usu::usuario_complejo_especifico($u_id);
			if (empty($resul)) { return []; }
			$nuevo = CONT_usu::adj_horas([$resul]);
			return $nuevo[0];
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function intentar_modificar_usuario():void{
		CONT_usu::modificar_usuario();
		if ((str_contains($_SESSION["error"], "correctamente"))) {
			header('Location:/lista');
		} else {
			header('Location:/anadir_usuario');
		}
	}

	private static function modificar_usuario():void{
		$_SESSION["error"] = "";

		if (empty($_SESSION["EDIT_USU"])) { $_SESSION["error"] .= "ERROR: no se selecciono un usuario que editar.<br/>"; return; }
		if ($_SESSION["EDIT_USU"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono un usuario que editar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_USU"];
		
		UTIL::revisar_int($e_id, "el ID del usuario");
		if ($_SESSION["error"] != "") { return; }
		$resul = MOD_usu::usuario_complejo_especifico($e_id);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el usuario no existe.<br/>"; }
		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($resul["rol_sector"]));
		
		UTIL::revisar_string($_POST["usu_nombre"],    "el nombre de usuario");
		UTIL::revisar_string($_POST["usu_contra"],    "la contraseña", false);
		UTIL::revisar_string($_POST["usu_nomb_comp"], "el nombre completo");
		UTIL::revisar_string($_POST["usu_correo"],    "el correo", false, 254);
		UTIL::revisar_string($_POST["usu_entrada"],   "la hora de entrada");
		UTIL::revisar_string($_POST["usu_salida"],    "la hora de usu_salida");
		
		if (empty($_POST["usu_rol"])){ $_SESSION["error"] .= "ERROR: dele un rol al usuario.<br/>"; }
		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($_POST["usu_sector"]));
		UTIL::revisar_int($_POST["usu_dni"],   "el DNI", [8]);
		UTIL::revisar_int($_POST["usu_cuil"],  "el CUIL", [11]);
		UTIL::revisar_int($_POST["usu_telef"], "el teléfono", [6,10,11,12,13,14], false);
		if ($_SESSION["error"] != "") { return; }
		$resul2 = MOD_usu::usuario_especifico($_POST["usu_nombre"]);
		if (!empty($resul2)){ if ($resul2["usu_id"] != $e_id) { $_SESSION["error"] .= "ERROR: ya hay otro usuario con el mismo nombre.<br/>"; }}
		if ($_SESSION["error"] != "") { return; }
		
		$telefono = UTIL::corregir_tel($_POST["usu_telef"]);
		
		try {
			if (empty($_POST['usu_contra'])) { 
				MOD_usu::modificar_sin_contraseña(
					intval($e_id),
					$_POST["usu_nombre"],
					$_POST["usu_rol"],
					$_POST["usu_nomb_comp"],
					$_POST["usu_dni"],
					$_POST["usu_cuil"],
					$telefono,
					$_POST["usu_correo"],
					$_POST["usu_entrada"],
					$_POST["usu_salida"],
				);
			} else {
				MOD_usu::modificar(
					$e_id,
					$_POST["usu_nombre"],
					password_hash($_POST["usu_contra"], PASSWORD_BCRYPT),
					$_POST["usu_rol"],
					$_POST["usu_nomb_comp"],
					$_POST["usu_dni"],
					$_POST["usu_cuil"],
					$telefono,
					$_POST["usu_correo"],
					$_POST["usu_entrada"],
					$_POST["usu_salida"],
				);
			}

			if($resul["rol_sector"] != CONT_roles::recuperar_rol($_POST["usu_rol"])["rol_sector"]){
				CONT_tar::desaginar_tareas_de_usuario_que_cambio_sector($e_id);
			}
			$_SESSION["error"] = "Se ha modificado al usuario ".$_POST["usu_nomb_comp"]." correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}

	public static function intentar_borrar_usuario():void {
		CONT_usu::borrar_usuario();
		header('Location: /lista');
	}

	private static function borrar_usuario():void {
		$_SESSION["error"] = "";

		if (empty($_SESSION["EDIT_USU"])) { $_SESSION["error"] .= "ERROR: no se selecciono un usuario que borrar.<br/>"; return; }
		if ($_SESSION["EDIT_USU"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono un usuario que borrar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_USU"];
		
		UTIL::revisar_int($e_id, "el ID del usuario");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_usu::usuario_complejo_especifico($e_id);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el usuario no existe.<br/>"; }
		if ($_SESSION["error"] != "") { return; }
		if (!SEX::ver_permiso_y_redigir("rol_empl_editar", intval($resul["rol_sector"]))) { return; }

		try {
			MOD_usu::borrar( $e_id );
			$_SESSION["error"] = "Se ha eliminado al usuario ".$resul["usu_nombre_completo"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}

	public static function usu_de_rol(int $rol_id): array{
		try {
			$list = MOD_usu::usuarios_con_rol($rol_id);
			if (empty($list)){
				$list = [];
			}
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}
}