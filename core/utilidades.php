<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

/********************/
/* FUNCIONES ÚTILES */
/********************/

class UTIL {
	private static array $prohibido = ['"', "'", ';', '>', '<', "&", "(", ")", "{", "}", "[", "]", "\\", "\$" ];



	public static function esta_sucio(string $text):bool{
		foreach(UTIL::$prohibido as $elem) {
			if (str_contains($text,$elem)) { return true; }
		}
		return false;
	}



	public static function revisar_string(mixed $text, string $tipo, bool $es_necesario = true, int $longitud = 62): bool {
		if (empty($text)){
			if (!$es_necesario){
				return true;
			}

			$_SESSION["error"] .= "ERROR: ingrese ".$tipo.".<br/>";
			return false;
		}

		if (UTIL::esta_sucio($text)){
			$_SESSION["error"] .= "ERROR: ".$tipo." contiene carácteres restringidos como: \" ' < > ; ( ) { } [ ] \\ \$ <br/>"; 
			return false;
		}

		if (strlen($text) > $longitud){
			$_SESSION["error"] .= "ERROR: ".$tipo." es demasiado largo, solo se admiten ".$longitud." carácteres.<br/>"; 
			return false;
		}

		return true;
	}


	
	public static function revisar_enum(mixed $text, array $v_posibles, string $tipo): bool{
		if (empty($text)){
			$_SESSION["error"] .= "ERROR: ingrese ".$tipo.".<br/>";
			return false;
		}

		if (in_array($text, $v_posibles, true)){
			return true;
		}

		$_SESSION["error"] .= "ERROR: ".$tipo." no es válido <br/>"; 
		return false;
	}



	public static function revisar_int (mixed $text, string $tipo, array $longitud = [], bool $es_necesario = true): bool {
		if (empty($text)){
			if (!$es_necesario){
				return true;
			}

			$_SESSION["error"] .= "ERROR: ingrese ".$tipo.".<br/>";
			return false;
		}


		$num = str_replace(".","",$text);
		$num = str_replace(",","",$num);
		$num = str_replace("+","",$num);

		if (intval($num) == 0){
			$_SESSION["error"] .= "ERROR: ".$tipo." no es un número.<br/>";
			return false;
		}

		if ($longitud == []){
			return true;
		}

		foreach($longitud as $elem){
			if (strlen(strval($num)) == $elem){
				return true;
			}
		}
		$_SESSION["error"] .= "ERROR: ".$tipo." no posee la longitud apropiada.<br/>";
		return false;
	}



	public static function corregir_tel (string $text) :int {
		# se asume que ya se ha verificado que el texto sea un número valido con una longitud valida.
		$tel = intval($text);

		if (strlen($text) == 6){
			$tel = 542966 . $tel;
		}
		if (strlen($text) == 10){
			$tel = 54 . $tel;
		}

		return $tel;
	}



	public static function hora(string $text): string{
		return date_format(date_create($text),'H:i');
	}

	public static function fecha_hora(string $text): string{
		return date_format(date_create($text),'j/n/y H:i');
	}



	public static function corr(mixed $text): string{
		if (empty($text)){ return ""; }
		$t = str_replace(UTIL::$prohibido,"",$text);
		return htmlspecialchars($t);
	}



	public static function unrid(array $array):int{ # ID irrepetible
		$id = rand();
		while (key_exists($id, $array)){
			$id = rand();
		}
		return $id;
	}



	public static function minus(string $text): float{
		$spli = explode(":",$text);
		return intval($spli[0])*60 + intval($spli[1]) + intval($spli[2])*0.01;
	}

	public static function unixt(string $text){
		$spli = explode(" ",$text);
		$dia  = explode("-",$spli[0]);
		$basura = explode(".",$spli[1]);
		$hora = explode(":",$basura[0]);
		return mktime($hora[0],$hora[1],$hora[2],$dia[1],$dia[2],$dia[0]);
	}

	public static function clamp(int $value, int $min, int $max):int{
		return min(max($value,$min),$max);
	}
}