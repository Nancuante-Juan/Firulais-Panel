<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/sesiones_model.php";

class SEX {
	public static function iniciar (): void {
		setcookie("SEX_HASH" , hash('sha512', rand()) , time()+60*60*1); #Dura una hora
	}

	public static function establecer(int $usu_id): void{
		try {
			MOD_sex::eliminar_restos();
			MOD_sex::anadir($_COOKIE["SEX_HASH"], $usu_id);
		} catch (Exception $e) {
			$_SESSION["error"] = $e;
		}
	}

	public static function verificar_login(): bool{
		if (!array_key_exists("SEX_HASH", $_COOKIE)){
			return false;
		}

		try {
			MOD_sex::eliminar_restos();
			
			return MOD_sex::comprobar_sesion($_COOKIE["SEX_HASH"]);
		} catch (Exception $e) {
			$_SESSION["error"] = $e;
			return false;
		}
	}
}