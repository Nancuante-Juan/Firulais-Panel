<?php
require_once "models/usuarios_model.php";
require_once "controllers/sesiones_controller.php";
class CONT_usu {
	private static function comprobar():void{
		if (empty($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: Ingrese un nombre de usuario."; return;
		}
		if (empty($_POST["contrasena_ingresada"])){
			$_SESSION["error"] = "ERROR: Ingrese una contraseña."; return;
		}

		$_SESSION["temp_LOGnombre"] = $_POST["nombre_ingresado"];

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
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB. ".$e;
		}
	}

	public static function intentar_iniciar():void {
		CONT_usu::comprobar();
		header('Location: /');
	}

	public static function crear_usuarios():void{
		#password_hash($_POST['contrasena_ingresada'], PASSWORD_BCRYPT)
	}
}