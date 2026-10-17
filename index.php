<?php
$APP_MENU = $_GET['action'] ?? 'index';

switch ($APP_MENU) {
    case 'index':
        include 'views/login/index.php';
        break;
    case 'try_login':
        $hash = password_hash($_POST["contrasena_ingresada"], PASSWORD_BCRYPT/*, ['cost' => 14,]*/);
        echo "Contraseña:" . $hash;

        if (password_verify($_POST["contrasena_ingresada"], $hash)) {
            echo " CONTRSEÑA CORRECTA";
        } else {
            echo "  NO HAY PENE";
        }
        break;
    default:
        http_response_code(404);
        echo "Error 404: La acción solicitada no existe.";
        break;
}
