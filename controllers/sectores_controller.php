<?php
require_once "models/sectores_model.php";
require_once "core/utilidades.php";
class CONT_sect {

	public static function listar_como_opciones(string $selected): void{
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

	private static function crear(){
		$_SESSION["temp_SECnombre"] = $_POST["nombre_sector"];
		$_SESSION["temp_SECubicac"] = $_POST["ubicacion"];

		$_SESSION["error"] = "";
		UTIL::revisar_string($_POST["nombre_sector"], "el nombre");
		UTIL::revisar_string($_POST["ubicacion"], "la ubicación", false);

		if ($_SESSION["error"] != "") { return; }

		#verificar si el sector ya existe
		$resul = MOD_sect::sector_especifico($_POST["nombre_sector"]);
		if (!empty($resul)){
			$_SESSION["error"] = "ERROR: el sector ya existe.";
			return;
		}


		try {
			MOD_sect::anadir(
				$_POST["nombre_sector"],
				$_POST["ubicacion"]
			);
			$_SESSION["error"] = "Se ha añadido el sector correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}

	public static function borrar_intentos_anteriores():void{
		$_SESSION["temp_SECnombre"] = "";
		$_SESSION["temp_SECubicac"] = "";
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
}