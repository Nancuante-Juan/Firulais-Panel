<h1 align="center"><img src="https://github.com/Carcamo-y-asociados/Firulais-Panel/blob/76ec4ec1f9d20dfbee5e0e15dafd99d0bd17a9df/assets/FP_Logo.svg" width="500" align="center" alt="Firulais Panel"/></h1>

El sistema de gestion de empleados, estilo panel hecho para Firulais S.R.L. desarrollado por Carcamo y Asociados.
</br>
</br>
</br>


<p align="center"><i>Desarrollado por:</i></p>
<p align="center"><img src="https://github.com/Carcamo-y-asociados/Firulais-Panel/blob/76ec4ec1f9d20dfbee5e0e15dafd99d0bd17a9df/assets/CyA_Logo.svg" width="200" align="center"/></p>

# Sistema de permisos (no sé donde ponerlo):
- Sistema de permisos:
	- Empleados
		- Ver todos, contactar y editar todos los empleados
		- Ver y contactar todos los empleados, solo editar los del sector
		- Solo ver compañeros del sector y contactarlos
		- Ver compañeros del sector y NO CONTACTARLOS
	- Tareas
		- Ver y editar todas
		- Ver y editar solo las del sector
		- Ver y hacer las asignadas por el jefe del sector
	- Sitema de pases
		- Ver y editar todo
		- Ver y editar las del sector
		- Ver solo el personal



# Guía temporal para los asociados
## Descargar la poronga esta:
Vayan a una carpeta de trabajo:
```
cd /carpeta/de/trabajo
```


Descarguen la mierda esta con:
```
git clone https://github.com/Carcamo-y-asociados/Firulais-Panel.git
```

## Como correrse bien rico:
Descarguen php y postgre: No tengo ni puta idea de como funciona esa mierda en Windows pero asumo que
```
winget search php postgresql
```

El proyecto esta pensado para PHP 8.5 y Postgre 18.6, pero tal vez corra en otras versiones yo que sé, pero en el servidor esas deberían ser las versiones intaladas. Al hacer los servidores acuerdense de documentar TODO, y hacerlo en un formato similar al que yo use.


Despues, deberán activar el servidor ¿Cómo? Ni puta idea, no sé usar Windows.


Para correrse sobre la pagina: 
```
php -S localhost:8000 -c ./config/php_WIN.ini 
```
o usen Laragon, hagan lo que se les cante el orto, yo no soy el jefecito.

## Para acceder a la DB:
Ejecute todos los comandos dentro de [INIT.sql](INIT.sql).

# Quehaseres en [TODO](_EXTRAS/TODO.md)

# Anotaciones y consejos
- [Cositas importantes](_EXTRAS/COSITAS%20INTERESANTES%20DE%20PHP.md)
- [Código fuente que nos mando el profe](_EXTRAS/CRUD_PHP.md)
- [Setup en Arch](_EXTRAS/Setup%20en%20arch.md)