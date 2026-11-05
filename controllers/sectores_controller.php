<?php
require_once "models/sectores_model.php";
require_once "core/utilidades.php";
class CONT_sect {

	public static function listar_como_opciones(string $selected = ""): void{
		try {
			$lista = MOD_sect::listar();
			foreach ($lista as $elem){
				if ((string)$elem["sect_id"] == $selected){
					echo "<option value='".$elem["sect_id"]."' selected='selected'>".$elem["sect_nombre"]."</option>";
				} else {
					echo "<option value='".$elem["sect_id"]."'>".$elem["sect_nombre"]."</option>";
				}
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}



	public static function intentar_crear_sector(): void {
		CONT_sect::crear();
		header('Location: /anadir_sector');	
	}

	private static function crear(): void{
		$_SESSION["error"] = "";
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
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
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




	public static function intentar_modificar_sector():void{
		CONT_sect::modificar_sector();
		if ((str_contains($_SESSION["error"], "correctamente"))) {
			header('Location:/lista_roles');
		} else {
			header('Location:/anadir_sector?e='.$_GET["e"]);
		}
	}

	private static function modificar_sector():void {
		$_SESSION["error"] = "";

		UTIL::revisar_int($_GET["e"], "el ID del sector");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_sect::sector_especifico_por_id($_GET["e"]);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el sector no existe.<br/>"; }
		UTIL::revisar_string($_POST["sect_nombre"], "el nombre del sector");
		UTIL::revisar_string($_POST["sect_ubicac"], "la ubicación", false);
		$resul2 = MOD_sect::sector_especifico($_POST["sect_nombre"]);
		if (!empty($resul2)){ if ($resul2["sect_id"] != $_GET["e"]) { $_SESSION["error"] .= "ERROR: ya hay otro sector con el mismo nombre.<br/>"; }}
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_sect::modificar(
				intval($_GET["e"]),
				$_POST["sect_nombre"],
				$_POST["sect_ubicac"],
			);
			$_SESSION["error"] = "Se ha modificado el sector ".$_POST["sect_nombre"]." correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}



	public static function intentar_borrar_sector():void {
		CONT_sect::borrar_sector();
		header('Location: /lista_roles');
	}

	private static function borrar_sector():void {
		$_SESSION["error"] = "";
		
		UTIL::revisar_int($_GET["e"], "el ID del sector");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_sect::sector_especifico_por_id($_GET["e"]);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el sector no existe.<br/>"; }
		if ($_SESSION["error"] != "") { return; }

		require_once "models/roles_model.php";
		$resul2 = MOD_rol::roles_con_sector($_GET["e"]);
		if (!empty($resul2)){ $_SESSION["error"] .= "ERROR: siguen habiendo roles dentro de este sector.<br/>"; }
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_sect::borrar( intval($_GET["e"]) );
			$_SESSION["error"] = "Se ha eliminado el sector ".$resul["sect_nombre"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}

	public static function listar_sectores(): array{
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
}