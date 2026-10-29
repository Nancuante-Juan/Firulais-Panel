<?php
require_once("core/DB.php");
class MOD_sect {

	public static function listar(): mixed {
		DB::preparar("SELECT * FROM sectores ORDER BY sect_nombre;", "listar_sectores");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	
	public static function anadir(string $nombre, string $ubicacion):void {
		DB::preparar("INSERT INTO sectores VALUES (DEFAULT, :nomb, :ubic);", "anadir_sector");
		DB::$com->bindParam(':nomb', $nombre);
		DB::$com->bindParam(':ubic', $ubicacion);
		DB::$com->execute();
	}

	public static function sector_especifico(string $nombre): mixed{
		DB::preparar("SELECT * FROM sectores WHERE SECT_nombre = :nombre LIMIT 1;", "sector_espec");
		DB::$com->bindParam(':nombre', $nombre);
		DB::$com->execute();
		return DB::$com->fetch();
	}

}