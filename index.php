<!DOCTYPE html>
<html>
    <head>
        <title>Prueba de PHP</title>
    </head>
    <body>
        <?php 
			echo '<p>Hello World</p>'; 
            echo $_SERVER['HTTP_USER_AGENT'];
            echo phpinfo();
		?>
    </body>
</html>