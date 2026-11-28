<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";
?>

<noscript>
	<img src="assets/FP_Logo.svg">
	<div>Está pagina require de JavaScript para poder funcionar, por favor habilitalo, o has una excepción para esta página.</div> 
	<div>Si tienes alguna duda consulta a alguien del departamento de informática de la empresa.</div>
</noscript>

<?php
if(empty($_SESSION["error"])){
	return;
}

$color = "";
if (str_contains($_SESSION["error"], "ERROR"))  {
	$color = " error";
}
?>

<div id="msg" class="mensaje <?= $color ?>">
	<div class="<?= $color ?>">
		<?= $_SESSION["error"] ?>
	</div>
	<button onclick="hide_msg()"><img src="assets/icons/close_black.png"></button>
	<script>
	function hide_msg(){
		document.getElementById("msg").classList.add("no_display");
	}
	</script>
</div>

<?php 	
	$_SESSION["error"] = "";