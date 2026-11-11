<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once("core/DB.php");
class MOD_sex {

	public static function anadir(string $hash_cliente, int $usu_id) : void{
		DB::preparar("INSERT INTO sesiones VALUES (DEFAULT, :yo, DEFAULT, :usu_id);", "anadir_sesion");
		DB::$com->bindParam(':yo',     $hash_cliente);
		DB::$com->bindParam(':usu_id', $usu_id);
		DB::$com->execute();
	}

	public static function eliminar_restos(): void{
		DB::preparar("DELETE FROM sesiones WHERE current_timestamp > SES_expira;" ,"eliminar_restos_sesiones");
		DB::$com->execute();
	}

	public static function comprobar_sesion(string $hash): int {
		DB::preparar("SELECT * FROM sesiones WHERE SES_client = :hash;", "comprobar_sesion");
		DB::$com->bindParam(':hash', $hash);
		DB::$com->execute();
		$result = DB::$com->fetch();
		if (is_array($result)){
			return $result["ses_usuari"];
		} else { 
			return -99;
		}
	}

	public static function usuario_ya_ingresado(int $id): bool{
		DB::preparar("SELECT * FROM sesiones WHERE SES_usuari = :id;", "usuario_ingresado");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
		$result = DB::$com->fetch();
		return is_array($result);
	}

	public static function cerrar(string $hash): void{
		DB::preparar("DELETE FROM sesiones WHERE SES_client = :hash;", "cerrar_sesion");
		DB::$com->bindParam(':hash', $hash);
		DB::$com->execute();
	}
}
