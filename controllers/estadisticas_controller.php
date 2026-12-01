<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "models/estadisticas_model.php";
require_once "controllers/usuarios_controller.php";

class CONT_sta{
	public static function leer_especifico(string $dia, int $usu) : array{
		try{
			$lista = MOD_sta::leer_especificico($dia, $usu);
			if (empty($lista)) { return []; }
			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
			return [];
		}
	}
	public static function leer(int $usu) : array{
		try{
			$lista = MOD_sta::leer($usu);
			if (empty($lista)) { return []; }
			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
			return [];
		}
	}
	public static function leer_promedio(int $usu) : array{
		try{
			$lista = MOD_sta::promedia($usu);
			if (empty($lista)) { return []; }
			return $lista;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
			return [];
		}
	}

	public static function intentar_crear_estadistica(string $dia = "", int $usu = 0): void{
		if (empty($_SESSION["usuario"])){
			$_SESSION["error"] .= "ERROR: el usuario no ha iniciado sesión.<br/>"; return;
		}
		if ($dia == ""){
			$dia = $_SESSION["usuario"]["x_dia_trabajando"];
		}
		if ($usu == 0){
			$usu = $_SESSION["usuario"]["usu_id"];
		}
		$chk_exist = CONT_sta::leer_especifico($dia, $usu);
		if ($chk_exist != []){ return; }
		$usuario_dat = CONT_usu::recuperar_usuario($usu);
		if ($usuario_dat == []){ $_SESSION["error"] .= "ERROR: no se pudo acceder al usuario.<br/>"; return; }
		$atraso = intval(UTIL::minus(date("H:i")) - $usuario_dat["x_entrada"]);
		$debido = intval($usuario_dat["x_horas_debidas"]);
		try {
			MOD_sta::anadir($dia, $usu, $atraso, $debido);
		} catch (Exception $e) {
			$_SESSION["error"] .= "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}

	public static function anadir_horas(int $usu = 0){
		if ($usu == 0){
			if (empty($_SESSION["usuario"])){ $_SESSION["error"] .= "ERROR: el usuario no ha iniciado sesión.<br/>"; return; }
			$usu = $_SESSION["usuario"]["usu_id"];
		}
		$usuario = CONT_usu::recuperar_usuario($usu);
		if ($usuario == []){ $_SESSION["error"] .= "ERROR: no existe ese usuario.<br/>"; return; }
		$dia = $usuario["x_dia_trabajando"];
		$chk_exist = CONT_sta::leer_especifico($dia, $usu);
		$horas = intval($chk_exist["sta_horas_trabaja"]) ;
		if ($chk_exist == []){
			CONT_sta::intentar_crear_estadistica();
		} else {
			$add = (9 - intval(ceil((UTIL::unixt($usuario["ses_expira"]) - time() - 60)/60.0)));
			if ($add < 0){
				$add = 0;
			}
			if ($add > 9){
				$add = 9;
			}
			$horas += $add;
		}
		try {
			MOD_sta::modificar_horas_trab($dia, $usu, $horas);
		} catch (Exception $e) {
			$_SESSION["error"] .= "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}

	public static function actualizar_estadisticas_tareas(int $usu, string $dia = ""){
		if ($usu != 0){
			if ($dia == ""){ $dia = $_SESSION["usuario"]["x_dia_trabajando"]; }
			$chk_exist = CONT_sta::leer_especifico($dia, $usu);
			if ($chk_exist == []){ CONT_sta::intentar_crear_estadistica($dia, $usu); }
		}
		try {
			MOD_sta::recalcular_tareas_hechas();
		} catch (Exception $e) {
			$_SESSION["error"] .= "ERROR: no se pudo acceder a la DB.<br/>".htmlspecialchars($e);
		}
	}
	public static function intentar_actualizar_estadisticas(){
		CONT_sta::actualizar_estadisticas_tareas(intval($_SESSION["uo_usuario"]), $_SESSION["uo_dia"]); // UO = ultima operacion
		header('Location: /tareas');
	}
}