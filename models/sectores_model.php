<?php
require_once("core/DB.php");
class MOD_sect {

	public static function listar(): mixed {
		DB::preparar("SELECT * FROM sectores;", "listar_sectores");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

}