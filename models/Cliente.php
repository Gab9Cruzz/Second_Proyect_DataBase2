<?php

class Cliente {
    private $db;
    private $collection;

    public $id;
    public $tipo_identificacion;
    public $numero_identificacion;
    public $nombres;
    public $apellidos;
    public $telefono;
    public $email;
    public $direccion;
    public $ciudad;
    public $provincia;

    public function __construct($database) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('clientes');
    }

    public function obtenerTodos() {
        try {
            $cursor = $this->collection->find(
                [],
                ['sort' => ['nombres' => 1, 'apellidos' => 1]]
            );
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerPorId() {
        try {
            $documento = $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($this->id)]);
            
            if ($documento) {
                $this->tipo_identificacion = $documento['tipo_identificacion'] ?? '';
                $this->numero_identificacion = $documento['numero_identificacion'] ?? '';
                $this->nombres = $documento['nombres'] ?? '';
                $this->apellidos = $documento['apellidos'] ?? '';
                $this->telefono = $documento['telefono'] ?? '';
                $this->email = $documento['email'] ?? '';
                $this->direccion = $documento['direccion'] ?? '';
                $this->ciudad = $documento['ciudad'] ?? '';
                $this->provincia = $documento['provincia'] ?? '';
                return true;
            }
            return false;
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function buscarPorNombre($nombre) {
        try {
            $cursor = $this->collection->find([
                '$or' => [
                    ['nombres' => new MongoDB\BSON\Regex($nombre, 'i')],
                    ['apellidos' => new MongoDB\BSON\Regex($nombre, 'i')],
                    ['numero_identificacion' => new MongoDB\BSON\Regex($nombre, 'i')],
                    ['$expr' => [
                        '$regexMatch' => [
                            'input' => ['$concat' => ['$nombres', ' ', '$apellidos']],
                            'regex' => $nombre,
                            'options' => 'i'
                        ]
                    ]]
                ]
            ]);
            
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error al buscar clientes: " . $e->getMessage();
            return [];
        }
    }

    public function crear() {
        try {
            $documento = [
                'tipo_identificacion' => $this->tipo_identificacion,
                'numero_identificacion' => htmlspecialchars(strip_tags($this->numero_identificacion)),
                'nombres' => htmlspecialchars(strip_tags($this->nombres)),
                'apellidos' => htmlspecialchars(strip_tags($this->apellidos)),
                'telefono' => htmlspecialchars(strip_tags($this->telefono)),
                'email' => htmlspecialchars(strip_tags($this->email)),
                'direccion' => htmlspecialchars(strip_tags($this->direccion)),
                'ciudad' => htmlspecialchars(strip_tags($this->ciudad)),
                'provincia' => htmlspecialchars(strip_tags($this->provincia)),
                'fecha_registro' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $resultado = $this->collection->insertOne($documento);
            $this->id = (string)$resultado->getInsertedId();
            return true;
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function actualizar() {
        try {
            $actualizacion = [
                '$set' => [
                    'tipo_identificacion' => $this->tipo_identificacion,
                    'numero_identificacion' => htmlspecialchars(strip_tags($this->numero_identificacion)),
                    'nombres' => htmlspecialchars(strip_tags($this->nombres)),
                    'apellidos' => htmlspecialchars(strip_tags($this->apellidos)),
                    'telefono' => htmlspecialchars(strip_tags($this->telefono)),
                    'email' => htmlspecialchars(strip_tags($this->email)),
                    'direccion' => htmlspecialchars(strip_tags($this->direccion)),
                    'ciudad' => htmlspecialchars(strip_tags($this->ciudad)),
                    'provincia' => htmlspecialchars(strip_tags($this->provincia))
                ]
            ];
            
            $resultado = $this->collection->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($this->id)],
                $actualizacion
            );
            
            return $resultado->getModifiedCount() > 0;
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function eliminar() {
        try {
            $resultado = $this->collection->deleteOne(['_id' => new MongoDB\BSON\ObjectId($this->id)]);
            return $resultado->getDeletedCount() > 0;
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>
