<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
?>
<noscript>
	<img src="assets/FP_Logo.svg">
	<div>Está pagina require de JavaScript para poder funcionar, por favor habilitalo, o has una excepción para esta página.</div> 
	<div>Si tienes alguna duda, consulta a alguien del departamento de informática de la empresa.</div>
</noscript>

<?php
if (!$inicio_sesion){ return; }

require_once "controllers/sesiones_controller.php";
?>

<script type="module">
setTimeout(llamar_a_extender, <?= json_encode(SEX::tiempo_restante()) ?> *1000);

function llamar_a_extender(){
	const xhttp = new XMLHttpRequest();
	xhttp.open("POST", "meencantaelpene", false);
	xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
	xhttp.send("operacion=ext_sesion");
	setTimeout(llamar_a_extender, <?= json_encode(SEX::tiempo_restante()) ?> *1000);
}
</script>