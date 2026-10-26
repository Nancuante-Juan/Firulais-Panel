<?php
require_once("core/DB.php");
class MOD_rol {

	public static function listar(): mixed {
		DB::preparar("SELECT * FROM roles ORDER BY rol_sector, rol_nombre;", "listar_roles");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

}