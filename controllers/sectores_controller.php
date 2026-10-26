<?php
require_once "models/sectores_model.php";
require_once "core/utilidades.php";
class CONT_sect {

	public static function listar_como_opciones(): void{
		try {
			$lista = MOD_sect::listar();
			foreach ($lista as $elem){
				echo "<option value='".$elem["sect_id"]."'>".$elem["sect_nombre"]."</option>";
			}
		} catch (Exception $e) {
			$_SESSION["error"] = "ERROR: No se pudo acceder a la DB.".$e;
			return;
		}
	}

	public static function intentar_crear_sector(): void {
		$_SESSION["temp_LOGnombre_sector"] = $_POST["nombre_sector"];
		$_SESSION["temp_LOGubicac_sector"] = $_POST["contrasena_ingresada"];


		if (empty($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: Ingrese un nombre de usuario."; return;
		}
		if (empty($_POST["contrasena_ingresada"])){
			$_SESSION["error"] = "ERROR: Ingrese una contraseña."; return;
		}
		if (UTIL::esta_sucio($_POST["nombre_ingresado"])){
			$_SESSION["error"] = "ERROR: El nombre contiene carácteres restringidos como: \" ' : ;"; return;
		}
		if (UTIL::esta_sucio($_POST["nomb_comp"])){
			$_SESSION["error"] = "ERROR: El nombre completo contiene carácteres restringidos como: \" ' : ;"; return;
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
}