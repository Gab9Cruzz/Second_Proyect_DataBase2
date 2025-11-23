<?php

class Categoria {
    private $db;
    private $collection;

    public $id;
    public $nombre;
    public $descripcion;

    public function __construct($database) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('categorias');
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
                'descripcion' => htmlspecialchars(strip_tags($this->descripcion)),
                'fecha_creacion' => new MongoDB\BSON\UTCDateTime()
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
