<?php
require_once "core/DB.php";  
DB::establish_connection();
session_start();
$OP = $_POST["operacion"];
if (!empty($OP)){
	switch ($OP) {
		case "ext_sesion":
			require_once "controllers/sesiones_controller.php";
			echo SEX::extender_sesion($_COOKIE["SEX_HASH"]);
			break;
	}
	exit;
}



$URI = explode("?", $_SERVER['REQUEST_URI'])[0];
if ($URI == "/php"){ # NOTA: Borrar antes de mandar al profe
	foreach($_SESSION as $key => $value){
		echo "<b>$key: </b>";
		var_dump($_SESSION[$key]);
		echo "<br/>";
	}
	phpinfo();
	return;
}

require_once "controllers/sesiones_controller.php";
$inicio_sesion = SEX::verificar_login();
if ($inicio_sesion){
	switch ($URI) {
		case '/':
			header('Location: /bienvenida'); break;
		case '/lista':
			require "views/usuarios/lista_admin.php"; break;
		case '/lista_roles':
			require "views/rol/lista_roles.php"; break;
		case '/tareas':
			require "views/tareas/lista_tareas.php"; break;
		case '/bienvenida':
			require "views/stats/user_stats.php"; break;
		case '/estadisticas':
			require "views/stats/user_stats.php"; break;
		case '/anadir_usuario':
			require "views/usuarios/crear_usuario.php"; break;
		case '/anadir_rol':
			require "views/rol/crear_rol.php"; break;
		case '/anadir_sector':
			require "views/sector/crear_sector.php"; break;
		case '/ver_tarea':
			require "views/tareas/ver_tarea.php"; break;
		case '/editar_tarea':
			require "views/tareas/editar_tareas.php"; break;

		################
		### PROCESOS ###
		################
		case '/TRY_cerrar_sesion':
			require_once "controllers/sesiones_controller.php";
			SEX::intentar_cerrar_sesion();
			break;
		case '/TRY_anadir_usuario':
			require_once "controllers/usuarios_controller.php";
			CONT_usu::intentar_crear_usuario();
			break;
		case '/TRY_modificar_usuario':
			require_once "controllers/usuarios_controller.php";
			CONT_usu::intentar_modificar_usuario();
			break;
		case '/TRY_borrar_usuario':
			require_once "controllers/usuarios_controller.php";
			CONT_usu::intentar_borrar_usuario();
			break;
		case '/TRY_anadir_sector':
			require_once "controllers/sectores_controller.php";
			CONT_sect::intentar_crear_sector();
			break;
		case '/TRY_modificar_sector':
			require_once "controllers/sectores_controller.php";
			CONT_sect::intentar_modificar_sector();
			break;
		case '/TRY_borrar_sector':
			require_once "controllers/sectores_controller.php";
			CONT_sect::intentar_borrar_sector();
			break;
		case '/TRY_anadir_rol':
			require_once "controllers/roles_controller.php";
			CONT_roles::intentar_crear_rol();
			break;
		case '/TRY_modificar_rol':
			require_once "controllers/roles_controller.php";
			CONT_roles::intentar_modificar_rol();
			break;
		case '/TRY_borrar_rol':
			require_once "controllers/roles_controller.php";
			CONT_roles::intentar_borrar_rol();
			break;
		case '/TRY_anadir_tarea':
			require_once "controllers/tareas_controller.php";
			CONT_tar::intentar_crear_modificar_tarea();
			break;
		case '/TRY_modestado_tarea':
			require_once "controllers/tareas_controller.php";
			CONT_tar::intentar_modificar_estado_tarea();
			break;
		case '/TRY_borrar_tarea':
			require_once "controllers/tareas_controller.php";
			CONT_tar::intentar_borrar_tarea();
			break;
		case '/TRY_actualizar_estadisticas':
			require_once "controllers/estadisticas_controller.php";
			CONT_sta::intentar_actualizar_estadisticas();
			break;
		default:
			$_SESSION["error"] =  "ERROR 404: La página solicitada no existe.";
			http_response_code(404);
			header('Location: /bienvenida');
			break;
	}
} else {
	echo "<script>localStorage.clear();</script>";
	switch ($URI) {
		case '/':
			require 'views/usuarios/login.php';
			break;
		case '/try_login':
			require_once "controllers/usuarios_controller.php";
			CONT_usu::intentar_iniciar();
			break;
		default:
			$_SESSION["error"] =  "ERROR 404: La página solicitada no existe, o expiro la sesión.";
			http_response_code(404);
			header('Location: /');
			break;
	}
}

require_once "al_final_de_todos.php";
