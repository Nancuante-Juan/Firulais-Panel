<?php
require_once("models_usuarios.php");
class MOD_cont {

public static function intentar_iniciar():void{
	try {
		$resul = MOD_usu::usuario_especifico($_POST["nombre_ingresado"]);

		if (password_verify($_POST["contrasena_ingresada"], $resul['usu_contra'])) {
			echo "CONTRASEÑA CORRECTA";
		} else {
			echo "CONTRASEÑA INCORRECTA";
		}
	} catch (Exception $e) {

	}
}

public static function crear_usuarios():void{
	#password_hash($_POST['contrasena_ingresada'], PASSWORD_BCRYPT)
}


}