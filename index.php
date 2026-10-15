<?php


$APP_MENU = $_GET['action'] ?? 'index';

switch ($APP_MENU) {
    case 'index':
        include 'views/login/index.php';
        break;
    default:
        http_response_code(404);
        echo "Error 404: La acción solicitada no existe.";
        break;
}

echo htmlspecialchars($_POST['contrasena_ingresada']);
