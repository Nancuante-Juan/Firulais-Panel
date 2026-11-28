<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/sectores_controller.php";

class VIST_sector{

	public static function listar_sectores_como_opciones(string $selected = ""): void{
		$lista = CONT_sect::listar();
		foreach ($lista as $elem){
			if(!SEX::ver_permiso("rol_empl_editar", $elem["sect_id"])){ continue; }
			echo "<option value='".$elem["sect_id"]."' ".((string)$elem["sect_id"] == $selected ? "selected":"").">".$elem["sect_nombre"]."</option>";
			# Si por alguna razón se encuentra con esto y piensa que esta mal exponer el id del sector al cliente... que sepa que la unica razón por la que esto no se corrijió fue por carencia de tiempo, no porque no lo supieramos.
		}
	}

	public static function listar_sectores_como_opciones_bien_hecho(string $selected = "", bool $reiniciar_rids = true){
		if ($reiniciar_rids){ $_SESSION["SECT_REFS"] = [0 => "",]; }
		
		$lista = CONT_sect::listar();
		foreach ($lista as $elem){
			if(!SEX::ver_permiso("rol_tare_editar", $elem["sect_id"])){ continue; }

			$rid = -99;
			if ($reiniciar_rids){
				$rid = UTIL::unrid($_SESSION["SECT_REFS"]); # random id
				$_SESSION["SECT_REFS"][$rid] = $elem["sect_id"];
			} else {
				$rid = array_search($elem["sect_id"], $_SESSION["SECT_REFS"]);
			}
			
			echo "<option value='".$rid."' ".((string)$elem["sect_id"] == $selected ? "selected":"").">".$elem["sect_nombre"]."</option>";
		}
	}



	public static function vincular_usuarios_y_sectores(array $usuarios){
		$_SESSION["USU_SECT_LINKS"] = [];

		foreach($usuarios as $elem){
			$usuario = array_search($elem["usu_id"], $_SESSION["USU_REFS"]);
			$sector = array_search($elem["rol_sector"], $_SESSION["SECT_REFS"]);
			if (empty($usuario) || empty($sector)){ continue; }
			$_SESSION["USU_SECT_LINKS"][$usuario] = $sector;
		}
	}


	
	public static function listar_sectores():void{
		if(!SEX::perm_es("rol_empl_editar", "todos")){ return; }
		$_SESSION["SECT_REFS"] = [0 => "",];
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
		if(!SEX::perm_es("rol_empl_editar", "todos")){ return; }
		echo "
		<form class='item sector' action='anadir_sector' method='post'>
			<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'>
			<div class='vtext prima'>
				<div>".$elem["sect_nombre"]."</div>
			</div>
			<div class='vtext tert'>
				<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
			</div>
			<button type='submit' title='Editar'><img src='assets/icons/edit.png'></button>
		</form>";
	}



	public static function sect_header(array $elem, string $hash): void{
		if(!SEX::ver_permiso("rol_empl_editar", $elem["sect_id"])){ return; }
		echo "
		<form class='h gap_partes a_cen header sector editable' action='anadir_sector' method='post'>
			<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'>
			<div class='v w_full'>
				<h2>".$elem["sect_nombre"]."</h2>
				<div class='color_min texto_peque'>".$elem["sect_ubicac"]."</div>
			</div>
			<button type='submit' title='Editar'><img src='assets/icons/edit.png'></button>
		</form>";
	}
}