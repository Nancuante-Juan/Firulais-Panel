<?php
class VIST_tarea{
	public static function listar_por_categoria ():void{
		$lista = CONT_usu::listar_por_sector_en_lista();
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron tareas</div>";
			return;
		}
		
		$prev_sector = -1;
		foreach ($lista as $elem){
			if ($prev_sector != $elem["tar_id"]){
				if ($prev_sector != -1){
					echo "</div></div>";
				}
				echo "
				<div class='v gap_partes'>
				<h2 class='w_full'>".$elem["tar_categoria"]."</h2>
				<div class='lista'>";
				$prev_sector = $elem["tar_id"];
			}
			
			VIST_usu::user_item($elem);
		}
		
		echo "</div></div>";
	}

	public static function tarea_item(array $elem): void{
		echo "
		<div class='item'>
			<form class='h grupo'>
				<select>
					<option value='sin_iniciar'>Sin iniciar</option>
					<option value='en_proceso'>En proceso...</option>
					<option value='para_evaluacion'>Para evaluación</option>
					<option value='completo'>Completo</option>
				</select>
				<button type='submit' class='secundario'><img src='assets/icons/accept.png'></button>
			</form>
			<div class='vtext'>
				<div>".$elem["tar_nombre"]."</div>
				<div class='texto_peque color_min'>".$elem["tar_descripcion"]."</div>
			</div>
			<div class='vtext tert'>
				<div class='texto_peque color_min'>".$elem["tar_asignado"]."</div>
				<div class='texto_peque color_min'>".$elem["tar_limite"]."</div>
			</div>
			<form>
			<button type='submit'><img src='assets/icons/expand.png'></button>
			</form>
		</div>";
	}
}