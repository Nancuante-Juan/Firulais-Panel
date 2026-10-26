<?php
require_once "models/roles_model.php";
require_once "core/utilidades.php";
class CONT_roles {

	public static function listar_como_opciones(): void{
		try {
			$lista = MOD_rol::listar();
			foreach ($lista as $elem){
				echo "<option value='".$elem["rol_id"]."'>".$elem["rol_nombre"]."</option>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
			return;
		}
	}

	public static function listar(): mixed{
		try {
			return MOD_rol::listar();
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
			return [];
		}
	}
}