<?php
require_once("core/DB.php");
class MOD_usu {
	private static string $ultima_accion = "";
	private static PDOStatement $com;

	private static function preparar(string $sql, string $operation): void{
		if (MOD_usu::$ultima_accion != $operation){
			MOD_usu::$com = DB::$CONN->prepare($sql);
		}
		MOD_usu::$ultima_accion = $operation;
	}

	public static function listar(): array{
		MOD_usu::preparar("SELECT * FROM usuarios;", "listar");
		MOD_usu::$com->execute();
		return MOD_usu::$com->fetchAll();
	}

	public static function anadir(string $nomb, string $nomb_comp, string $contra, string $rol, string $sector) : void{
		MOD_usu::preparar("INSERT INTO alumnos VALUES (DEFAULT, :nomb, :nomb_comp, :contra, :rol, :sector);", "anadir");
		MOD_usu::$com->bindParam(':nomb',      $nomb);
		MOD_usu::$com->bindParam(':nomb_comp', $nomb_comp);
		MOD_usu::$com->bindParam(':contra',    $contra);
		MOD_usu::$com->bindParam(':rol',       $rol);
		MOD_usu::$com->bindParam(':sector',    $sector);
		MOD_usu::$com->execute();
	}

	public static function modificar(int $id, string $nomb, string $nomb_comp, string $contra, string $rol, string $sector): void {
		MOD_usu::preparar("UPDATE alumnos SET 
			USU_nombre = :nomb, 
			USU_nombre_completo = :nomb_comp, 
			USU_contra = :contra, 
			USU_rol = :rol, 
			USU_sector = :sector) 
			WHERE USU_id = :id ;", "anadir");
		MOD_usu::$com->bindParam(':id', $id);
		MOD_usu::$com->bindParam(':nomb',      $nomb);
		MOD_usu::$com->bindParam(':nomb_comp', $nomb_comp);
		MOD_usu::$com->bindParam(':contra',    $contra);
		MOD_usu::$com->bindParam(':rol',       $rol);
		MOD_usu::$com->bindParam(':sector',    $sector);
		MOD_usu::$com->execute();
	}

	public static function usuario_especifico(string $nombre): mixed{
		MOD_usu::preparar("SELECT * FROM usuarios WHERE USU_nombre = :nombre LIMIT 1;", "comp_contra");
		MOD_usu::$com->bindParam(':nombre', $nombre);
		MOD_usu::$com->execute();
		return MOD_usu::$com->fetch();
	}

}