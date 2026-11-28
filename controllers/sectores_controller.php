<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/sectores_model.php";
require_once "core/utilidades.php";
require_once "controllers/sesiones_controller.php";
class CONT_sect {

	public static function intentar_crear_sector(): void {
		CONT_sect::crear();
		header('Location: /anadir_sector');
	}
	private static function crear(): void{
		$_SESSION["error"] = "";
		if (!SEX::ver_permiso_y_redigir("rol_empl_editar")) { return; }
		UTIL::revisar_string($_POST["sect_nombre"], "el nombre");
		UTIL::revisar_string($_POST["sect_ubicac"], "la ubicación", false);
		if ($_SESSION["error"] != "") { return; }

		#verificar si el sector ya existe
		$resul = MOD_sect::sector_especifico($_POST["sect_nombre"]);
		if (!empty($resul)){$_SESSION["error"] = "ERROR: ya hay otro sector con el mismo nombre.<br/>"; return; }

		try {
			MOD_sect::anadir(
				$_POST["sect_nombre"],
				$_POST["sect_ubicac"]
			);
			$_SESSION["error"] = "Se ha añadido el sector correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}




	public static function intentar_modificar_sector():void{
		CONT_sect::modificar_sector();
		if ((str_contains($_SESSION["error"], "correctamente"))) {
			header('Location:/lista_roles');
		} else {
			header('Location:/anadir_sector');
		}
	}
	private static function modificar_sector():void {
		$_SESSION["error"] = "";
		if (!SEX::ver_permiso_y_redigir("rol_empl_editar")) { return; }

		if (empty($_SESSION["EDIT_SECT"])) { $_SESSION["error"] .= "ERROR: no se selecciono un sector que editar.<br/>"; return; }
		if ($_SESSION["EDIT_SECT"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono un sector que editar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_SECT"];

		UTIL::revisar_int($e_id, "el ID del sector");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_sect::sector_especifico_por_id($e_id);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el sector no existe.<br/>"; }
		UTIL::revisar_string($_POST["sect_nombre"], "el nombre del sector");
		UTIL::revisar_string($_POST["sect_ubicac"], "la ubicación", false);
		if ($_SESSION["error"] != "") { return; }
		$resul2 = MOD_sect::sector_especifico($_POST["sect_nombre"]);
		if (!empty($resul2)){ if ($resul2["sect_id"] != $e_id) { $_SESSION["error"] .= "ERROR: ya hay otro sector con el mismo nombre.<br/>"; }}
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_sect::modificar(
				$e_id,
				$_POST["sect_nombre"],
				$_POST["sect_ubicac"],
			);
			$_SESSION["error"] = "Se ha modificado el sector ".$_POST["sect_nombre"]." correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}



	public static function intentar_borrar_sector():void {
		CONT_sect::borrar_sector();
		header('Location: /lista_roles');
	}
	private static function borrar_sector():void {
		$_SESSION["error"] = "";
		if (!SEX::ver_permiso_y_redigir("rol_empl_editar")) { return; }

		if (empty($_SESSION["EDIT_SECT"])) { $_SESSION["error"] .= "ERROR: no se selecciono un rol que editar.<br/>"; return; }
		if ($_SESSION["EDIT_SECT"] == -99) { $_SESSION["error"] .= "ERROR: no se selecciono un rol que editar.<br/>"; return; }
		$e_id = $_SESSION["EDIT_SECT"];
		
		UTIL::revisar_int($e_id, "el ID del sector");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_sect::sector_especifico_por_id($e_id);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el sector no existe.<br/>"; }
		if ($_SESSION["error"] != "") { return; }

		require_once "models/roles_model.php";
		$resul2 = MOD_rol::roles_con_sector($e_id);
		if (!empty($resul2)){ $_SESSION["error"] .= "ERROR: siguen habiendo roles dentro de este sector.<br/>"; }
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_sect::borrar($e_id);
			$_SESSION["error"] = "Se ha eliminado el sector ".$resul["sect_nombre"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}




	public static function listabusca_sectores(): array{
		if(!SEX::perm_es("rol_empl_editar", "todos")){ return []; }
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
			if ($b == ""){
				$lista = MOD_sect::listar();
			} else {
				$lista = MOD_sect::buscar('%'.$b.'%');
			}
			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function listar(): array {
		try {
			$list = MOD_sect::listar();
			if (empty($list)){
				$list = [];
			}
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function recuperar_sector(int $s_id):array{
		try {
			$resul = MOD_sect::sector_especifico_por_id($s_id);
			if (empty($resul)) { return []; }
			return $resul;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}
}