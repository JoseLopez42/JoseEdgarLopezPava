<?php

class Database
{
    private $host = 'localhost';
    private $dbname = 'stock_equipos';
    private $user = 'root';
    private $pass = '';
    private $charset = 'utf8mb4';

    public function conectar()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Lanza excepciones si algo falla
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // Los resultados salen como arrays asociativos
                PDO::ATTR_EMULATE_PREPARES => false,                // Usa consultas preparadas reales (evita inyección SQL)
            ];

            // Creamos y devolvemos el objeto PDO ya conectado.
            return new PDO($dsn, $this->user, $this->pass, $opciones);

        } catch (PDOException $e) {
            die('Error en la conexión a MySQL: ' . $e->getMessage() .
                '<br>¿Ya importaste database/stock_equipos.sql en phpMyAdmin?');
        }
    }
}
