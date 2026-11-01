<?php
require_once "models/roles_model.php";
require_once "controllers/sectores_controller.php";
require_once "core/utilidades.php";
class CONT_roles {

	public static function listar_como_opciones(string $selected): void{
		try {
			$lista = MOD_rol::listar();
			foreach ($lista as $elem){
				if ((string)$elem["rol_id"] == $selected){
					echo "<option value='".$elem["rol_id"]."' selected='selected'>".$elem["rol_nombre"]."</option>";
				} else {
					echo "<option value='".$elem["rol_id"]."'>".$elem["rol_nombre"]."</option>";
				}
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}

	public static function listar(): array {
		try {
			$list = MOD_rol::listar();
			if (empty($list)){
				$list = [];
			}
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function listar_por_sectores_en_lista(): void{
		try {
			$sectores_ya_mostrados = [];
			$lista = MOD_rol::listar_por_sector();
			$prev_sector = -1;
			foreach ($lista as $elem){
				if ($prev_sector != $elem["sect_id"]){
					if ($prev_sector != -1){
						echo "</div></div>";
					}
					echo "
					<div class='v gap_partes'>
					<div class='h gap_partes a_cen'>
						<div class='v w_full'>
							<h2>".$elem["sect_nombre"]."</h2>
							<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
						</div>
						<a href='anadir_sector?e=".$elem["sect_id"]."'><img src='assets/icons/edit.png'></a>
					</div>
					<div class='lista'>";
					$sectores_ya_mostrados[] = ($elem["sect_id"]);
					$prev_sector = $elem["sect_id"];
				}

				echo "
				<div class='item'>
					<div class='vtext'>
						<div>".$elem["rol_nombre"]."</div>
					</div>
					<a href='anadir_rol?e=".$elem["rol_id"]."'><img src='assets/icons/edit.png'></a>
				</div>";
			}
			echo "</div></div>";


			# SECTORES SIN MOSTRAR
			$lista_sectores = CONT_sect::listar();
			foreach ($lista_sectores as $elem){
				if (in_array($elem["sect_id"], $sectores_ya_mostrados)) { continue; }

				echo "
				<div class='h gap_partes a_cen'>
					<div class='v w_full'>
						<h2>".$elem["sect_nombre"]."</h2>
						<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
					</div>
					<a href='anadir_sector?e=".$elem["sect_id"]."'><img src='assets/icons/edit.png'></a>
				</div>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}

	private static function crear():void{
		$_SESSION["error"] = "";
		$_SESSION["temp_ROLnombre"] = $_POST["nombre_rol"];
		$_SESSION["temp_ROLsector"] = $_POST["sector_rol"];

		UTIL::revisar_string($_POST["nombre_rol"], "el nombre");
		UTIL::revisar_int($_POST["sector_rol"], "el sector");

		if ($_SESSION["error"] != "") { return; }

		#revisar si el rol ya existe
		$resul = MOD_rol::rol_especifico($_POST["nombre_rol"]);
		if (!empty($resul)){
			$_SESSION["error"] = "ERROR: el rol ya existe.";
			return;
		}


		try {
			MOD_rol::anadir(
				$_POST["nombre_rol"],
				$_POST["sector_rol"]
			);
			$_SESSION["error"] = "Se ha añadido el rol correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}

	
	public static function borrar_intentos_anteriores():void{
		$_SESSION["temp_ROLnombre"] = "";
		$_SESSION["temp_ROLsector"] = "";
	}

	public static function intentar_crear_rol():void{
		CONT_roles::crear();
		header('Location: /anadir_rol');
	}
}