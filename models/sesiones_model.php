<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once("core/DB.php");
class MOD_sex {
	private static string $ultima_accion = "";
	private static PDOStatement $com;

	private static function preparar(string $sql, string $operacion): void{
		if (MOD_sex::$ultima_accion != $operacion){
			MOD_sex::$com = DB::$CONN->prepare($sql);
		}
		MOD_sex::$ultima_accion = $operacion;
	}

	public static function anadir(string $hash_cliente, int $usu_id) : void{
		MOD_sex::preparar("INSERT INTO sesiones VALUES (DEFAULT, :yo, DEFAULT, :usu_id);", "anadir");
		MOD_sex::$com->bindParam(':yo',     $hash_cliente);
		MOD_sex::$com->bindParam(':usu_id', $usu_id);
		MOD_sex::$com->execute();
	}

	public static function eliminar_restos(): void{
		MOD_sex::preparar("DELETE FROM sesiones WHERE current_timestamp > SES_expira;" ,"eliminar_restos");
		MOD_sex::$com->execute();
	}

	public static function comprobar_sesion(string $hash): bool {
		MOD_sex::preparar("SELECT * FROM sesiones WHERE SES_client = :hash;", "solicitar");
		MOD_sex::$com->bindParam(':hash', $hash);
		MOD_sex::$com->execute();
		$result = MOD_sex::$com->fetchAll();
		if (is_array($result)){
			return sizeof($result) > 0;
		} else { return false; }
	}
}
