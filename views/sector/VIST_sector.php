<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

class VIST_sector{
	public static function listar_sectores_como_opciones(string $selected): void{
		$lista = CONT_sect::listar();
		foreach ($lista as $elem){
			echo "<option value='".$elem["sect_id"]."' ".((string)$elem["sect_id"] == $selected ? "selected":"").">".$elem["sect_nombre"]."</option>";
		}
	}

	
	public static function listar_sectores():void{
		$lista = CONT_sect::listabusca_sectores();
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron sectores con ese nombre</div>";
			return;
		}
		
		echo "<div class='lista'>";
		foreach ($lista as $elem){
			echo "
			<div class='item'>
				<div class='vtext'>
					<div>".$elem["sect_nombre"]."</div>
				</div>
				<div class='vtext tert'>
					<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
				</div>
				<a href='anadir_sector?e=".$elem["sect_id"]."'><img src='assets/icons/edit.png'></a>
			</div>";
		}
		echo "</div>";
	}
}