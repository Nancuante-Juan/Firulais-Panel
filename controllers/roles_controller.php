<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/roles_model.php";
require_once "controllers/sectores_controller.php";
require_once "controllers/sesiones_controller.php";
require_once "core/utilidades.php";
class CONT_roles{
	public static array $perm_posibles = ['no', 'sector', 'todos'];
	public static array $est_valores = [
		'todos'  => ['no', 'sector', 'todos'],
		'sector' => ['no', 'sector'],
		'no'     => ['no']
	];

	private static function crear():void{
		$_SESSION["error"] = "";
		
		UTIL::revisar_string($_POST["rol_nombre"], "el nombre");
		UTIL::revisar_int($_POST["rol_sector"], "el sector");
		if (!empty($_POST["rol_ctrl_empleados"])){
			if (str_contains($_POST["rol_ctrl_empleados"], "-")){

				$ctrl_empl = explode("-", $_POST["rol_ctrl_empleados"]);
				UTIL::revisar_enum($ctrl_empl[0], CONT_roles::$est_valores[$_SESSION["usuario"]["rol_empl_editar"]], "el control sobre la información de los empleados");
				UTIL::revisar_enum($ctrl_empl[1], CONT_roles::$perm_posibles, "el control sobre el contacto de los empleados");

			} else { $_SESSION["error"] .= "ERROR: el control sobre los empleados no es válido.<br/>"; }
		} else { $_SESSION["error"] .= "ERROR: el control sobre los empleados no es válido.<br/>"; }

		UTIL::revisar_enum($_POST["rol_gestion_tareas"], CONT_roles::$est_valores[$_SESSION["usuario"]["rol_empl_editar"]], "el control sobre las tareas");
		UTIL::revisar_enum($_POST["rol_estadisticas"], CONT_roles::$est_valores[$_SESSION["usuario"]["rol_empl_editar"]], "el control sobre las estadisticas");
		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($_POST["rol_sector"]));
		
		if ($_SESSION["error"] != "") { return; }
		
		#revisar si el rol ya existe
		$resul = MOD_rol::rol_especifico($_POST["rol_nombre"]);
		if (!empty($resul)){ $_SESSION["error"] .= "ERROR: ya hay otro rol con el mismo nombre.<br/>"; return; }
		
		try {
			MOD_rol::anadir(
				$_POST["rol_nombre"],
				$_POST["rol_sector"],
				$ctrl_empl[0],
				$ctrl_empl[1],
				$_POST["rol_gestion_tareas"],
				$_POST["rol_estadisticas"],
			);
			$_SESSION["error"] = "Se ha añadido el rol correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_crear_rol():void{
		CONT_roles::crear();
		header('Location: /anadir_rol');
	}



	private static function modificar_rol():void {
		$_SESSION["error"] = "";

		if (empty($_SESSION["EDIT_ROL"])) { $_SESSION["error"] .= "ERROR: no se selecciono un rol que editar.<br/>"; return; }
		if ($_SESSION["EDIT_ROL"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono un rol que editar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_ROL"];
		
		UTIL::revisar_int($e_id, "el ID del rol");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_rol::rol_especifico_por_id($e_id);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el rol no existe.<br/>"; }
		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($resul["rol_sector"]));
		if ($_SESSION["error"] != "") { return; }
		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($_POST["rol_sector"]));
		UTIL::revisar_string($_POST["rol_nombre"], "el nombre del rol");
		UTIL::revisar_int($_POST["rol_sector"], "el sector");
		if (!empty($_POST["rol_ctrl_empleados"])){
			if (str_contains($_POST["rol_ctrl_empleados"], "-")){

				$ctrl_empl = explode("-", $_POST["rol_ctrl_empleados"]);
				UTIL::revisar_enum($ctrl_empl[0], CONT_roles::$est_valores[$_SESSION["usuario"]["rol_empl_editar"]], "el control sobre la información de los empleados");
				UTIL::revisar_enum($ctrl_empl[1], CONT_roles::$perm_posibles, "el control sobre el contacto de los empleados");

			} else { $_SESSION["error"] .= "ERROR: el control sobre los empleados no es válido.<br/>"; }
		} else { $_SESSION["error"] .= "ERROR: el control sobre los empleados no es válido.<br/>"; }

		UTIL::revisar_enum($_POST["rol_gestion_tareas"], CONT_roles::$est_valores[$_SESSION["usuario"]["rol_empl_editar"]], "el control sobre las tareas");
		UTIL::revisar_enum($_POST["rol_estadisticas"], CONT_roles::$est_valores[$_SESSION["usuario"]["rol_empl_editar"]], "el control sobre las estadisticas");

		if ($_SESSION["error"] != "") { return; }
		$resul2 = MOD_rol::rol_especifico($_POST["rol_nombre"]);
		if (!empty($resul2)){ if ($resul2["rol_id"] != $e_id) { $_SESSION["error"] .= "ERROR: ya hay otro rol con el mismo nombre.<br/>"; }}
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_rol::modificar(
				$e_id,
				$_POST["rol_nombre"],
				$_POST["rol_sector"],
				$ctrl_empl[0],
				$ctrl_empl[1],
				$_POST["rol_gestion_tareas"],
				$_POST["rol_estadisticas"],
			);
			if($resul["rol_sector"] != $_POST["rol_sector"]){
				$usuarios_de_rol = CONT_usu::usu_de_rol($e_id);
				foreach($usuarios_de_rol as $elem){
					CONT_tar::desaginar_tareas_de_usuario_que_cambio_sector($elem["usu_id"]);
				}
			}
			$_SESSION["error"] = "Se ha modificado el rol ".$_POST["rol_nombre"]." correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_modificar_rol():void{
		CONT_roles::modificar_rol();
		if ((str_contains($_SESSION["error"], "correctamente"))) {
			header('Location:/lista_roles');
		} else {
			header('Location:/anadir_rol');
		}
	}



	private static function borrar_rol():void {
		$_SESSION["error"] = "";

		if (empty($_SESSION["EDIT_ROL"])) { $_SESSION["error"] .= "ERROR: no se selecciono un rol que borrar.<br/>"; return; }
		if ($_SESSION["EDIT_ROL"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono un rol que borrar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_ROL"];
		
		UTIL::revisar_int($e_id, "el ID del rol");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_rol::rol_especifico_por_id($e_id);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el rol no existe. <br/>"; }
		if ($_SESSION["error"] != "") { return; }
		SEX::ver_permiso_y_redigir("rol_empl_editar", intval($resul["rol_sector"]));
		if ($_SESSION["error"] != "") { return; }

		require_once "models/usuarios_model.php";
		$resul2 = MOD_usu::usuarios_con_rol($e_id);
		if (!empty($resul2)){ $_SESSION["error"] .= "ERROR: siguen habiendo usuarios con el rol ".$resul["rol_nombre"].".<br/>"; }
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_rol::borrar( $e_id );
			$_SESSION["error"] = "Se ha eliminado el rol ".$resul["rol_nombre"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_borrar_rol():void {
		CONT_roles::borrar_rol();
		header('Location: /lista_roles');
	}



	
	public static function listar(): array {
		try {
			$list = MOD_rol::listar();
			if (empty($list)){
				$list = [];
			}
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function listar_por_sectores_en_lista(string $t = "rol"): array{
		try {
			$b = "";
			if (isset($_GET["b"])){
				if (!empty($_GET["b"])){
					if (UTIL::revisar_string($_GET["b"],"la busqueda")){
						$b = $_GET["b"];
					}
				}
			}
			$lista = [];
			if (!SEX::perm_es("rol_empl_editar", "todos")){
				if ($b == ""){
					$lista = MOD_rol::listar_solo_sector($_SESSION["usuario"]["rol_sector"]);
				} else {
					$lista = MOD_rol::buscar_roles_solo_sector('%'.$b.'%', $_SESSION["usuario"]["rol_sector"]);
				}
			}else{
				if ($b == ""){
					$lista = MOD_rol::listar_por_sector();
				} else {
					switch ($t){
						case "rol":
							$lista = MOD_rol::buscar_roles_agrupar_por_sector('%'.$b.'%');
							break;
						case "sector":
							$lista = MOD_rol::listar_roles_buscar_sector('%'.$b.'%');
					}
				}
			}
			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function recuperar_rol(int $r_id):array{
		try {
			$resul = MOD_rol::rol_especifico_por_id($r_id);
			if (empty($resul)) { return []; }
			return $resul;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}
}