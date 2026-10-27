<?php
require_once "models/roles_model.php";
require_once "core/utilidades.php";
class CONT_roles {

	public static function listar_como_opciones(): void{
		try {
			$lista = MOD_rol::listar();
			foreach ($lista as $elem){
				echo "<option value='".$elem["rol_id"]."'>".$elem["rol_nombre"]."</option>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}

	public static function listar(): mixed{
		try {
			return MOD_rol::listar();
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function listar_por_sectores_en_lista(){
		try {
			$lista = MOD_rol::listar();
			$prev_sector = "";
			foreach ($lista as $elem){
				if ($prev_sector != $elem["rol_nombre"]){
					if ($prev_sector != ""){
						echo "</div></div>";
					}
					echo "
					<div class='v gap_partes'>
					<div class='h gap_partes a_cen'>
						<h2 class='w_full'>".$elem["rol_nombre"]."</h2>
						<a><img src='assets/icons/edit.png'></a>
					</div>
					<div class='lista'>";
				}

				echo "
				<div class='item'>
					<div class='vtext'>
						<div>".$elem["rol_nombre"]."</div>
					</div>
					<a><img src='assets/icons/edit.png'></a>
				</div>";
			}
			echo "</div></div>";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}
}