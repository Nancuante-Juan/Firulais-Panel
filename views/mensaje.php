<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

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