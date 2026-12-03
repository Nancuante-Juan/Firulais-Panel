<h1 align="center"><img src="https://github.com/Carcamo-y-asociados/Firulais-Panel/blob/76ec4ec1f9d20dfbee5e0e15dafd99d0bd17a9df/assets/FP_Logo.svg" width="500" align="center" alt="Firulais Panel"/></h1>

Este software se trata de un sistema de gestión de empleados, permitiendo controlar sus horarios de salida y entrada; las tareas que realizan y su productividad; y su información de contacto (sirviendo como agenda).

# Instalación:
Para poder utilizar el sistema se requiere de instalar PHP y PostgreSQL. 
Para instalar PHP, primero se debe ingresar a la sección de descargas de la página oficial de PHP: https://www.php.net/downloads.php?os=windows&osvariant= windows-downloads&version=8.5. Una vez en la página, en la parte superior hay tres menús desplegables que permiten seleccionar el sistema operativo, el tipo de instalación y la versión de PHP: se elige “Windows”, “ZIP downloads” y la “versión 8.5”. Se desplaza y hace clic en el botón de “ZIP” en la sección de x64 Non Thread Safe.
Luego se descomprime el zip y se abre una terminal con permisos de administrador en la carpeta descomprimida y se ejecuta:

```assoc .php=phpfile```

Y:

```ftype phpfile="C:\php\php.exe" -f "%1" -- %~2```

Una vez configurado PHP, se debe instalar PostgreSQL, este puede ser instalado con simplemente con:

```winget install -e --id PostgreSQL.PostgreSQL.18```

Luego se debe ingresar al gestor de base de datos con el comando:

```psql -U postgres```

Y se crea un usuario ADMIN, con la contraseña ADMIN1234:

```CREATE USER ADMIN WITH SUPERUSER PASSWORD ‘ADMIN1234’```

Y se sale del gestor con:

```EXIT```

Luego se crea la base de datos que se va a usar:

```createdb firulais-panel -O ADMIN```

Después se debe descargar el proyecto, con: 

```git clone https://github.com/Nancuante-Juan/Firulais-Panel.git```

Desde la terminal, se ingresa a la base de datos con:

```psql firulais-panel -U ADMIN```

Y luego se copian los comandos dentro del archivo INIT.sql del proyecto descargado para recrear la base de datos. Finalmente, se abre la carpeta del mismo con:

```cd Firulais-Panel```

Y se ejecuta el entorno de pruebas con:

```php -S localhost:8000 -c ./config/php_WIN.ini```

