<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
require_once "views/sector/VIST_sector.php";

class VIST_rol {
	public static array $lista_roles = [];

	public static function listar_roles_como_opciones(string $selected): void{
		VIST_rol::$lista_roles = CONT_roles::listar();
		foreach (VIST_rol::$lista_roles as $elem){
			if(!SEX::ver_permiso("rol_empl_editar", $elem["rol_sector"])){ continue; }
			echo "<option value='".$elem["rol_id"]."' id='rol_id".$elem["rol_id"]."' ".((string)$elem["rol_id"] == $selected ? "selected":"").">".$elem["rol_nombre"]."</option>";
			# Si por alguna razón se encuentra con esto y piensa que esta mal exponer el id del rol al cliente... que sepa que la unica razón por la que esto no se corrijió fue por carencia de tiempo, no porque no lo supieramos.
		}
	}



	public static function listar_roles(string $t):void{
		$_SESSION["SECT_REFS"] = [0 => "",];
		$_SESSION["EDIT_SECT"] = -99;
		$_SESSION["ROL_REFS"] = [0 => "",];
		$_SESSION["EDIT_ROL"] = -99;
		
		$lista = CONT_roles::listar_por_sectores_en_lista($t);
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron ".$t."es con ese nombre</div>";
			return;
		}
		
		$sectores_ya_mostrados = [];
		$prev_sector = -1;
		foreach ($lista as $elem){
			if(!SEX::ver_permiso("rol_empl_editar", $elem["rol_sector"])){ continue; }
			if ($prev_sector != $elem["sect_id"]){
				$hash = rand();
				while(key_exists($hash, $_SESSION["SECT_REFS"])){
					$hash = rand();
				}
				$_SESSION["SECT_REFS"][$hash] = $elem["sect_id"];
			
				if ($prev_sector != -1){ echo "</div></div>";}
				echo "<div class='v gap_partes'>";
				
				VIST_sector::sect_header($elem,$hash);
				
				echo "<div class='lista'>";
				$sectores_ya_mostrados[] = ($elem["sect_id"]);
				$prev_sector = $elem["sect_id"];
			}

			
			$hash = rand();
			while(key_exists($hash, $_SESSION["ROL_REFS"])){
				$hash = rand();
			}
			$_SESSION["ROL_REFS"][$hash] = $elem["rol_id"];

			VIST_rol::rol_item($elem, $hash);
		}
		echo "</div></div>";

		if ($t == "sector"){return;}
		
		# SECTORES SIN MOSTRAR
		if(!SEX::perm_es("rol_empl_editar", "todos")){ return; }
		$lista_sectores = CONT_sect::listar();
		foreach ($lista_sectores as $elem){
			$hash = rand();
			while(key_exists($hash, $_SESSION["SECT_REFS"])){
				$hash = rand();
			}
			$_SESSION["SECT_REFS"][$hash] = $elem["sect_id"];
			
			if (in_array($elem["sect_id"], $sectores_ya_mostrados)) { continue; }
			VIST_sector::sect_header($elem, $hash);
		}
	}



	public static function rol_item(array $elem, string $hash):void {
		if(!SEX::ver_permiso("rol_empl_editar", $elem["rol_sector"])){ return; }
		echo "
		<form class='item rol' action='anadir_rol' method='post'>
			<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'>
			<div class='vtext prima'>
				<div>".$elem["rol_nombre"]."</div>
			</div>
			<button type='submit' title='Editar'><img src='assets/icons/edit.png'></button>
		</form>";
	}
}