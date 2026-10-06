<?php

// core/Database.php
// Clase encargada de manejar la conexión a la base de datos.
// Implementa el patrón de diseño "Singleton" para garantizar que solo exista UNA conexión activa durante toda la ejecución,
// evitando abrir múltiples conexiones innecesarias que consumen recursos.

require_once 'config/config.php';

class Database
{
    // Propiedad estática que almacenará la única instancia de esta clase
    private static $instance = null;

    // Propiedad que almacenará el objeto PDO (la conexión activa)
    private $connection;

    /**
     * Constructor privado: previene que se creen instancias desde fuera de la clase.
     * Aquí es donde realmente establecemos la conexión con MySQL.
     */
    private function __construct()
    {
        try {
            // Creamos una nueva instancia de PDO con las constantes definidas en config.php
            // El parámetro 'charset=utf8' asegura la correcta codificación de caracteres

            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS
            );

            // Configuramos PDO para que lance excepciones cuando ocurra un error (muy útil para depurar)
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Establecemos el modo de fetch por defecto como asociativo (FETCH_ASSOC)
            // Así no tenemos que especificarlo en cada consulta
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            // Si la conexión falla (ej: servidor caído, credenciales incorrectas), detenemos la ejecución
            // y mostramos un mensaje amigable (en producción, conviene loguear el error en lugar de mostrarlo)
            die("Error crítico al conectar con la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Método estático para obtener la instancia única de la clase (Singleton).
     * Si no existe una instancia, la crea; si ya existe, la retorna.
     * @return Database La instancia única de la conexión.
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            // Creamos la instancia llamando al constructor privado
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtiene el objeto PDO de la conexión activa.
     * Este es el método que usarán los Modelos para ejecutar consultas.
     * @return PDO El objeto de conexión PDO.
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Método opcional para cerrar la conexión manualmente.
     * Generalmente PHP la cierra al finalizar el script, pero puede ser útil en procesos largos.
     */
    public function closeConnection()
    {
        $this->connection = null;
    }
}

?>