<?php
require_once __DIR__ . '/../vendor/autoload.php';

class Conexion {
    private $host = "mongodb://localhost:27017";
    private $db_name = "inventario_tienda";
    private $client;
    private $database;

    public function getConnection() {
        try {
            $this->client = new MongoDB\Client($this->host);
            $this->database = $this->client->selectDatabase($this->db_name);
            return $this->database;
        } catch(Exception $e) {
            echo "Error de conexión MongoDB: " . $e->getMessage();
            return null;
        }
    }

    public function getClient() {
        if (!$this->client) {
            $this->getConnection();
        }
        return $this->client;
    }
}
?>
