<?php
/********************/
/* FUNCIONES ÚTILES */
/********************/

class UTIL {
	private static array $prohibido = ['"', "'", ':', ';'];

	public static function esta_sucio(string $text):bool{
		foreach(UTIL::$prohibido as $elem) {
			if (str_contains($text,$elem)) { return true; }
		}
		return false;
	}
}