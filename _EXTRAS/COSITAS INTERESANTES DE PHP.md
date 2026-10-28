NOTA IMPORTANTE: POSTGRESQL NO DISTINGUE ENTRE MAYUSCULAS Y MINUSCULAS, PERO PHP SI POR LO QUE AL RECIBIR VALORES DESDE PHP LOS NOMBRE DE LAS COLUMNAS SON RECIBIDOS SIMEPRE EN MINUSCULA Y PONERLOS EN MAYUSCULAS CAUSA ERROR. LO APRENDI POR LAS MALAS.





# Cositas interesantes de PHP

## 0: No hace falta cerrar el PHP
Si un fichero termina con código PHP, es preferible no colocar la etiqueta de cierre al final del fichero. Esto permite evitar olvidar un espacio o una nueva línea después de la etiqueta de cierre de PHP, lo cual causaría efectos no deseados ya que PHP comenzará a mostrar la salida, lo cual no es a menudo el caso deseado. 

## 1: Mostrar contenido condicionalmente

En este ejemplo, PHP ignorará los bloques donde la condición no se cumpla, incluso si están fuera de las etiquetas de apertura/cierre de PHP. PHP los ignorará según la condición ya que el intérprete PHP pasará los bloques que contienen lo que no se cumple por la condición.

Para mostrar grandes bloques de texto, es más eficiente salir del modo de análisis de PHP en lugar de enviar el texto a través de la función echo o print.

```php
<?php if (true): ?>
  Esto será mostrado si la expresión es verdadera.
<?php else: ?>
  De lo contrario, esto será mostrado.
<?php endif; ?>
```

## 2 Puedo meter php donde se me cante

When the documentation says that the PHP parser ignores everything outside the <?php ... ?> tags, it means literally EVERYTHING. Including things you normally wouldn't consider "valid", such as the following:

```php
<html><body>
<p<?php if ($highlight): ?> class="highlight"<?php endif;?>>This is a paragraph.</p>
</body></html>
```

Notice how the PHP code is embedded in the middle of an HTML opening tag. The PHP parser doesn't care that it's in the middle of an opening tag, and doesn't require that it be closed. It also doesn't care that after the closing ?> tag is the end of the HTML opening tag. So, if $highlight is true, then the output will be:

```html
<html><body>
<p class="highlight">This is a paragraph.</p>
</body></html>
```

Otherwise, it will be:

```html
<html><body>
<p>This is a paragraph.</p>
</body></html>
```

Using this method, you can have HTML tags with optional attributes, depending on some PHP condition. Extremely flexible and useful!

## 3: Comentarios
PHP soporta los comentarios de tipo //, /* */ y #

## 4: Variables reservas
Todas las variables reservadas se encuentran en phpinfo();

## 5: GET vs POST

According to the HTTP specification, you should use the POST method when you're using the form to change the state of something on the server end. For example, if a page has a form to allow users to add their own comments, like this page here, the form should use POST. If you click "Reload" or "Refresh" on a page that you reached through a POST, it's almost always an error -- you shouldn't be posting the same comment twice -- which is why these pages aren't bookmarked or cached.

You should use the GET method when your form is, well, getting something off the server and not actually changing anything.  For example, the form for a search engine should use GET, since searching a Web site should not be changing anything that the client might care about, and bookmarking or caching the results of a search-engine query is just as useful as bookmarking or caching a static HTML page.

## 6: Formularios
https://www.php.net/manual/es/tutorial.forms.php
 Una de las características más poderosas de PHP es la forma en que maneja los formularios HTML. El concepto básico que es importante entender es que cualquier elemento de formulario estará automáticamente disponible para sus scripts PHP. Por favor, lea la sección del manual sobre Variables desde fuentes externas para obtener más información y ejemplos sobre el uso de formularios con PHP. Aquí hay un ejemplo de formulario HTML:

```php
<form action="action.php" method="post">
    <label for="name">Su nombre:</label>
    <input name="name" id="name" type="text">

    <label for="age">Su edad:</label>
    <input name="age" id="age" type="number">

    <button type="submit">Enviar</button>
</form>
```

No hay nada especial en este formulario. Es un formulario HTML directo sin ninguna etiqueta especial. Cuando el usuario rellena este formulario y pulsa el botón de enviar, se invoca la página action.php. En este fichero escribiría algo como esto:
```php
Hola <?php echo htmlspecialchars($_POST['name']); ?>.
Tiene <?php echo (int) $_POST['age']; ?> años.
```

## 7: config.php
```php
<?php
return (object) array(
    'host' => 'localhost',
    'username' => 'root',
    'pass' => 'password',
    'database' => 'db'
);
?>
```
This allows you to use the object syntax when you include the php : ``$configs->host`` instead of ``$configs['host']``.

## 8: Esto no tiene puto sentido
Speaking of GOTCHAs, consider this code sequence:
```php
<?php
$x=TRUE;
$y=FALSE;
$z=$y OR $x;
?>
```
Is $z TRUE or FALSE?

In this case, $z will be FALSE because the above code is equivalent to <?php ($z=$y) OR $x ?> rather than <?php $z=($y OR $x) ?> as might be expected - because the OR operator has lower precedence than assignment operators.

On the other hand, after this code sequence:
```php
<?php
$x=TRUE;
$y=FALSE;
$z=$y || $x;
?>
```
$z will be TRUE, as expected, because the || operator has higher precedence than assignment:  The code is equivalent to $z=($y OR $x).

This is why you should NEVER use the OR operator without explicit parentheses around the expression where it is being used. 


## COPY FROM FILE .SQL

You could also have used COPY to load large amounts of data from flat-text files. This is usually faster because the COPY command is optimized for this application while allowing less flexibility than INSERT. An example would be:

COPY weather FROM '/home/user/weather.txt';

where the file name for the source file must be available on the machine running the backend process, not the client, since the backend process reads the file directly. The data inserted above into the weather table could also be inserted from a file containing (values are separated by a tab character):

San Francisco    46    50    0.25    1994-11-27
San Francisco    43    57    0.0    1994-11-29
Hayward    37    54    \N    1994-11-29


# para hacer llamadas
https://sebhastian.com/call-php-function-from-javascript/