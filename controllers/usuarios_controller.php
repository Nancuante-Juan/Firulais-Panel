<?php
require_once "models/usuarios_model.php";
require_once "controllers/sesiones_controller.php";
require_once "core/utilidades.php";
class CONT_usu {
	private static function comprobar():void{
		$_SESSION["temp_LOGnombre"] = $_POST["nombre_ingresado"];

		if (!UTIL::revisar_string($_POST["nombre_ingresado"], "el nombre de usuario")){ return; }
		if (!UTIL::revisar_string($_POST["contrasena_ingresada"], "la contraseña")){ return; }

		try {
			$resul = MOD_usu::usuario_especifico($_POST["nombre_ingresado"]);
			
			if (empty($resul)){
				$_SESSION["error"] = "ERROR: el usuario no existe.";
				return;
			} 

			if (!password_verify($_POST["contrasena_ingresada"], $resul['usu_contra'])) {
				$_SESSION["error"] = "ERROR: contraseña incorrecta.";
				return;
			}

			SEX::establecer($resul["usu_id"]);

		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}



	public static function intentar_iniciar():void {
		CONT_usu::comprobar();
		header('Location: /');
	}



	private static function crear(): void {
		$_SESSION["error"] = "";
		$_SESSION["temp_LOGnombre"] = $_POST["nombre_ingresado"];
		$_SESSION["temp_LOGcontra"] = $_POST["contrasena_ingresada"];
		$_SESSION["temp_LOGnom_co"] = $_POST["nomb_comp"];
		$_SESSION["temp_LOGrol"]    = $_POST["rol"];
		$_SESSION["temp_LOGdni"]    = $_POST["dni"];
		$_SESSION["temp_LOGcuil"]   = $_POST["cuil"];
		$_SESSION["temp_LOGtelef"]  = $_POST["telef"];
		$_SESSION["temp_LOGcorreo"] = $_POST["correo"];


		UTIL::revisar_string($_POST["nombre_ingresado"], "el nombre de usuario");
		UTIL::revisar_string($_POST["contrasena_ingresada"], "la contraseña");
		UTIL::revisar_string($_POST["nomb_comp"], "el nombre completo");
		UTIL::revisar_string($_POST["correo"], "el correo", false, 254);

		if (empty($_POST["rol"])){ $_SESSION["error"] .= "ERROR: dele un rol al usuario.<br/>"; }
		UTIL::revisar_int($_POST["dni"], "el DNI", [8]);
		UTIL::revisar_int($_POST["cuil"], "el CUIL", [11]);
		UTIL::revisar_int($_POST["telef"], "el teléfono", [6,10,11,12,13,14], false);
		$telefono = UTIL::corregir_tel($_POST["telef"]);

		if ($_SESSION["error"] != "") { return; }

		#verfica que el usuairo no exista
		$resul = MOD_usu::usuario_especifico($_POST["nombre_ingresado"]);
		if (!empty($resul)){
			$_SESSION["error"] = "ERROR: el usuario ya existe.";
			return;
		}

		try {
			MOD_usu::anadir(
				$_POST["nombre_ingresado"],
				password_hash($_POST['contrasena_ingresada'], PASSWORD_BCRYPT),
				$_POST["rol"],
				$_POST["nomb_comp"],
				$_POST["dni"],
				$_POST["cuil"],
				$telefono,
				$_POST["correo"],
			);
			$_SESSION["error"] = "Se ha añadido el usuario correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}



	public static function borrar_intentos_anteriores():void{
		$_SESSION["temp_LOGnombre"] = "";
		$_SESSION["temp_LOGcontra"] = "";
		$_SESSION["temp_LOGnom_co"] = "";
		$_SESSION["temp_LOGrol"]    = "";
		$_SESSION["temp_LOGdni"]    = "";
		$_SESSION["temp_LOGcuil"]   = "";
		$_SESSION["temp_LOGtelef"]  = "";
		$_SESSION["temp_LOGcorreo"] = "";
	}



	public static function intentar_crear_usuario():void{
		CONT_usu::crear();
		header('Location: /anadir_usuario');
	}


	
	public static function listar_en_lista(): void{
		try {
			echo "<div class='lista'>";
			$lista = MOD_usu::listar();
			foreach ($lista as $elem){
				echo "
				<div class='item'>
					<div class='vtext'>
						<div>".$elem["usu_nombre_completo"]."</div>
						<div class='texto_peque color_min'>".$elem["usu_dni"]." (".$elem["usu_cuil"].")</div>
					</div>
					<div class='vtext tert'>
						<div>".$elem["rol_nombre"]."</div>
						<div class='texto_peque color_min'>".$elem["sect_nombre"]."</div>
					</div>
					<div class='grupo h'>
						<a href='tel:+".$elem["usu_tel"]."' title='+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>
						<a href='mailto:".$elem["usu_correo"]."' title='".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>
					</div>
					<a><img src='assets/icons/edit.png'></a>
				</div>";
			}
			echo "</div>";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}



	public static function listar_por_sector_en_lista(): void{
		try {
			$lista = MOD_usu::listar();
			$prev_sector = -1;
			foreach ($lista as $elem){
				if ($prev_sector != $elem["sect_id"]){
					if ($prev_sector != -1){
						echo "</div></div>";
					}
					echo "
					<div class='v gap_partes'>
					<h2 class='w_full'>".$elem["sect_nombre"]."</h2>
					<div class='lista'>";
					$prev_sector = $elem["sect_id"];
				}

				echo "
				<div class='item'>
					<div class='vtext'>
						<div>".$elem["usu_nombre_completo"]."</div>
						<div class='texto_peque color_min'>".$elem["usu_dni"]." (".$elem["usu_cuil"].")</div>
					</div>
					<div class='vtext tert'>
						<div class='texto_peque color_min'>".$elem["rol_nombre"]."</div>
					</div>
					<div class='grupo h'>
						<a href='tel:+".$elem["usu_tel"]."' title='+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>
						<a href='mailto:".$elem["usu_correo"]."' title='".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>
					</div>
					<a href='anadir_usuario?e=".$elem["usu_id"]."'><img src='assets/icons/edit.png'></a>
				</div>";
			}
			
			echo "</div></div>";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return;
		}
	}
}