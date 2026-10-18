<?php
require_once("core/DB.php");
DB::establish_connection();



$APP_MENU = $_GET['action'] ?? 'index';
switch ($APP_MENU) {
	case 'index':
		require 'views/usuarios/login.php';
		break;
	case 'try_login':
		echo "USUARIO: ".$_POST["nombre_ingresado"]."<br />";
		echo "CONTRAS: ".$_POST["contrasena_ingresada"]."<br />";
		echo password_hash($_POST['contrasena_ingresada'], PASSWORD_BCRYPT)."<br />";

		$pass = DB::$CONN->prepare("SELECT usu_contra FROM USUARIOS WHERE usu_nombre = '".$_POST["nombre_ingresado"]."';");
		$pass->execute();

		if (password_verify($_POST["contrasena_ingresada"], $pass->fetch()['usu_contra'])) {
			echo "CONTRASEÑA CORRECTA";
		} else {
			echo "CONTRASEÑA INCORRECTA";
		}
		require("views/usuarios/lista_admin.php");
		break;
	case 'anadir_usuario':
		require("views/usuarios/crear.php");
		break;
	default:
		http_response_code(404);
		echo "Error 404: La acción solicitada no existe.";
		break;
}
