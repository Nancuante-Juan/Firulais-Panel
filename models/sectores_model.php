<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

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



	public static function sector_especifico_por_id(int $id): mixed{
		DB::preparar("SELECT * FROM sectores WHERE SECT_id = :id LIMIT 1;", "sector_espec_por_id");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
		return DB::$com->fetch();
	}



	public static function modificar(int $id, string $nomb, string $ubicac): void{
		DB::preparar("UPDATE sectores SET
			SECT_nombre = :nomb,
			SECT_ubicac = :ubicac
			WHERE SECT_id = :id;", "modificar_sector");
		DB::$com->bindParam(':id',     $id);
		DB::$com->bindParam(':nomb',   $nomb);
		DB::$com->bindParam(':ubicac', $ubicac);
		DB::$com->execute();
	}



	public static function borrar (int $id): void {
		DB::preparar("DELETE FROM sectores WHERE SECT_id = :id;", "borrar_sector");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
	}



	public static function buscar (string $busqueda): mixed {
		DB::preparar("SELECT * FROM sectores
					WHERE sect_nombre ILIKE :buscar
					ORDER BY sect_nombre;", "buscar_sectores");
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
}