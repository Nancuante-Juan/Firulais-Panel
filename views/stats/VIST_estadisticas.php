<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

require_once "core/utilidades.php";
require_once "controllers/estadisticas_controller.php";
require_once "controllers/usuarios_controller.php";

class VIST_sta{
	public static array $stats_hoy;
	public static array $stats;

	public static function refrescar(int $usu_id){
		$elem = CONT_usu::recuperar_usuario($usu_id);
		VIST_sta::$stats_hoy = CONT_sta::leer_especifico($elem["x_dia_trabajando"], $elem["usu_id"]);
		VIST_sta::$stats = CONT_sta::leer($elem["usu_id"]);
	}

	public static function jornada():void{
		$tiempo_restante = UTIL::clamp(intval(VIST_sta::$stats_hoy["sta_horas_debidas"]-VIST_sta::$stats_hoy["sta_horas_trabaja"]),0,intval(VIST_sta::$stats_hoy["sta_horas_debidas"]));
		$tiempo_restante_medida = "minutos";
		if ($tiempo_restante > 120){
			$tiempo_restante = intval(floor($tiempo_restante/60));
			$tiempo_restante_medida = "horas";
		}
		$porcentaje = UTIL::clamp(intval((VIST_sta::$stats_hoy["sta_horas_trabaja"]/VIST_sta::$stats_hoy["sta_horas_debidas"])*100),0,100);
		echo "
		<div class='v gap_partes'>
			<h2>Jornada</h2>
			<div class='container'>
				<div class='v gap_partes'>
					<div class='v'>
						Has completado un $porcentaje% de tu Jornada.
						<div class='progress'>
							<div style='width:$porcentaje%;'>".($porcentaje>5?$porcentaje."%":"")."</div>
						</div>
					</div>

					<div class='v color_min texto_peque'>
						Llegaste ".VIST_sta::$stats_hoy["sta_atraso"]." minutos tarde.<br/>
						Te quedan $tiempo_restante $tiempo_restante_medida de jornada.<br/>
					</div>
				</div>
			</div>
		</div>
		";
	}



	public static function calor_pases():void{
		echo "<div class='v gap_partes'>
				<h2>Pases</h2>
				<div class='container'>
					<div class='h'>
						<div class='apretao izq'><div class='grad_fade'></div></div>
						<div class='calor_scroll'>";
							VIST_sta::dias_pases();
				echo "</div>
						<div class='apretao der'><div class='grad_fade'></div></div><?php VIST_sta::jornada(); ?>
						<div class='dias'>
							<div></div>
							<div>L</div>
							<div>M</div>
							<div>X</div>
							<div>J</div>
							<div>V</div>
							<div>S</div>
							<div>D</div>
						</div>
					</div>
				</div>
			</div>";
	}
	private static function dias_pases():void{
		$mes = "";
		$dia = 1;
		$dateobj_mes = date_create();
		$antes_de_iniciar = true;
		foreach (VIST_sta::$stats as $i){
			$dateobj_mes = date_create(date_format(date_create($i["sta_dia"]),"Y-M"));
			if ($mes != date_format(date_create($i["sta_dia"]),"M")){
				if ($mes != ""){
					echo "</div></div>";
				}
				$mes = date_format(date_create($i["sta_dia"]),"M");
				echo "<div class='v a_sta'>
					<div class='mes_nombre'>$mes</div>
					<div class='calor_grid'>";
				for ($f = 2; $f <= date_format($dateobj_mes,"N"); $f++) {
					echo "<div class='dia falso'></div>";
				}
				$dia = 1;
			}
			while (($dia <= date_format($dateobj_mes,"t")) && ($dia != date_format(date_create($i["sta_dia"]),"j"))) {
				if ($antes_de_iniciar){
					VIST_sta::punto_pase($dia, "", "");
				}else{
					if (intval(date_format(date_create(date_format(date_create($i["sta_dia"]),"Y-M-").$dia),"N")) >= 6){
						VIST_sta::punto_pase($dia, "", "");
					} else {
						VIST_sta::punto_pase($dia, "rojo", "rojo", "Nunca llegó");
					}
				}
				$dia += 1;
			}

			$pri = "";
			$seg = "";
			$txt = number_format($i["sta_horas_trabaja"]/60,1)."/".number_format($i["sta_horas_debidas"]/60,1)." trabajado";
			if ($i["sta_atraso"] <= 10){
				$seg = "verde";
			} else {
				$seg = "amarillo";
				$txt .= "  -  ".$i["sta_atraso"]." min. de atraso";
			}

			if ($i["sta_horas_trabaja"] >= $i["sta_horas_debidas"]-5){
				$pri = "verde";
			} else if ($i["sta_horas_trabaja"] >= 60){
				$pri = "amarillo";
			} else {
				$pri = "rojo";
			}

			VIST_sta::punto_pase($dia, $pri, $seg, $txt);
			$antes_de_iniciar = false;
			$dia += 1;
		}
		while ($dia <= date_format($dateobj_mes,"t")) {
			echo "<div class='dia disabled'></div>";
			$dia += 1;
		}
		echo "</div></div>";
	}

	private static function punto_pase(int $dia, string $mitad1, string $mitad2, string $title = ""):void{
		echo "
		<div class='dia' title='$title'>
			<div class='dia_texto'><div>$dia</div></div>
			<div class='primera mitad' style='background-color:var(--color_$mitad1);'></div>
			<div class='segunda mitad' style='background-color:var(--color_$mitad2);'></div>
		</div>";
	}
}