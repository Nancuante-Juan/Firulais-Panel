<?php
if (str_contains($_SERVER['REQUEST_URI'],".php")){
	$_SESSION["error"] = "ERROR 403: No deberías acceder aquí.";
	http_response_code(403);
	header('Location: /');
}