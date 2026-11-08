<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

class VIST_usu{
	public static function listar_por_sector(): void{
		$lista = CONT_usu::listar_por_sector_en_lista();
		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron usuarios con esa información</div>";
			return;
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
			
			VIST_usu::user_item($elem);
		}
		
		echo "</div></div>";
	}



	public static function user_item(array $elem): void{
		echo "
		<div class='item user'>
			<div class='vtext prima'>
				<div>".$elem["usu_nombre_completo"]."</div>
				<div class='texto_peque color_min'>".number_format($elem["usu_dni"],0," ", ".")." (".number_format($elem["usu_cuil"],0," ", ".").")</div>
			</div>
			<div class='vtext tert'>
				<div class='texto_peque color_min'>".$elem["rol_nombre"]."</div>
			</div>
			<div class='grupo h min_w_2_bicon j_end'>";
				if (!empty($elem["usu_tel"])){
					echo "<a href='tel:+".$elem["usu_tel"]."' title='+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>";
				}
				if (!empty($elem["usu_correo"])){
					echo "<a href='mailto:".$elem["usu_correo"]."' title='".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>";
				}
			echo "</div>
			<a href='anadir_usuario?e=".$elem["usu_id"]."'><img src='assets/icons/edit.png'></a>
		</div>";
	}
}