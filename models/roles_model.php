<?php
require_once("core/DB.php");
class MOD_rol {

	public static function listar(): mixed {
		DB::preparar("SELECT * FROM roles ORDER BY rol_sector, rol_nombre;", "listar_roles");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

	public static function listar_por_sector(): mixed {
		DB::preparar("SELECT * FROM roles r 
					JOIN sectores s ON r.rol_sector = s.sect_id 
					ORDER BY sect_nombre, rol_nombre;", "listar_roles_y_sectores");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

	public static function anadir(string $nombre, int $sector){
		DB::preparar("INSERT INTO roles VALUES (DEFAULT, :nomb, :sect);", "anadir_rol");
		DB::$com->bindParam(':nomb', $nombre);
		DB::$com->bindParam(':sect', $sector);
		DB::$com->execute();
	}

	public static function rol_especifico(string $nombre): mixed{
		DB::preparar("SELECT * FROM roles WHERE ROL_nombre = :nombre LIMIT 1;", "rol_espec");
		DB::$com->bindParam(':nombre', $nombre);
		DB::$com->execute();
		return DB::$com->fetch();
	}

	public static function roles_con_sector(int $sect_id){
		DB::preparar("SELECT * FROM roles WHERE rol_sector = :sect_id;", "listar_roles_con_sector");
		DB::$com->bindParam(':sect_id', $sect_id);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
}