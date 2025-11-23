<?php

class Proveedor {
    private $db;
    private $collection;

    public $id;
    public $nombre;
    public $ruc;
    public $telefono;
    public $email;
    public $direccion;
    public $ciudad;
    public $provincia;
    public $pais;

    public function __construct($database) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('proveedores');
    }

    public function obtenerTodos() {
        try {
            $cursor = $this->collection->find(
                [],
                ['sort' => ['nombre' => 1]]
            );
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerPorId($id) {
        try {
            return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($id)]);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function crear() {
        try {
            $documento = [
                'nombre' => htmlspecialchars(strip_tags($this->nombre)),
                'ruc' => htmlspecialchars(strip_tags($this->ruc)),
                'telefono' => htmlspecialchars(strip_tags($this->telefono)),
                'email' => htmlspecialchars(strip_tags($this->email)),
                'direccion' => htmlspecialchars(strip_tags($this->direccion)),
                'ciudad' => htmlspecialchars(strip_tags($this->ciudad)),
                'provincia' => htmlspecialchars(strip_tags($this->provincia)),
                'pais' => $this->pais ?? 'Ecuador',
                'fecha_registro' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $resultado = $this->collection->insertOne($documento);
            return $resultado->getInsertedId();
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>
