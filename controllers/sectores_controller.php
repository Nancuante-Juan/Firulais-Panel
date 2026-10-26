<?php
require_once "models/sectores_model.php";
require_once "core/utilidades.php";
class CONT_sect {

	public static function listar_como_opciones(): void{
		try {
			$lista = MOD_sect::listar();
			foreach ($lista as $elem){
				echo "<option value='".$elem["sect_id"]."'>".$elem["sect_nombre"]."</option>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
			return;
		}
	}
}