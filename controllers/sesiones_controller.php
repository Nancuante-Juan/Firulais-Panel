<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/sesiones_model.php";
require_once "controllers/usuarios_controller.php";
require_once "controllers/estadisticas_controller.php";
require_once "core/utilidades.php";

class SEX {
	public static array $esta_posibles = ['no', 'sector', 'todos'];
	public static array $perm_posibles = ['rol_empl_editar', 'rol_empl_contacto', 'rol_tare_editar', 'rol_pase_editar'];

	public static function establecer(int $usu_id): void{
		try {
			SEX::eliminar_restos();
			if (MOD_sex::usuario_ya_ingresado($usu_id)){ $_SESSION["error"] = "ERROR: este usuario ya ingresó.<br/>"; return; }

			$hash = hash('sha512', rand());
			while (MOD_sex::comprobar_sesion($hash) != -99){
				$hash = hash('sha512', rand()); # por si alinean los planetas y obtienes un hash ya usado (lo que es casi matematicamente imposible pero mejor prevenir que curar);
			}
			
			setcookie("SEX_HASH" , $hash , time()+24*60*60*1); # Dura una hora
			MOD_sex::anadir($hash, $usu_id);
		} catch (Exception $e) {
			$_SESSION["error"] = "No se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}

	public static function verificar_login(): bool{
		if (!array_key_exists("SEX_HASH", $_COOKIE)){
			return false;
		}

		try {
			SEX::eliminar_restos();
			$_SESSION["usu_id"] = MOD_sex::comprobar_sesion($_COOKIE["SEX_HASH"]);
			if ($_SESSION["usu_id"] != -99){
				$_SESSION["usuario"] = CONT_usu::recuperar_usuario($_SESSION["usu_id"]);
				CONT_sta::intentar_crear_estadistica();
			}
			return $_SESSION["usu_id"] == -99?false:true;
		} catch (Exception $e) {
			$_SESSION["error"] = $e;
			return false;
		}
	}

	public static function cerrar_sesion():void{
		try {
			CONT_sta::anadir_horas();
			MOD_sex::cerrar($_COOKIE["SEX_HASH"]);
			SEX::eliminar_restos();
		} catch (Exception $e){
			$_SESSION["error"] = "No se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_cerrar_sesion():void{
		SEX::cerrar_sesion();
		header('Location: /');
	}

	public static function eliminar_restos(){
		$lista = MOD_sex::agarrar_vencidas();
		foreach ($lista as $elem){
			CONT_sta::anadir_horas($elem["ses_usuari"]);
		}
		try {
			MOD_sex::eliminar_restos();
		} catch (Exception $e){
			$_SESSION["error"] = "No se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}




	public static function perm_es(string $permiso, string $estado):bool{
		if (!in_array($permiso, SEX::$perm_posibles)) { return false; }
		if (!in_array($estado,  SEX::$esta_posibles)) { return false; }

		return ($_SESSION["usuario"][$permiso] == $estado);
	}


	public static function ver_permiso(string $permiso, int $sector = -99, bool $es_sector_obligatorio = true): bool{
		if (!in_array($permiso, SEX::$perm_posibles)) { return false; }

		if($es_sector_obligatorio){
			if ($sector > 0){
				if ($_SESSION["usuario"][$permiso] == "sector"){
					return (intval($_SESSION["usuario"]["rol_sector"]) == $sector);
				}
			}
		} else{
			return true;
		}

		return ($_SESSION["usuario"][$permiso] == "todos");
	}

	public static function ver_permiso_y_redigir(string $permiso, int $sector = -99, bool $es_sector_obligatorio = true): bool{
		if (!in_array($permiso, SEX::$perm_posibles)) { $_SESSION["error"] .= "ERROR: permiso inexistente.<br/>"; header('Location: /'); return false; }

		$puede = SEX::ver_permiso($permiso, $sector, $es_sector_obligatorio);
		if (!$puede){
			switch ($permiso){
				case "rol_empl_editar":
					if ($_SESSION["usuario"][$permiso] == "sector"){
						$_SESSION["error"] .= "ERROR: no tienes permiso para añadir o modificar usuarios en este sector.<br/>"; break;
					}
					$_SESSION["error"] .= "ERROR: no tienes permiso para añadir o modificar usuarios, sectores o roles.<br/>"; break;
				case "rol_tare_editar":
					$_SESSION["error"] .= "ERROR: no tienes permiso para añadir o modificar estas tareas.<br/>"; break;
				case "rol_pase_editar":
					$_SESSION["error"] .= "ERROR: no tienes permiso para añadir o modificar estas estadisticas.<br/>"; break;
			}
			header('Location: /lista');
		}
		return $puede;
	}


	public static function tiempo_restante(): float{
		try {
			$t = MOD_sex::ver_tiempos($_COOKIE["SEX_HASH"]);
			return UTIL::unixt($t["ses_expira"]) - time() - 60;
		} catch (Exception $e) {
			$_SESSION["error"] = "No se pudo acceder a la DB.<br/>".htmlspecialchars($e);
			return -999999;
		}
	}

	public static function extender_sesion(string $cook) : string{
		if (empty($cook)){ return "¿Quien eres?"; }
		try {
			CONT_sta::anadir_horas();
			MOD_sex::extender_sesion($cook);
			return "Sesión renovada con éxito";
		} catch (Exception $e) {
			return "No se pudo acceder a la DB. ".$e;
		}
	}
}