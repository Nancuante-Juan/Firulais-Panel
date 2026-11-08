<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once("core/DB.php");
class MOD_rol {

	public static function anadir(string $nombre, int $sector): void {
		DB::preparar("INSERT INTO roles VALUES (DEFAULT, :nomb, :sect);", "anadir_rol");
		DB::$com->bindParam(':nomb', $nombre);
		DB::$com->bindParam(':sect', $sector);
		DB::$com->execute();
	}



	public static function modificar(int $id, string $nomb, string $sector): void{
		DB::preparar("UPDATE roles SET
			ROL_nombre = :nomb,
			ROL_sector = :sector
			WHERE ROL_id = :id;", "modificar_rol");
		DB::$com->bindParam(':id',     $id);
		DB::$com->bindParam(':nomb',   $nomb);
		DB::$com->bindParam(':sector', $sector);
		DB::$com->execute();
	}



	public static function borrar(int $id): void {
		DB::preparar("DELETE FROM roles WHERE ROL_id = :id;", "borrar_rol");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
	}



	public static function listar(): mixed {
		DB::preparar("SELECT * FROM roles ORDER BY rol_sector, rol_nombre;", "listar_roles");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}



	public static function listar_por_sector(): mixed {
		DB::preparar("SELECT * FROM roles r 
					JOIN sectores s ON r.rol_sector = s.sect_id
					ORDER BY sect_nombre, rol_nombre;", "listar_roles_agrupar_por_sectores");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}



	public static function buscar_roles_agrupar_por_sector(string $busqueda): mixed {
		DB::preparar("SELECT * FROM roles r 
					JOIN sectores s ON r.rol_sector = s.sect_id
					WHERE rol_nombre ILIKE :buscar
					ORDER BY sect_nombre, rol_nombre;", "buscar_roles_agrupar_por_sectores");
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}



	public static function listar_roles_buscar_sector(string $busqueda): mixed {
		DB::preparar("SELECT * FROM roles r 
					JOIN sectores s ON r.rol_sector = s.sect_id
					WHERE sect_nombre ILIKE :buscar
					ORDER BY sect_nombre, rol_nombre;", "listar_roles_buscar_por_sectores");
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}


	public static function rol_especifico(string $nombre): mixed{
		DB::preparar("SELECT * FROM roles WHERE ROL_nombre = :nombre LIMIT 1;", "rol_espec");
		DB::$com->bindParam(':nombre', $nombre);
		DB::$com->execute();
		return DB::$com->fetch();
	}



	public static function roles_con_sector(int $sect_id): mixed {
		DB::preparar("SELECT * FROM roles WHERE rol_sector = :sect_id;", "listar_roles_con_sector");
		DB::$com->bindParam(':sect_id', $sect_id);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}



	public static function rol_especifico_por_id(int $id): mixed{
		DB::preparar("SELECT * FROM roles WHERE ROL_id = :id LIMIT 1;", "rol_espec_por_id");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
		return DB::$com->fetch();
	}

}