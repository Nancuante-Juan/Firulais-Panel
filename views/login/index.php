<?php
	$imagenes = [
		"assets/walls/alex-sherstnev-HfC2YOdRUM0-unsplash.jpg",
		"assets/walls/annie-spratt-YO2sFzgoZyQ-unsplash.jpg",
		"assets/walls/byme.png",
		"assets/walls/byme2.png",
		"assets/walls/byme3.png",
		"assets/walls/jr-korpa-kYfUbuqJYTc-unsplash.jpg",
		"assets/walls/jr-korpa-tBA_u2bUMfg-unsplash.jpg",
		"assets/walls/ksenia-pixelesse-T2W-T2bLMUQ-unsplash.jpg",
		"assets/walls/liana-s-6oNeacZwYow-unsplash.jpg",
		"assets/walls/liana-s-gSwuhYx7rXg-unsplash.jpg",
		"assets/walls/logan-voss-rQRD53D0tbs-unsplash.jpg",
		"assets/walls/sumaid-pal-singh-bakshi-NoLM3IXNZpc-unsplash.jpg",
		"assets/walls/atul-vinayak-Hgk3y_N0HOI-unsplash.jpg",
		"assets/walls/domingo-alvarez-e-tUXzeXh_JU8-unsplash.jpg",
		"assets/walls/elliott-NzKyvdxxZSo-unsplash.jpg",
		"assets/walls/elliott-OK4Dcn_9_MY-unsplash.jpg",
		"assets/walls/jack-sharp-cm8TqUfDr0k-unsplash.jpg",
		"assets/walls/jr-korpa-GAiBYouv7ng-unsplash.jpg",
		"assets/walls/jr-korpa-jsHAAKKU4xA-unsplash.jpg",
		"assets/walls/jr-korpa-MqakRoLFgQc-unsplash.jpg",
		"assets/walls/kevin-grieve-28SWB-EdRzQ-unsplash.jpg",
		"assets/walls/kevin-grieve-t1eQhRdfVMQ-unsplash.jpg",
		"assets/walls/liana-s-4ack1QCSt54-unsplash.jpg",
		"assets/walls/logan-voss-mQycWWugN84-unsplash.jpg",
		"assets/walls/logan-voss-vGbP9Wjc4BE-unsplash.jpg",
		"assets/walls/lorenzo-borghese-FbWP4BOX02c-unsplash.jpg",
		"assets/walls/marek-piwnicki-Fsr6CwqRU8I-unsplash.jpg",
		"assets/walls/nigel-hoare-nEKc-pgn6vc-unsplash.jpg",
		"assets/walls/ray-zhou-BpafeKmhAIc-unsplash.jpg",
		"assets/walls/sebastian-dario-RcJdyYW3rMM-unsplash.jpg",
		"assets/walls/thomas-couillard-vs-PeYJ0Kms-unsplash.jpg",
		"assets/walls/wolfgang-hasselmann-ExFiWVqUG-4-unsplash.jpg",
		"assets/walls/wolfgang-hasselmann-SL9-binlR_k-unsplash.jpg",
		"assets/walls/yunming-wang-Dy_007aYzqI-unsplash.jpg",
		"assets/walls/zacharie-elbaz-BP8ZkZkWYvU-unsplash.jpg",
	];

	$imagen_fondo = $imagenes[random_int(0, sizeof($imagenes)-1)];
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="styles/BASIC.css">
	<link rel="stylesheet" href="styles/ESPECI_login.css">
</head>
<body>
	<div class="h">
		<img src=<?= $imagen_fondo ?>  class="arte">
		<img src="assets/FP_Logo.svg" alt="Firulais Panel" width="160" class="logo">

		<img src="assets/CyA_MIN.svg" class="dev" alt="Carcamo y Asociados INC." width="50">

		<form action="index?action=try_login" method="POST">
			<div class="v espacio_normal contenedor_espec fond1">
				<h1>Inicia sesión</h1>

				<div class="v">
					<label for="nombre_ingresado">Nombre de usuario:</label>
					<input id="nombre_ingresado" type="text" required autofocus>
				</div>

				<div class="v">
					<label for="contrasena_ingresada">Contraseña:</label>
					<input id="contrasena_ingresada" type="password" required>
				</div>
				<button type="submit">Entrar</button>
			</div>
			<!--
			<br />
			<br />
			<h1>Prueba paleta de colores</h1>
			<div style="background-color: var(--color_fond0); padding: 3rem; border: solid #000;">
				<div style="background-color: var(--color_fond1); padding: 3rem;">
					<div style="background-color: var(--color_fond2); padding: 3rem;">
						<div style="background-color: var(--color_eleme); height: 4rem; padding: 3rem;">
							EJEMPLO. Obviamente esto despues lo quito
						</div>
					</div>
				</div>
			</div>
			-->
		</form>
	</div>
</body>
</html>