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
		$_SESSION["SECT_REFS"] = ["" => "",];
		$_SESSION["EDIT_SECT"] = -99;

		$lista = CONT_sect::listabusca_sectores();
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron sectores con ese nombre</div>";
			return;
		}
		
		echo "<div class='lista'>";
		foreach ($lista as $elem){
			$hash = rand();
			while(key_exists($hash, $_SESSION["SECT_REFS"])){
				$hash = rand();
			}
			$_SESSION["SECT_REFS"][$hash] = $elem["sect_id"];


			VIST_sector::sect_item($elem, $hash);
		}
		echo "</div>";
	}



	public static function sect_item(array $elem, string $hash): void{
		echo "
		<form class='item sector' action='anadir_sector' method='post'>
			<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'>
			<div class='vtext prima'>
				<div>".$elem["sect_nombre"]."</div>
			</div>
			<div class='vtext tert'>
				<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
			</div>
			<button type='submit'><img src='assets/icons/edit.png'></button>
		</form>";
	}



	public static function sect_header(array $elem, string $hash): void{
		echo "
		<form class='h gap_partes a_cen header sector editable' action='anadir_sector' method='post'>
			<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'>
			<div class='v w_full'>
				<h2>".$elem["sect_nombre"]."</h2>
				<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
			</div>
			<button type='submit'><img src='assets/icons/edit.png'></button>
		</form>";
	}
}