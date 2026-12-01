<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "core/DB.php";
class MOD_sta {
	public static function anadir (string $dia, int $usuario, int $atraso, int $hora_debi): void{
		DB::preparar("
		INSERT INTO estadisticas VALUES (:dia, :usuario, :atraso, 0, :debido, 0);"
		, "anadir_estadisctica");
		DB::$com->bindParam(':usuario', $usuario);
		DB::$com->bindParam(':dia',     $dia);
		DB::$com->bindParam(':atraso',  $atraso);
		DB::$com->bindParam(':debido',  $hora_debi);
		DB::$com->execute();
	}

	public static function modificar (string $dia, int $usuario, int $atraso, int $hora_trab, int $hora_debi, int $tar_comp): void{
		DB::preparar("
		UPDATE estadisticas SET
		STA_atraso        = :atraso,
		STA_horas_trabaja = :hora_trab,
		STA_horas_debidas = :debido,
		STA_tareas_comp   = :tar_comp
		WHERE STA_dia   = :dia
		AND STA_usuario = :usuario;"
		, "modificar_todo_estadistica");
		DB::$com->bindParam(':usuario',  $usuario);
		DB::$com->bindParam(':dia',      $dia);
		DB::$com->bindParam(':atraso',   $atraso);
		DB::$com->bindParam(':hora_trab',$hora_trab);
		DB::$com->bindParam(':debido',   $hora_debi);
		DB::$com->bindParam(':tar_comp', $tar_comp);
		DB::$com->execute();
	}

	public static function modificar_horas_trab (string $dia, int $usuario, int $horas): void{
		DB::preparar("
		UPDATE estadisticas SET
		STA_horas_trabaja = :hora_trab
		WHERE STA_dia   = :dia
		AND STA_usuario = :usuario;"
		, "modificar_estadistica_horas");
		DB::$com->bindParam(':usuario',  $usuario);
		DB::$com->bindParam(':dia',      $dia);
		DB::$com->bindParam(':hora_trab',$horas);
		DB::$com->execute();
	}

	public static function recalcular_tareas_hechas (): void{
		DB::preparar("
		UPDATE estadisticas SET
		STA_tareas_comp = 
		(SELECT COUNT(*) FROM tareas WHERE (TAR_estado = 'completo') AND (TAR_terminado = STA_dia) AND (TAR_asignado = STA_usuario));"
		, "modificar_estadistica_tareas");
		DB::$com->execute();
		DB::$com->execute();
	}

	public static function leer_especificico(string $dia, int $usuario): mixed{
		DB::preparar("
		SELECT * FROM estadisticas
		WHERE STA_dia   = :dia
		AND STA_usuario = :usuario
		LIMIT 1;"
		, "leer_estadisctica_especifica");
		DB::$com->bindParam(':usuario', $usuario);
		DB::$com->bindParam(':dia',     $dia);
		DB::$com->execute();
		return DB::$com->fetch();
	}

	public static function leer(int $usuario): mixed{
		DB::preparar("
		SELECT * FROM estadisticas
		WHERE STA_usuario = :usuario
		ORDER BY STA_dia;"
		, "leer_estadisctica");
		DB::$com->bindParam(':usuario', $usuario);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}

	public static function promedia (int $usuario){
		DB::preparar("
		SELECT AVG(sta_tareas_comp) FROM estadisticas
		WHERE STA_usuario = :usuario;"
		, "promedia_estadisticas");
		DB::$com->bindParam(':usuario', $usuario);
		DB::$com->execute();
		return DB::$com->fetch();
	}
}