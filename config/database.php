<?php
/**
 * Clase de conexión a la base de datos usando PDO.
 * Para producción (InfinityFree) solo se cambian las variables de abajo.
 */
class Database
{
    private string $host   = 'localhost';          // En InfinityFree: sqlXXX.infinityfree.com
    private string $dbname = 'dblibreria';         // En InfinityFree: epiz_XXXXXXXX_dblibreria
    private string $user   = 'root';               // En InfinityFree: epiz_XXXXXXXX
    private string $pass   = 'root';                   // En InfinityFree: contraseña remota
    private ?PDO $conn     = null;

    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            try {
                $this->conn = new PDO($dsn, $this->user, $this->pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Error de conexión con la base de datos.');
            }
        }
        return $this->conn;
    }
}
