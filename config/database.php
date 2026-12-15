<?php

/**
 * Configuración de Base de Datos
 *
 * Este archivo maneja la conexión al servidor de base de datos PostgreSQL.
 * Demuestra la parte SERVIDOR de la arquitectura Cliente-Servidor.
 *
 * SEGURIDAD (DevSecOps): las credenciales se leen de variables de entorno
 * (DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT). Los valores por defecto
 * solo sirven para desarrollo local, así no se suben credenciales reales al repositorio.
 */

class Database
{
    private static $instance = null;
    private $connection;

    /**
     * Lee una variable de entorno o devuelve el valor por defecto.
     */
    private static function env(string $key, string $default): string
    {
        $value = getenv($key);
        return ($value === false || $value === '') ? $default : $value;
    }

    /**
     * Constructor privado para implementar patrón Singleton
     * Solo permite una conexión a la base de datos
     */
    private function __construct()
    {
        $host = self::env('DB_HOST', 'localhost');
        $port = self::env('DB_PORT', '5432');
        $name = self::env('DB_NAME', 'gimnasio_db');
        $user = self::env('DB_USER', 'postgres');
        $pass = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';

        try {
            $dsn = "pgsql:host={$host};port={$port};dbname={$name}";
            $this->connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            // SEGURIDAD: no se muestra el detalle de la excepción al CLIENTE
            error_log('Error de conexión a la BD: ' . $e->getMessage());
            http_response_code(500);
            die('Error de conexión al servidor de base de datos.');
        }
    }

    /**
     * Obtiene la instancia única de la conexión (Singleton)
     *
     * @return Database Instancia de la conexión
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtiene la conexión PDO
     *
     * @return PDO Conexión a la base de datos
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Previene la clonación de la instancia
     */
    private function __clone()
    {
    }

    /**
     * Previene la deserialización de la instancia
     */
    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}
