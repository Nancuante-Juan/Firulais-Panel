<?php
require_once "models/roles_model.php";
require_once "controllers/sectores_controller.php";
require_once "core/utilidades.php";
class CONT_roles {

	public static function listar_como_opciones(string $selected = ""): void{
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
		
		UTIL::revisar_string($_POST["rol_nombre"], "el nombre");
		UTIL::revisar_int($_POST["rol_sector"], "el sector");
		
		if ($_SESSION["error"] != "") { return; }
		
		#revisar si el rol ya existe
		$resul = MOD_rol::rol_especifico($_POST["rol_nombre"]);
		if (!empty($resul)){ $_SESSION["error"] .= "ERROR: ya hay otro rol con el mismo nombre.<br/>"; return; }
		
		try {
			MOD_rol::anadir(
				$_POST["rol_nombre"],
				$_POST["rol_sector"]
			);
			$_SESSION["error"] = "Se ha añadido el rol correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}



	public static function intentar_crear_rol():void{
		CONT_roles::crear();
		header('Location: /anadir_rol');
	}



	public static function recuperar_rol(int $r_id):array{
		try {
			$resul = MOD_rol::rol_especifico_por_id($r_id);
			if (empty($resul)) { return []; }
			return $resul;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}



	public static function intentar_modificar_rol():void{
		CONT_roles::modificar_rol();
		if ((str_contains($_SESSION["error"], "correctamente"))) {
			header('Location:/lista_roles');
		} else {
			header('Location:/anadir_rol?e='.$_GET["e"]);
		}
	}

	private static function modificar_rol():void {
		$_SESSION["error"] = "";

		UTIL::revisar_int($_GET["e"], "el ID del rol");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_rol::rol_especifico_por_id($_GET["e"]);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el rol no existe.<br/>"; }
		UTIL::revisar_string($_POST["rol_nombre"], "el nombre del rol");
		UTIL::revisar_int($_POST["rol_sector"], "el sector");
		$resul2 = MOD_rol::rol_especifico($_POST["rol_nombre"]);
		if (!empty($resul2)){ if ($resul2["rol_id"] != $_GET["e"]) { $_SESSION["error"] .= "ERROR: ya hay otro rol con el mismo nombre.<br/>"; }}
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_rol::modificar(
				intval($_GET["e"]),
				$_POST["rol_nombre"],
				$_POST["rol_sector"],
			);
			$_SESSION["error"] = "Se ha modificado el rol ".$_POST["rol_nombre"]." correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}



	public static function intentar_borrar_rol():void {
		CONT_roles::borrar_rol();
		header('Location: /lista_roles');
	}

	private static function borrar_rol():void {
		$_SESSION["error"] = "";
		
		UTIL::revisar_int($_GET["e"], "el ID del rol");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_rol::rol_especifico_por_id($_GET["e"]);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el rol no existe. <br/>"; }
		if ($_SESSION["error"] != "") { return; }

		require_once "models/usuarios_model.php";
		$resul2 = MOD_usu::usuarios_con_rol($_GET["e"]);
		if (!empty($resul2)){ $_SESSION["error"] .= "ERROR: siguen habiendo usuarios con este rol. <br/>"; }
		if ($_SESSION["error"] != "") { return; }
		
		try {
			MOD_rol::borrar( intval($_GET["e"]) );
			$_SESSION["error"] = "Se ha eliminado el rol ".$resul["rol_nombre"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}
}