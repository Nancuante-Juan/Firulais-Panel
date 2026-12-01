<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/tareas_model.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/usuarios_controller.php";
require_once "core/utilidades.php";
class CONT_tar{
	public static array $estados_posibles = ['sin_iniciar', 'en_proceso', 'para_evaluacion', 'completo'];
	public static array $tipos_de_busq = ['tar_nombre', 'tar_descripcion', 'usu_nombre_completo'];

	public static array $estados_msg = [
		'sin_iniciar' => "sin iniciar",
		'en_proceso' => "en proceso..",
		'para_evaluacion' => "para evaluación",
		'completo' => "completa"
	];


	private static function crearmodificar():void {
		$_SESSION["error"] = "";
		
		if (empty($_SESSION["EDIT_TAR"])) { $_SESSION["EDIT_TAR"] = -99; }
		
		$editando = $_SESSION["EDIT_TAR"] != -99;
		$e_id = $_SESSION["EDIT_TAR"];

		$chk_exist = [];
		if ($editando){
			UTIL::revisar_int($e_id, "el ID de la tarea");
			if ($_SESSION["error"] != "") { return; }
			
			$chk_exist = MOD_tar::tarea_especifica($e_id);
			if (empty($chk_exist)){ $_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; }
		
			SEX::ver_permiso_y_redigir("rol_tare_editar", intval($chk_exist["tar_sector"]));
			if ($_SESSION["error"] != "") { return; }
		}

		# DEFAULTS
		$v_sector = 0;
		$v_estado = $_POST["tar_estado"];
		if (!empty($_POST["tar_sector"])){
			if(key_exists($_POST["tar_sector"],$_SESSION["SECT_REFS"]))
			{ $v_sector = $_SESSION["SECT_REFS"][$_POST["tar_sector"]]; }
			else { $v_sector = $_SESSION["EDIT_SECT"]; }
		} else {
			$v_sector = $_SESSION["usuario"]["rol_sector"];
		}
		
		if(empty($v_estado)) { $v_estado = 'sin_iniciar'; }
		
		SEX::ver_permiso_y_redigir("rol_tare_editar", $v_sector);
		UTIL::revisar_string($_POST["tar_nombre"], "el nombre");
		UTIL::revisar_string($_POST["tar_descripcion"], "la descripcion", false, 6000);
		UTIL::revisar_int   ($_POST["tar_asignado"], "el compañero asignado", [], false);
		UTIL::revisar_int   ($v_sector, "el sector");
		UTIL::revisar_string($_POST["tar_limite"], "la fecha de finalización");
		UTIL::revisar_enum  ($v_estado, CONT_tar::$estados_posibles, "el estado");

		$usuario_id = 0; $usu = [];
		if (!empty($_POST["tar_asignado"])){
			if (!key_exists($_POST["tar_asignado"],$_SESSION["USU_REFS"])){
				$_SESSION["error"] .= "ERROR: el usuario asignado no existe.<br/>";
			}

			$usuario_id = intval($_SESSION["USU_REFS"][$_POST["tar_asignado"]]);
			$usu = CONT_usu::recuperar_usuario($usuario_id);
			if ($usu["rol_sector"] != $v_sector){
				$_SESSION["error"] .= "ERROR: el usuario no pertenece a este sector.<br/>";
			}
		}
		if ($_SESSION["error"] != "") { return; }
		
		try {
			if ($editando){
				MOD_tar::modificar(
					$e_id,
					$_POST["tar_nombre"],
					$_POST["tar_descripcion"],
					$usuario_id,
					$v_sector,
					$_POST["tar_limite"],
					$v_estado
				);
				if ($v_estado == "completo"){
					if(($v_estado != $chk_exist["tar_estado"]) || ($usuario_id != $chk_exist["tar_asignado"])){
						if($usuario_id == 0) {
							MOD_tar::modificar_terminado($e_id, date("Y-m-d"));
						} else {
							MOD_tar::modificar_terminado($e_id, $usu["x_dia_trabajando"]);
							$_SESSION["uo_usuario"] = $usuario_id;
							$_SESSION["uo_dia"] = $usu["x_dia_trabajando"];
						}
						$_SESSION["uo_deberia_actualizar"] = true;
					}
				} else if ($chk_exist["tar_estado"] == "completo"){
					MOD_tar::modificar_terminado($e_id, null);
					$_SESSION["uo_deberia_actualizar"] = true;
				}
				
				$_SESSION["error"] = "Se ha modificado la tarea ".$_POST["tar_nombre"]." correctamente :D";
			} else {
				MOD_tar::anadir(
					$_POST["tar_nombre"],
					$_POST["tar_descripcion"],
					$usuario_id,
					$v_sector,
					$_POST["tar_limite"],
					$v_estado
				);
				$_SESSION["error"] = "Se ha creado la tarea ".$_POST["tar_nombre"]." correctamente :D";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_crear_modificar_tarea():void{
		$_SESSION["uo_usuario"] = 0;
		$_SESSION["uo_dia"] = "";
		$_SESSION["uo_deberia_actualizar"] = false;
		CONT_tar::crearmodificar();
		if ($_SESSION["EDIT_TAR"] == -99) {
			header('Location: /tareas');
		} elseif (str_contains($_SESSION["error"], "ERROR")) {
			header('Location: /editar_tarea');
		} else {
			if ($_SESSION["uo_deberia_actualizar"] == true){
				header('Location: /TRY_actualizar_estadisticas');
			} else {
				header('Location: /tareas');
			}
		}
	}



	private static function modificar_estado_tarea():void{
		$_SESSION["error"] = "";

		
		$e_id = $_SESSION["TAR_REFS"][$_POST["fuck_hash_id"]];
		UTIL::revisar_int($e_id, "el ID de la tarea");
		UTIL::revisar_enum($_POST["tar_estado"], CONT_tar::$estados_posibles, "el estado");
		if ($_SESSION["error"] != "") { return; }

		
		$chk_exist = MOD_tar::tarea_especifica($e_id);
		if (empty($chk_exist)){ $_SESSION["error"] .= "ERROR: la tarea no existe.<br/>"; return; }
		if (!SEX::perm_es("rol_tare_editar", "todos")){
			if (!$_SESSION["usuario"]["rol_sector"] == $chk_exist["tar_sector"]){
				$_SESSION["error"] .= "ERROR: no tienes acceso a esta tarea.<br/>"; return;
			}
		}
		if (SEX::perm_es("rol_tare_editar", "no")){
			if (($chk_exist["tar_asignado"] != $_SESSION["usuario"]["usu_id"]) && !empty($chk_exist["tar_asignado"])){
				$_SESSION["error"] .= "ERROR: no puedes modificar tareas de los demás.<br/>"; return;
			}
		}

		try {
			$usuario_hecho = $chk_exist["tar_asignado"];
			if (empty($usuario_hecho)){
				$usuario_hecho = $_SESSION["usuario"]["usu_id"];
				MOD_tar::modificar_asignado($e_id, $usuario_hecho);
			}
			$usu = CONT_usu::recuperar_usuario($usuario_hecho);
			if ($_POST["tar_estado"] == "completo"){
				MOD_tar::modificar_terminado($e_id, $usu["x_dia_trabajando"]);
				$_SESSION["uo_usuario"] = $usuario_hecho;
				$_SESSION["uo_dia"] = $usu["x_dia_trabajando"];
				$_SESSION["uo_deberia_actualizar"] = true;
			} else if ($chk_exist["tar_estado"] == "completo"){
				MOD_tar::modificar_terminado($e_id, null);
				$_SESSION["uo_deberia_actualizar"] = true;
			}
			MOD_tar::modificar_estado($e_id, $_POST["tar_estado"]);
			$_SESSION["error"] = $chk_exist["tar_nombre"]." se ha marcado como ".CONT_tar::$estados_msg[$_POST["tar_estado"]].".";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_modificar_estado_tarea():void{
		$_SESSION["uo_usuario"] = 0;
		$_SESSION["uo_dia"] = "";
		$_SESSION["uo_deberia_actualizar"] = false;
		CONT_tar::modificar_estado_tarea();
		if ($_SESSION["uo_deberia_actualizar"] == true){
			header('Location: /TRY_actualizar_estadisticas');
		} else {
			header('Location: /tareas');
		}
	}



	private static function borrar():void {
		$_SESSION["error"] = "";

		if (empty($_SESSION["EDIT_TAR"])) { $_SESSION["error"] .= "ERROR: no se selecciono una tarea que borrar.<br/>"; return; }
		if ($_SESSION["EDIT_TAR"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono una tarea que borrar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_TAR"];
		
		UTIL::revisar_int($e_id, "el ID de la tarea");
		if ($_SESSION["error"] != "") { return; }
		
		$chk_exist = MOD_tar::tarea_especifica($e_id);
		if (empty($chk_exist)){ $_SESSION["error"] .= "ERROR: la tarea no existe. <br/>"; }
		if ($_SESSION["error"] != "") { return; }
		if (!SEX::ver_permiso_y_redigir("rol_tare_editar", intval($chk_exist["tar_sector"]))) { return; };
		
		try {
			MOD_tar::borrar( $e_id );
			$_SESSION["error"] = "Se ha eliminado la tarea ".$chk_exist["tar_nombre"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_borrar_tarea():void {
		CONT_tar::borrar();
		header('Location: /tareas');
	}



	
	public static function listar(int $sect): array {
		try {
			$list = MOD_tar::listar($sect);
			if (empty($list)){
				$list = [];
			}
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function listar_en_lista(int $sector): array{
		try {
			$b = "";
			if (isset($_GET["b"])){
				if (!empty($_GET["b"])){
					if (UTIL::revisar_string($_GET["b"],"la busqueda")){
						$b = $_GET["b"];
					}
				}
			}
			$t = "tar_nombre";
			if (isset($_GET["t"])){
				if (!empty($_GET["t"])){
					if (UTIL::revisar_enum($_GET["t"], CONT_tar::$tipos_de_busq, "el tipo de busqueda")){
						$t = $_GET["t"];
					}
				}
			}
			$lista = [];
			if ($b == ""){
				$lista = MOD_tar::listar($sector);
			} else {
				$lista = MOD_tar::buscar('%'.$b.'%', $t, $sector);
			}
			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function tarea_especifica(int $r_id):array{
		try {
			$resul = MOD_tar::tarea_especifica($r_id);
			if (empty($resul)) { return []; }
			return $resul;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}
	public static function tarea_compleja_especifica(int $r_id):array{
		try {
			$resul = MOD_tar::tarea_compleja_especifica($r_id);
			if (empty($resul)) { return []; }
			return $resul;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}
	
	public static function desaginar_tareas_de_usuario_que_cambio_sector(int $usu_id){
		try {
			MOD_tar::desaginar_tareas_de_usuario_que_cambio_sector($usu_id);
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
}