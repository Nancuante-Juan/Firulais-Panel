<?php
require_once "models/usuarios_model.php";
require_once "controllers/sesiones_controller.php";
require_once "core/utilidades.php";
class CONT_usu {
	private static function comprobar():void{
		$_SESSION["temp_LOGnombre"] = $_POST["nombre_ingresado"];

		if (empty($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: Ingrese un nombre de usuario."; return;
		}
		if (empty($_POST["contrasena_ingresada"])){
			$_SESSION["error"] = "ERROR: Ingrese una contraseña."; return;
		}
		if (UTIL::esta_sucio($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: El nombre contiene carácteres restringidos como: \" ' : ;"; return;
		}

		try {
			$resul = MOD_usu::usuario_especifico($_POST["nombre_ingresado"]);
			
			if (empty($resul)){
				$_SESSION["error"] = "ERROR: El usuario no existe.";
				return;
			} 

			if (!password_verify($_POST["contrasena_ingresada"], $resul['usu_contra'])) {
				$_SESSION["error"] = "ERROR: Contraseña incorrecta.";
				return;
			}

			SEX::establecer($resul["usu_id"]);

		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
		}
	}

	public static function intentar_iniciar():void {
		CONT_usu::comprobar();
		header('Location: /');
	}

	public static function crear_usuario(): void {
		$_SESSION["temp_LOGnombre"] = $_POST["nombre_ingresado"];
		$_SESSION["temp_LOGcontra"] = $_POST["contrasena_ingresada"];
		$_SESSION["temp_LOGnom_co"] = $_POST["nomb_comp"];
		$_SESSION["temp_LOGrol"]    = $_POST["rol"];
		$_SESSION["temp_LOGdni"]    = $_POST["dni"];
		$_SESSION["temp_LOGcuil"]   = $_POST["cuil"];
		$_SESSION["temp_LOGtelef"]  = $_POST["telef"];
		$_SESSION["temp_LOGcorreo"] = $_POST["correo"];


		if (empty($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: Ingrese un nombre de usuario."; return;
		}
		if (empty($_POST["contrasena_ingresada"])){
			$_SESSION["error"] = "ERROR: Ingrese una contraseña."; return;
		}
		if (empty($_POST["nomb_comp"])){
			$_SESSION["error"] = "ERROR: Ingrese el nombre completo del usuario."; return;
		}
		if (empty($_POST["rol"])){
			$_SESSION["error"] = "ERROR: Dele un rol al usuario."; return;
		}
		if (empty($_POST["dni"])){
			$_SESSION["error"] = "ERROR: Ingrese el DNI del usuario."; return;
		}
		if (empty($_POST["cuil"])){
			$_SESSION["error"] = "ERROR: Ingrese el CUIL del usuario."; return;
		}
		if (UTIL::esta_sucio($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: El nombre contiene carácteres restringidos como: \" ' : ;"; return;
		}
		if (UTIL::esta_sucio($_POST["nomb_comp"])){
			$_SESSION["error"] = "ERROR: El nombre completo contiene carácteres restringidos como: \" ' : ;"; return;
		}
		if (UTIL::esta_sucio($_POST["correo"])){
			$_SESSION["error"] = "ERROR: El correo contiene carácteres restringidos como: \" ' : ;"; return;
		}
		if (intval(str_replace(".","",$_POST["dni"])) == 0){
			$_SESSION["error"] = "ERROR: El DNI ingresado no es un número"; return;
		}
		if (intval(str_replace(".","",$_POST["cuil"])) == 0){
			$_SESSION["error"] = "ERROR: El CUIL ingresado no es un número"; return;
		}
		if (intval(str_replace(".","",$_POST["telef"])) == 0){
			$_SESSION["error"] = "ERROR: El teléfono ingresado no es un número"; return;
		}

		try {
			MOD_usu::anadir(
				$_POST["nombre_ingresado"],
				password_hash($_POST['contrasena_ingresada'], PASSWORD_BCRYPT),
				$_POST["rol"],
				$_POST["nomb_comp"],
				$_POST["dni"],
				$_POST["cuil"],
				$_POST["telef"],
				$_POST["correo"],
			);
			$_SESSION["error"] = "Se ha añadido el usuario correctamente :D";
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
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
		CONT_usu::crear_usuario();
		header('Location: /anadir_usuario');
	}

	public static function listar(): void{
		try {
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
						<a href='tel:+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>
						<a href='mailto:".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>
					</div>
					<a><img src='assets/icons/edit.png'></a>
				</div>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
			return;
		}
	}
}