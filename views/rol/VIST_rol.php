<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

class VIST_rol {
	public static array $lista_roles = [];

	public static function listar_roles_como_opciones(string $selected): void{
		VIST_rol::$lista_roles = CONT_roles::listar();
		foreach (VIST_rol::$lista_roles as $elem){
			echo "<option value='".$elem["rol_id"]."' id='rol_id".$elem["rol_id"]."' ".((string)$elem["rol_id"] == $selected ? "selected":"").">".$elem["rol_nombre"]."</option>";
		}
	}



	public static function listar_roles(string $t):void{
		$lista = CONT_roles::listar_por_sectores_en_lista($t);
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron ".$t."es con ese nombre</div>";
			return;
		}
		$sectores_ya_mostrados = [];
		$prev_sector = -1;
		foreach ($lista as $elem){
			if ($prev_sector != $elem["sect_id"]){
				if ($prev_sector != -1){ echo "</div></div>";}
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

		if ($t == "sector"){return;}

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
	}
}