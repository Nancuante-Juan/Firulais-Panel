<?php
require_once 'config/config.php';

class Database
{
	public static PDO $CONN;

	public static function establish_conection(){
		try {
			$CONN = new PDO("pgsql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";", DB_USER, DB_PASS);

			# Excepciones en caso de error
			$CONN->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			# Modo Fetch para las consultas (?)
			$CONN->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
		} catch (PDOException $e){
			die("No se pudo conectar a la base de datos: " . $e->getMessage());
		}
	}

	public static function close_connection(){
		$CONN = null;
	}
}