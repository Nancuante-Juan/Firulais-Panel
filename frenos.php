<?php
if (str_contains($_SERVER['REQUEST_URI'],".php")){
	http_response_code(404);
	$_SESSION["error"] = "ERROR 404: La página solicitada no existe.";
	header('Location: /');
}