<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
require_once "controllers/sesiones_controller.php";
require_once "controllers/estadisticas_controller.php";
require_once "core/utilidades.php";

class VIST_usu{

	public static function listar_como_opciones_para_tareas(int $sector = 0, mixed $selected = "", $reiniciar_rids = true): array{
		if ($reiniciar_rids){ $_SESSION["USU_REFS"] = [0 => 0,]; }
		$lista_usuarios = CONT_usu::listar($sector);


		foreach ($lista_usuarios as $elem){
			if(!SEX::ver_permiso("rol_tare_editar", $elem["sect_id"])){ continue; }
			
			$rid = -99;
			if ($reiniciar_rids){
				$rid = UTIL::unrid($_SESSION["USU_REFS"]); # random id
				$_SESSION["USU_REFS"][$rid] = $elem["usu_id"];
			} else {
				$rid = array_search($elem["usu_id"], $_SESSION["USU_REFS"]);
			}
			
			echo "<option id='usu_id".$rid."' value='".$rid."' ".
				((string)$elem["usu_id"] == $selected ? "selected":"").">"
					.$elem["usu_nombre_completo"].
				"</option>";
		}

		return $lista_usuarios;
	}

	public static function listar_por_sector(): void{
		$_SESSION["USU_REFS"] = [0 => "",];
		$_SESSION["EDIT_USU"] = -99;

		$lista = CONT_usu::listar_por_sector_en_lista();

		if ($lista == []){
			echo "<div class='noresultados'><img src='assets/icons/noresults.png'>No se encotraron usuarios con esa información</div>";
			return;
		}
		
		$prev_sector = -1;
		foreach ($lista as $elem){
			if (SEX::perm_es("rol_empl_contacto",'no')){
				if($_SESSION["usuario"]["rol_sector"] != $elem["rol_sector"]){ continue; }
			}
		
			$hash = rand();
			while(key_exists($hash, $_SESSION["USU_REFS"])){
				$hash = rand();
			}
			$_SESSION["USU_REFS"][$hash] = $elem["usu_id"];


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
			

			VIST_usu::user_item($elem, $hash);
		}
		
		echo "</div></div>";
	}



	public static function user_item(array $elem, string $hash): void{ # que no se note que esta parte fue escrita con odio.
		if (SEX::perm_es("rol_empl_contacto",'no')){
			if($_SESSION["usuario"]["rol_sector"] != $elem["rol_sector"]){ return; }
		}

		$stats = CONT_sta::leer_especifico($elem["x_dia_trabajando"], $elem["usu_id"]);

		$estado = "Desconectado";
		$color = "";
		if(!empty($elem["ses_expira"])){
			$estado = "Conectado";
			$color = "bg_verde";
		} else {
			$ahora = UTIL::minus(date("H:i:s"));
			if($ahora >= $elem["x_entrada"] && $ahora <= $elem["x_salida"]){
				$estado = "Atrasado";
				$color = "bg_rojo";
			}
			if ($stats != []){
				if ($stats["sta_horas_trabaja"] < $stats["sta_horas_debidas"]){
					$tiempo_faltante = $stats["sta_horas_debidas"]-$stats["sta_horas_trabaja"];
					$faltante_texto = $tiempo_faltante. " minutos.";
					if ($tiempo_faltante >= 120){
						$tiempo_faltante = intval(floor($tiempo_faltante/60));
						$faltante_texto = "más de ".$tiempo_faltante. " horas.";
					}
					$estado = "No cumplio con el horario, le faltaron ".$faltante_texto;
					$color = "bg_amarillo";
				}
			}
		}

		echo "
		<div class='item user'>
			<div class='dot' title='$estado'><div class='$color'></div></div>
			<div class='vtext prima'>
				<div>".$elem["usu_nombre_completo"]."</div>
				<div class='texto_peque color_min'>".number_format($elem["usu_dni"],0,"", ".")." (".number_format($elem["usu_cuil"],0,"", ".").")</div>
			</div>
			<div class='vtext tert'>
				<div class='texto_peque color_min'>".$elem["rol_nombre"]."</div>
			</div>
			<div class='h gap_partes j_end min_w_2+1+1_bicon'>";
			if(SEX::ver_permiso("rol_empl_contacto",$elem["rol_sector"])){
				echo "<div class='grupo h'>";
				if (!empty($elem["usu_tel"])){
					echo "<a href='tel:+".$elem["usu_tel"]."' title='+".$elem["usu_tel"]."'><img src='assets/icons/call.png'></a>";
				}
				if (!empty($elem["usu_correo"])){
					echo "<a href='mailto:".$elem["usu_correo"]."' title='".$elem["usu_correo"]."'><img src='assets/icons/mail.png'></a>";
				}
				echo "</div>";
			}
			if(SEX::ver_permiso("rol_pase_editar",$elem["rol_sector"])){
				echo "<form action='estadisticas' method='post'>
				<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'> 
				<button type='submit' title='Estadísticas'><img src='assets/icons/stats.png'></button>
				</form>";

			}
			if(SEX::ver_permiso("rol_empl_editar",$elem["rol_sector"])){
				echo "<form action='anadir_usuario' method='post'>
				<input type='text' value='".$hash."' class='fuckthisshit' name='fuck_hash_id'> 
				<button type='submit' title='Editar'><img src='assets/icons/edit.png'></button>
				</form>";
			}
		echo "</div></div>";
	}
}