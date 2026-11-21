<?php
if (str_contains($_SERVER['REQUEST_URI'],".php")){
	http_response_code(403);
	$_SESSION["error"] = "ERROR 403: No deberías acceder aquí.";
	header('Location: /');
}