<?php
require_once("core/DB.php");
class MOD_rol {

	public static function listar(): mixed {
		DB::preparar("SELECT * FROM roles;", "listar_roles");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

}