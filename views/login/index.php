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
		"assets/walls/sumaid-pal-singh-bakshi-NoLM3IXNZpc-unsplash.jpg"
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
		<img src=<?php echo $imagen_fondo; ?>  class="arte">
		<img src="assets/FP_Logo.svg" alt="Firulais Panel" width="160" class="logo">

		<form action="index" class="post">
			<div class="v espacio_normal contenedor_espec fond1">
				<h1>Inicia sesión</h1>

				<div class="v">
					<label for="nombre_ingresado">Nombre de usuario:</label>
					<input id="nombre_ingresado" type="text">
				</div>

				<div class="v">
					<label for="contrasena_ingresada">Contraseña:</label>
					<input id="contrasena_ingresada" type="password">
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