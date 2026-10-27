<?php
require_once("core/DB.php");
class MOD_usu {

	public static function listar(): mixed {
		DB::preparar("SELECT * FROM usuarios u JOIN roles r ON u.USU_rol = r.ROL_id JOIN sectores s ON r.ROL_sector = s.SECT_id ORDER BY USU_rol;", "listar_usuarios");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

	public static function anadir(string $nomb, string $contra, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo) : void{
		DB::preparar("INSERT INTO usuarios VALUES (DEFAULT, :nomb, :contra, :rol, :nomb_comp, :dni, :cuil, :tel, :correo);", "anadir_usuarios");
		DB::$com->bindParam(':nomb',     $nomb);
		DB::$com->bindParam(':contra',   $contra);
		DB::$com->bindParam(':rol',      $rol);
		DB::$com->bindParam(':nomb_comp',$nomb_comp);
		DB::$com->bindParam(':dni',      $dni);
		DB::$com->bindParam(':cuil',     $cuil);
		DB::$com->bindParam(':tel',      $tel);
		DB::$com->bindParam(':correo',   $correo);
		DB::$com->execute();
	}

	public static function modificar(int $id, string $nomb, string $contra, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo): void {
		DB::preparar("UPDATE usuarios SET
			USU_nombre = :nomb,
			USU_contra = :contra,
			USU_rol    = :rol,
			USU_nombre_completo = :nomb_comp,
			USU_dni    = :dni,
			USU_cuil   = :cuil,
			USU_tel    = :tel,
			USU_correo = :correo, 
			WHERE USU_id = :id ;", "modificar_usuarios");
		DB::$com->bindParam(':id', $id);
		DB::$com->bindParam(':nomb',     $nomb);
		DB::$com->bindParam(':contra',   $contra);
		DB::$com->bindParam(':rol',      $rol);
		DB::$com->bindParam(':nomb_comp',$nomb_comp);
		DB::$com->bindParam(':dni',      $dni);
		DB::$com->bindParam(':cuil',     $cuil);
		DB::$com->bindParam(':tel',      $tel);
		DB::$com->bindParam(':correo',   $correo);
		DB::$com->execute();
	}

	public static function usuario_especifico(string $nombre): mixed{
		DB::preparar("SELECT * FROM usuarios WHERE USU_nombre = :nombre LIMIT 1;", "comp_contra");
		DB::$com->bindParam(':nombre', $nombre);
		DB::$com->execute();
		return DB::$com->fetch();
	}

}