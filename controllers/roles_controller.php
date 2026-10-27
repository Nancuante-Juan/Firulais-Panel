<?php
require_once "models/roles_model.php";
require_once "controllers/sectores_controller.php";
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

	public static function listar(): array {
		try {
			$list = MOD_rol::listar();
			if (empty($list)){
				$list = [];
			}
			return $list;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function listar_por_sectores_en_lista(){
		try {
			$sectores_ya_mostrados = [];
			$lista = MOD_rol::listar_por_sector();
			$prev_sector = "";
			foreach ($lista as $elem){
				if ($prev_sector != $elem["sect_nombre"]){
					if ($prev_sector != ""){
						echo "</div></div>";
					}
					echo "
					<div class='v gap_partes'>
					<div class='h gap_partes a_cen'>
						<div class='v w_full'>
							<h2>".$elem["sect_nombre"]."</h2>
							<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
						</div>
						<a><img src='assets/icons/edit.png'></a>
					</div>
					<div class='lista'>";
					$sectores_ya_mostrados[] = ($elem["sect_nombre"]);
					$prev_sector = $elem["sect_nombre"];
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


			# SECTORES SIN MOSTRAR
			$lista_sectores = CONT_sect::listar();
			foreach ($lista_sectores as $elem){
				if (in_array($elem["sect_nombre"], $sectores_ya_mostrados)) { continue; }

				echo "
				<div class='h gap_partes a_cen'>
					<div class='v w_full'>
						<h2>".$elem["sect_nombre"]."</h2>
						<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
					</div>
					<a><img src='assets/icons/edit.png'></a>
				</div>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}
}