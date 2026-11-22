<?php
require_once "controllers/tareas_controller.php";

class VIST_tarea{

	public static array $ests = [
		'sin_iniciar' => "Sin iniciar",
		'en_proceso' => "En proceso",
		'para_evaluacion' => "Para evaluación",
		'completo' => "Completo"
	];

	public static function listar():void{
		$lista = CONT_tar::listar_en_lista($_SESSION["EDIT_SECT"]);
		if ($lista == []){
			echo "<div class='noresultados tar'><img src='assets/placeholder.jpg'>No hay tareas por hacer</div>";
			return;
		}
		
		$prev_estado = -1;
		foreach ($lista as $elem){
			if ($prev_estado != $elem["tar_estado"]){
				if ($prev_estado != -1){
					echo "</div></div>";
				}
				echo "
				<div class='v gap_partes'>
				<h2 class='w_full'>". VIST_tarea::$ests[$elem["tar_estado"]] ."</h2>
				<div class='lista'>";
				$prev_estado = $elem["tar_estado"];
			}
			
			VIST_tarea::tarea_item($elem);
		}
		
		echo "</div></div>";
	}

	public static function tarea_item(array $elem): void{
		echo "
		<div class='item'>
			<div class='vtext'>
				<div>".$elem["tar_nombre"]."</div>
				<div class='texto_peque color_min'>".$elem["tar_descripcion"]."</div>
			</div>
			<div class='vtext tert'>
				<div class='texto_peque color_min'>".(empty($elem["usu_nombre_completo"])?"Sin asignar":$elem["usu_nombre_completo"])."</div>
				<div class='texto_peque color_min'>".UTIL::fecha_hora($elem["tar_limite"])."</div>
			</div>
			<form class='h grupo'>
				<select onchange='this.form.submit()'>
					<option value='sin_iniciar'>Sin iniciar</option>
					<option value='en_proceso'>En proceso...</option>
					<option value='para_evaluacion'>Para evaluación</option>
					<option value='completo'>Completo</option>
				</select>
			</form>
			<form>
			<button type='submit'><img src='assets/icons/expand.png'></button>
			</form>
		</div>";
	}
}