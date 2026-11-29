<?php
require_once "controllers/tareas_controller.php";
require_once "controllers/sesiones_controller.php";

class VIST_tarea{
	public static bool $puede_editar;
	public static array $colores = [
		"incompleto"      => "bg_rojo",
		"sin_iniciar"     => "",
		"en_proceso"      => "bg_amarillo",
		"para_evaluacion" => "bg_cyan",
		"completo"        => "bg_verde"
	];

	public static array $ests = [
		"incompleto"      => "INCOMPLETO",
		'sin_iniciar'     => "Sin iniciar",
		'en_proceso'      => "En proceso",
		'para_evaluacion' => "Para evaluación",
		'completo'        => "Completo"
	];

	public static function listar():void{
		$_SESSION["TAR_REFS"] = [0 => 0,];
		$lista = CONT_tar::listar_en_lista($_SESSION["EDIT_SECT"]);
		
		VIST_tarea::$puede_editar = (SEX::ver_permiso("rol_tare_editar",$_SESSION["EDIT_SECT"]));
		
		if ($lista == []){
			echo "<div class='noresultados tar'><img src='assets/icons/nothing-to-do.png'>No hay tareas por hacer</div>";
			return;
		}

		$prev_estado = -1;
		foreach ($lista as $elem){
			$est = "";
			$anad_tit = "";
			if ($elem["tar_estado"] == 'para_evaluacion' || $elem["tar_estado"] == 'completo'){
				$est = $elem["tar_estado"];
			}else {
				$est = $elem["tar_estado"].$elem["x_es_usuario"];
				$anad_tit = " por ti";
			}
			if ($prev_estado != $est){
				if ($prev_estado != -1){
					echo "</div></div>";
				}
				echo "
				<div class='v gap_partes'>
				<h2 class='w_full'>". VIST_tarea::$ests[$elem["tar_estado"]].($elem["x_es_usuario"]?$anad_tit:"")."</h2>
				<div class='lista'>";
				$prev_estado = $est;
			}
			
			$rid = UTIL::unrid($_SESSION["TAR_REFS"]); # random id
			$_SESSION["TAR_REFS"][$rid] = $elem["tar_id"];
			VIST_tarea::tarea_item($elem,$rid);
		}
		
		echo "</div></div>";
	}

	public static function tarea_item(array $elem, int $rid): void{
		$estado_falso = $elem["tar_estado"];
		if (($elem["tar_estado"] != "completo") && (time() > UTIL::unixt($elem["tar_limite"]))){
			$estado_falso = "incompleto";
		}

		$puede_mod_estado = true;
		if(SEX::perm_es("rol_tare_editar", "no")){
			if (($elem["tar_asignado"] != $_SESSION["usuario"]["usu_id"]) && !empty($elem["tar_asignado"])){
				$puede_mod_estado = false;
			}
		}
		
		echo "
		<div class='item tarea'>
			<div class='dot' title='".VIST_tarea::$ests[$estado_falso]."'><div class='".VIST_tarea::$colores[$estado_falso]."'></div></div>
			<div class='vtext prima'>
				<div>".$elem["tar_nombre"]."</div>
				<div class='texto_peque color_min'>".$elem["tar_descripcion"]."</div>
			</div>
			<div class='vtext tert'>
				<div class='texto_peque color_min'>".(empty($elem["usu_nombre_completo"])?"Sin asignar":$elem["usu_nombre_completo"])."</div>
				<div class='texto_peque color_min'>".UTIL::fecha_hora($elem["tar_limite"])."</div>
			</div>";
		if ($puede_mod_estado){
			echo "<form action='TRY_modestado_tarea' class='estado_tarea' method='post'>
				<input type='text' value='".$rid."' class='fuckthisshit' name='fuck_hash_id' id='fuck_hash_id'>
				<select onchange='this.form.submit()' name='tar_estado' id ='tar_estado'>
					<option value='sin_iniciar' ".     ($elem["tar_estado"]=='sin_iniciar'?"selected":"")     .">Sin iniciar</option>
					<option value='en_proceso' ".      ($elem["tar_estado"]=='en_proceso'?"selected":"")      .">En proceso...</option>
					<option value='para_evaluacion' ". ($elem["tar_estado"]=='para_evaluacion'?"selected":"") .">Para evaluación</option>
					<option value='completo' ".        ($elem["tar_estado"]=='completo'?"selected":"")        .">Completo</option>
				</select>
			</form>";
		} else {
			echo "<div style='width:var(--cont_select_width);'></div>";
		}
		echo "<form action='". (VIST_tarea::$puede_editar?"editar_tarea":"ver_tarea") ."' method='post'>
				<input type='text' value='".$rid."' class='fuckthisshit' name='fuck_hash_id' id='fuck_hash_id'>
				<button type='submit' title='Ver'><img src='assets/icons/expand.png'></button>
			</form>
		</div>";
	}
}