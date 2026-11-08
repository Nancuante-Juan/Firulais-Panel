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

<div class="mensaje <?= $color ?>">
	<?= $_SESSION["error"] ?>
</div>

<?php 	
	$_SESSION["error"] =  "";