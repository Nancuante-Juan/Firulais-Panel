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

	public static function anadir(string $nomb, string $contra, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo) : void{
		MOD_usu::preparar("INSERT INTO usuarios VALUES (DEFAULT, :nomb, :contra, :rol, :nomb_comp, :dni, :cuil, :tel, :correo);", "anadir");
		MOD_usu::$com->bindParam(':nomb',     $nomb);
		MOD_usu::$com->bindParam(':contra',   $contra);
		MOD_usu::$com->bindParam(':rol',      $rol);
		MOD_usu::$com->bindParam(':nomb_comp',$nomb_comp);
		MOD_usu::$com->bindParam(':dni',      $dni);
		MOD_usu::$com->bindParam(':cuil',     $cuil);
		MOD_usu::$com->bindParam(':tel',      $tel);
		MOD_usu::$com->bindParam(':correo',   $correo);
		MOD_usu::$com->execute();
	}

	public static function modificar(int $id, string $nomb, string $contra, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo): void {
		MOD_usu::preparar("UPDATE usuarios SET
			USU_nombre = :nomb,
			USU_contra = :contra,
			USU_rol    = :rol,
			USU_nombre_completo = :nomb_comp,
			USU_dni    = :dni,
			USU_cuil   = :cuil,
			USU_tel    = :tel,
			USU_correo = :correo, 
			WHERE USU_id = :id ;", "modificar");
		MOD_usu::$com->bindParam(':id', $id);
		MOD_usu::$com->bindParam(':nomb',     $nomb);
		MOD_usu::$com->bindParam(':contra',   $contra);
		MOD_usu::$com->bindParam(':rol',      $rol);
		MOD_usu::$com->bindParam(':nomb_comp',$nomb_comp);
		MOD_usu::$com->bindParam(':dni',      $dni);
		MOD_usu::$com->bindParam(':cuil',     $cuil);
		MOD_usu::$com->bindParam(':tel',      $tel);
		MOD_usu::$com->bindParam(':correo',   $correo);
		MOD_usu::$com->execute();
	}

	public static function usuario_especifico(string $nombre): mixed{
		MOD_usu::preparar("SELECT * FROM usuarios WHERE USU_nombre = :nombre LIMIT 1;", "comp_contra");
		MOD_usu::$com->bindParam(':nombre', $nombre);
		MOD_usu::$com->execute();
		return MOD_usu::$com->fetch();
	}

}