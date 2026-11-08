<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once 'config/config.php';

class DB {
	public static PDO $CONN;

	public static function establish_connection(){
		try {
			DB::$CONN = new PDO("pgsql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";", DB_USER, DB_PASS);

			# Excepciones en caso de error
			DB::$CONN->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			# Modo Fetch para las consultas (?)
			DB::$CONN->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
		} catch (PDOException $e){
			die("No se pudo conectar a la base de datos: " . $e->getMessage());
		}
	}



	private static string $ultima_accion = "";
	public  static PDOStatement $com;
	public static function preparar(string $sql, string $operation): void{
		if (DB::$ultima_accion != $operation){
			DB::$com = DB::$CONN->prepare($sql);
		}
		DB::$ultima_accion = $operation;
	}
}