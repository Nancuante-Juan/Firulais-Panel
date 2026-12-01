<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
date_default_timezone_set("America/Argentina/Rio_Gallegos");

require_once("core/DB.php");
class MOD_usu {

	public static function listar(): mixed {
		DB::preparar("SELECT *
					FROM usuarios u
					JOIN roles r ON u.USU_rol = r.ROL_id
					JOIN sectores s ON r.ROL_sector = s.SECT_id
					LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
					ORDER BY ROL_sector, USU_nombre_completo;",
					"listar_usuarios");
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	public static function listar_solo_sector(int $sect): mixed {
		DB::preparar("SELECT * FROM usuarios u
					JOIN roles r ON u.USU_rol = r.ROL_id
					JOIN sectores s ON r.ROL_sector = s.SECT_id
					LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
					WHERE ROL_sector = :sect
					ORDER BY USU_nombre_completo;",
					"listar_usuarios_sector");
		DB::$com->bindParam(':sect', $sect);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}



	public static function buscar(string $busqueda, string $operacion): mixed {
		DB::preparar("SELECT * FROM usuarios u
					JOIN roles r ON u.USU_rol = r.ROL_id
					JOIN sectores s ON r.ROL_sector = s.SECT_id
					LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
					WHERE ".$operacion." ILIKE (:buscar)
					ORDER BY ROL_sector;",
					"buscar_usuarios".$operacion);
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	public static function buscar_numero(string $busqueda, string $operacion): mixed {
		DB::preparar("SELECT * FROM usuarios u
					JOIN roles r ON u.USU_rol = r.ROL_id
					JOIN sectores s ON r.ROL_sector = s.SECT_id
					LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
					WHERE CAST(".$operacion." AS VARCHAR(63)) ILIKE (:buscar)
					ORDER BY ROL_sector;",
					"buscar_usuarios_num".$operacion);
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	public static function buscar_solo_sector(string $busqueda, string $operacion, int $sect): mixed {
		DB::preparar("SELECT * FROM usuarios u
					JOIN roles r ON u.USU_rol = r.ROL_id
					JOIN sectores s ON r.ROL_sector = s.SECT_id
					LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
					WHERE ".$operacion." ILIKE (:buscar)
					AND ROL_sector = :sect
					ORDER BY ROL_sector;",
					"buscar_usuarios_sector".$operacion);
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->bindParam(':sect', $sect);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	public static function buscar_numero_solo_sector(string $busqueda, string $operacion, int $sect): mixed {
		DB::preparar("SELECT * FROM usuarios u
					JOIN roles r ON u.USU_rol = r.ROL_id
					JOIN sectores s ON r.ROL_sector = s.SECT_id
					LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
					WHERE CAST(".$operacion." AS VARCHAR(63)) ILIKE (:buscar)
					AND ROL_sector = :sect
					ORDER BY ROL_sector;",
					"buscar_usuarios_num_sector".$operacion);
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->bindParam(':sect', $sect);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}



	public static function anadir(string $nomb, string $contra, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo, string $entrada, string $salida) : void{
		DB::preparar("INSERT INTO usuarios VALUES (DEFAULT, :nomb, :contra, :rol, :nomb_comp, :dni, :cuil, :tel, :correo, :entrada, :salida);", "anadir_usuarios");
		DB::$com->bindParam(':nomb',     $nomb);
		DB::$com->bindParam(':contra',   $contra);
		DB::$com->bindParam(':rol',      $rol);
		DB::$com->bindParam(':nomb_comp',$nomb_comp);
		DB::$com->bindParam(':dni',      $dni);
		DB::$com->bindParam(':cuil',     $cuil);
		DB::$com->bindParam(':tel',      $tel);
		DB::$com->bindParam(':correo',   $correo);
		DB::$com->bindParam(':entrada',  $entrada);
		DB::$com->bindParam(':salida',   $salida);
		DB::$com->execute();
	}



	public static function modificar(int $id, string $nomb, string $contra, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo, string $entrada, string $salida): void {
		DB::preparar("UPDATE usuarios SET
			USU_nombre = :nomb,
			USU_contra = :contra,
			USU_rol    = :rol,
			USU_nombre_completo = :nomb_comp,
			USU_dni    = :dni,
			USU_cuil   = :cuil,
			USU_tel    = :tel,
			USU_correo = :correo,
			USU_entrada = :entrada,
			USU_salida  = :salida
			WHERE USU_id = :id;", "modificar_usuarios");
		DB::$com->bindParam(':id',       $id);
		DB::$com->bindParam(':nomb',     $nomb);
		DB::$com->bindParam(':contra',   $contra);
		DB::$com->bindParam(':rol',      $rol);
		DB::$com->bindParam(':nomb_comp',$nomb_comp);
		DB::$com->bindParam(':dni',      $dni);
		DB::$com->bindParam(':cuil',     $cuil);
		DB::$com->bindParam(':tel',      $tel);
		DB::$com->bindParam(':correo',   $correo);
		DB::$com->bindParam(':entrada',  $entrada);
		DB::$com->bindParam(':salida',   $salida);
		DB::$com->execute();
	}


	
	public static function modificar_sin_contraseña(int $id, string $nomb, string $rol, string $nomb_comp, int $dni, int $cuil, int $tel, string $correo, string $entrada, string $salida): void {
		DB::preparar("UPDATE usuarios SET
			USU_nombre  = :nomb,
			USU_rol     = :rol,
			USU_nombre_completo = :nomb_comp,
			USU_dni     = :dni,
			USU_cuil    = :cuil,
			USU_tel     = :tel,
			USU_correo  = :correo,
			USU_entrada = :entrada,
			USU_salida  = :salida
			WHERE USU_id = :id;", "modificar_usuarios_sin_contra");
		DB::$com->bindParam(':id',       $id);
		DB::$com->bindParam(':nomb',     $nomb);
		DB::$com->bindParam(':rol',      $rol);
		DB::$com->bindParam(':nomb_comp',$nomb_comp);
		DB::$com->bindParam(':dni',      $dni);
		DB::$com->bindParam(':cuil',     $cuil);
		DB::$com->bindParam(':tel',      $tel);
		DB::$com->bindParam(':correo',   $correo);
		DB::$com->bindParam(':entrada',  $entrada);
		DB::$com->bindParam(':salida',   $salida);
		DB::$com->execute();
	}



	public static function usuario_especifico(string $nombre): mixed{
		DB::preparar("SELECT * FROM usuarios WHERE USU_nombre = :nombre LIMIT 1;", "comp_contra");
		DB::$com->bindParam(':nombre', $nombre);
		DB::$com->execute();
		return DB::$com->fetch();
	}



	public static function usuario_complejo_especifico(int $id) : mixed{
		DB::preparar("SELECT * FROM usuarios u
		JOIN roles r ON u.USU_rol = r.ROL_id
		JOIN sectores s ON r.ROL_sector = s.SECT_id
		LEFT OUTER JOIN sesiones sex ON sex.SES_usuari = u.USU_id
		WHERE USU_id = :id 
		LIMIT 1;", "listar_usuario_esp");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
		return DB::$com->fetch();
	}



	public static function borrar (int $id): void {
		DB::preparar("DELETE FROM usuarios WHERE USU_id = :id;", "borrar_usuario");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
	}



	
	public static function usuarios_con_rol(int $rol_id): mixed {
		DB::preparar("SELECT * FROM usuarios WHERE USU_rol = :rol_id;", "listar_usuarios_con_rol");
		DB::$com->bindParam(':rol_id', $rol_id);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
}