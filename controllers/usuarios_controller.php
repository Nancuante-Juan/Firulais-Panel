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
				if ($_POST["nombre_ingresado"] == "ADMIN") {
					$_SESSION["error"] .= "ERROR: algún pendejo borró la cuenta de ADMIN y ahora no se puede acceder al sistema xd.<br/>";
					return;
				}
				$_SESSION["error"] .= "ERROR: el usuario no existe.<br/>";
				return;
			} 

			if (!password_verify($_POST["contrasena_ingresada"], $resul['usu_contra'])) {
				$_SESSION["error"] .= "ERROR: contraseña incorrecta.<br/>";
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

		UTIL::revisar_string($_POST["usu_nombre"], "el nombre de usuario");
		UTIL::revisar_string($_POST["usu_contra"], "la contraseña");
		UTIL::revisar_string($_POST["usu_nomb_comp"], "el nombre completo");
		UTIL::revisar_string($_POST["usu_correo"], "el correo", false, 254);

		if (empty($_POST["usu_rol"])){ $_SESSION["error"] .= "ERROR: dele un rol al usuario.<br/>"; }
		UTIL::revisar_int($_POST["usu_dni"], "el DNI", [8]);
		UTIL::revisar_int($_POST["usu_cuil"], "el CUIL", [11]);
		UTIL::revisar_int($_POST["usu_telef"], "el teléfono", [6,10,11,12,13,14], false);

		if ($_SESSION["error"] != "") { return; }

		#verfica que el usuairo no exista
		$resul = MOD_usu::usuario_especifico($_POST["usu_nombre"]);
		if (!empty($resul)){ $_SESSION["error"] .= "ERROR: ya hay otro usuario con el mismo nombre.<br/>"; return; }
		
		$telefono = UTIL::corregir_tel($_POST["usu_telef"]);

		try {
			MOD_usu::anadir(
				$_POST["usu_nombre"],
				password_hash($_POST['usu_contra'], PASSWORD_BCRYPT),
				$_POST["usu_rol"],
				$_POST["usu_nomb_comp"],
				$_POST["usu_dni"],
				$_POST["usu_cuil"],
				$telefono,
				$_POST["usu_correo"],
			);
			$_SESSION["error"] = "Se ha añadido el usuario correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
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
						<div class='texto_peque color_min'>".number_format($elem["usu_dni"],0," ", ".")." (".number_format($elem["usu_cuil"],0," ", ".").")</div>
					</div>
					<div class='vtext tert'>
						<div>".$elem["rol_nombre"]."</div>
						<div class='texto_peque color_min'>".$elem["sect_nombre"]."</div>
					</div>
					<div class='grupo h'>
						<a href='tel:+".$elem["usu_tel"]."' title='+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>
						<a href='mailto:".$elem["usu_correo"]."' title='".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>
					</div>
					<a href='anadir_usuario?e=".$elem["usu_id"]."'><img src='assets/icons/edit.png'></a>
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
			$b = "";
			if (isset($_GET["b"])){
				if (!empty($_GET["b"])){
					if (UTIL::revisar_string($_GET["b"],"la busqueda")){
						$b = $_GET["b"];
					}
				}
			}
			$t = "usu_nombre_completo";
			$convert = false;
			if (isset($_GET["t"])){
				if (!empty($_GET["t"])){
					$TIPOS = ["usu_nombre_completo","usu_nombre","usu_dni","usu_tel","usu_correo","rol_nombre","sect_nombre"];
					if (in_array($_GET["t"],$TIPOS)){
						$t = $_GET["t"];
					}
					$TIPOS_NUM = ["usu_dni","usu_tel"];
					if (in_array($_GET["t"],$TIPOS_NUM)){
						$convert = true;
					}
				}
			}
			
			$lista = [];
			if ($b == "" || $t == ""){
				$lista = MOD_usu::listar();
			} else {
				if ($convert){
					$lista = MOD_usu::buscar_numero("%".(string)$b."%", $t);
				} else {
					$lista = MOD_usu::buscar("%".(string)$b."%", $t);
				}
			}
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
						<div class='texto_peque color_min'>".number_format($elem["usu_dni"],0," ", ".")." (".number_format($elem["usu_cuil"],0," ", ".").")</div>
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

	public static function recuperar_usuario(int $u_id):array{
		try {
			$resul = MOD_usu::usuario_complejo_especifico($u_id);
			if (empty($resul)) { return []; }
			return $resul;
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
			return [];
		}
	}

	public static function intentar_modificar_usuario():void{
		CONT_usu::modificar_usuario();
		if ((str_contains($_SESSION["error"], "correctamente"))) {
			header('Location:/lista');
		} else {
			header('Location:/anadir_usuario?e='.$_GET["e"]);
		}
	}

	private static function modificar_usuario():void{
		$_SESSION["error"] = "";
		
		UTIL::revisar_int($_GET["e"], "el ID del usuario");
		if ($_SESSION["error"] != "") { return; }
		$resul = MOD_usu::usuario_complejo_especifico($_GET["e"]);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el usuario no existe.<br/>"; }
		
		UTIL::revisar_string($_POST["usu_nombre"], "el nombre de usuario");
		UTIL::revisar_string($_POST["usu_contra"], "la contraseña", false);
		UTIL::revisar_string($_POST["usu_nomb_comp"], "el nombre completo");
		UTIL::revisar_string($_POST["usu_correo"], "el correo", false, 254);
		
		if (empty($_POST["usu_rol"])){ $_SESSION["error"] .= "ERROR: dele un rol al usuario.<br/>"; }
		UTIL::revisar_int($_POST["usu_dni"], "el DNI", [8]);
		UTIL::revisar_int($_POST["usu_cuil"], "el CUIL", [11]);
		UTIL::revisar_int($_POST["usu_telef"], "el teléfono", [6,10,11,12,13,14], false);
		$resul2 = MOD_usu::usuario_especifico($_POST["usu_nombre"]);
		if (!empty($resul2)){ if ($resul2["usu_id"] != $_GET["e"]) { $_SESSION["error"] .= "ERROR: ya hay otro usuario con el mismo nombre.<br/>"; }}
		
		if ($_SESSION["error"] != "") { return; }
		
		$telefono = UTIL::corregir_tel($_POST["usu_telef"]);
		
		try {
			if (empty($_POST['usu_contra'])) { 
				MOD_usu::modificar_sin_contraseña(
					intval($_GET["e"]),
					$_POST["usu_nombre"],
					$_POST["usu_rol"],
					$_POST["usu_nomb_comp"],
					$_POST["usu_dni"],
					$_POST["usu_cuil"],
					$telefono,
					$_POST["usu_correo"],
				);
			} else {
				MOD_usu::modificar(
					intval($_GET["e"]),
					$_POST["usu_nombre"],
					password_hash($_POST["usu_contra"], PASSWORD_BCRYPT),
					$_POST["usu_rol"],
					$_POST["usu_nomb_comp"],
					$_POST["usu_dni"],
					$_POST["usu_cuil"],
					$telefono,
					$_POST["usu_correo"],
				);
			}
			$_SESSION["error"] = "Se ha modificado al usuario ".$_POST["usu_nomb_comp"]." correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}

	public static function intentar_borrar_usuario():void {
		CONT_usu::borrar_usuario();
		header('Location: /lista');
	}

	private static function borrar_usuario():void {
		$_SESSION["error"] = "";
		
		UTIL::revisar_int($_GET["e"], "el ID del usuario");
		if ($_SESSION["error"] != "") { return; }
		
		$resul = MOD_usu::usuario_complejo_especifico($_GET["e"]);
		if (empty($resul)){ $_SESSION["error"] .= "ERROR: el usuario no existe.<br/>"; }
		if ($_SESSION["error"] != "") { return; }

		try {
			MOD_usu::borrar( intval($_GET["e"]) );
			$_SESSION["error"] = "Se ha eliminado al usuario ".$resul["usu_nombre_completo"]." :C";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: no se pudo acceder a la DB.<br/>".$e;
		}
	}
}