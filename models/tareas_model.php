<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once("core/DB.php");
class MOD_tar {

	public static function listar(int $sect): mixed {
		$usu = $_SESSION["usuario"]["usu_id"];
		DB::preparar("
		SELECT *,
		(COALESCE((t.TAR_asignado = :usu), FALSE)
		AND NOT((tar_estado = 'completo')
		OR (tar_estado = 'para_evaluacion'))) AS x_es_usuario
		FROM tareas t
		LEFT OUTER JOIN usuarios u ON t.TAR_asignado = u.USU_id
		WHERE TAR_sector = :sect
		ORDER BY x_es_usuario DESC, TAR_estado ASC, TAR_limite ASC;",
		"listar_tareas");
		DB::$com->bindParam(':usu', $usu);
		DB::$com->bindParam(':sect', $sect);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	public static function buscar(string $busqueda, string $operacion, int $sect): mixed {
		$usu = $_SESSION["usuario"]["usu_id"];
		DB::preparar("
		SELECT *,
		(COALESCE((t.TAR_asignado = :usu), FALSE)
		AND NOT((tar_estado = 'completo')
		OR (tar_estado = 'para_evaluacion'))) AS x_es_usuario
		FROM tareas t
		LEFT OUTER JOIN usuarios u ON t.TAR_asignado = u.USU_id
		WHERE ".$operacion." ILIKE (:buscar)
		AND TAR_sector = :sect
		ORDER BY x_es_usuario DESC, TAR_estado ASC, TAR_limite ASC;",
		"buscar_tareas_".$operacion);
		DB::$com->bindParam(':usu', $usu);
		DB::$com->bindParam(':sect', $sect);
		DB::$com->bindParam(':buscar', $busqueda);
		DB::$com->execute();
		return DB::$com->fetchAll();
	}
	public static function tarea_especifica (int $id): array {
		DB::preparar("SELECT * FROM tareas WHERE TAR_id = :id LIMIT 1;", "tarea_especifica");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
		return DB::$com->fetch();
	}
	public static function tarea_compleja_especifica (int $id): array {
		DB::preparar("SELECT * FROM tareas t
					LEFT OUTER JOIN usuarios u
					ON t.TAR_asignado = u.USU_id
					JOIN sectores s
					ON t.TAR_sector = s.SECT_id
					WHERE t.TAR_id = :id
					LIMIT 1;", "tarea_especifica_compleja");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
		return DB::$com->fetch();
	}



	public static function anadir(string $nomb, string $desc, int $asig, int $sect, string $limite, string $estado) : void{
		DB::preparar("INSERT INTO tareas VALUES (DEFAULT, :nomb, :desc, ". ($asig!=0?":asig":"NULL") .", :sect, :limite, :estado, NULL);", "anadir_tareas".($asig!=0));
		DB::$com->bindParam(':nomb',   $nomb);
		DB::$com->bindParam(':desc',   $desc);
		if ($asig != 0){
			DB::$com->bindParam(':asig',   $asig);
		}
		DB::$com->bindParam(':sect',   $sect);
		DB::$com->bindParam(':limite', $limite);
		DB::$com->bindParam(':estado', $estado);
		DB::$com->execute();
	}



	public static function modificar(int $id, string $nomb, string $desc, int $asig, int $sect, string $limite, string $estado): void {
		DB::preparar("UPDATE tareas SET
			TAR_nombre      = :nomb,
			TAR_descripcion = :desc,
			TAR_asignado    = ". ($asig!=0?":asig":"NULL") .",
			TAR_sector      = :sect,
			TAR_limite      = :limite,
			TAR_estado      = :estado
			WHERE TAR_id = :id;", "modificar_tareas".($asig!=0));
		DB::$com->bindParam(':id',     $id);
		DB::$com->bindParam(':nomb',   $nomb);
		DB::$com->bindParam(':desc',   $desc);
		if ($asig != 0){
			DB::$com->bindParam(':asig',   $asig);
		}
		DB::$com->bindParam(':sect',   $sect);
		DB::$com->bindParam(':limite', $limite);
		DB::$com->bindParam(':estado', $estado);
		DB::$com->execute();
	}



	public static function modificar_estado(int $id, string $estado): void {
		DB::preparar("UPDATE tareas SET
			TAR_estado = :estado
			WHERE TAR_id = :id;", "modificar_tarea_estado");
		DB::$com->bindParam(':id',     $id);
		DB::$com->bindParam(':estado', $estado);
		DB::$com->execute();
	}



	public static function modificar_asignado(int $id, string $asignado): void {
		DB::preparar("UPDATE tareas SET
			TAR_asignado = :asig
			WHERE TAR_id = :id;", "modificar_tarea_asignado");
		DB::$com->bindParam(':id',     $id);
		DB::$com->bindParam(':asig', $asignado);
		DB::$com->execute();
	}



	public static function modificar_terminado(int $id, mixed $fecha): void {
		DB::preparar("UPDATE tareas SET
			TAR_terminado = :fecha
			WHERE TAR_id = :id;", "modificar_tarea_terminado");
		DB::$com->bindParam(':id',    $id);
		DB::$com->bindParam(':fecha', $fecha);
		DB::$com->execute();
	}



	public static function borrar (int $id): void {
		DB::preparar("DELETE FROM tareas WHERE TAR_id = :id;", "borrar_tarea");
		DB::$com->bindParam(':id', $id);
		DB::$com->execute();
	}

	public static function desaginar_tareas_de_usuario_que_cambio_sector(int $usu_id){
		DB::preparar("UPDATE tareas SET
			TAR_asignado = NULL
			WHERE TAR_asignado = :usu_id;", "desaginar_tareas_de_usuario_que_cambio_sector");
		DB::$com->bindParam(':usu_id', $usu_id);
		DB::$com->execute();
	}
}