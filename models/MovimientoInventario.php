<?php

class MovimientoInventario {
    private $db;
    private $collection;

    public $id;
    public $producto_id;
    public $tipo_movimiento;
    public $cantidad;
    public $motivo;
    public $usuario;
    public $fecha_movimiento;

    public function __construct($database) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('movimientos_inventario');
    }

    public function registrar() {
        try {
            $documento = [
                'producto_id' => new MongoDB\BSON\ObjectId($this->producto_id),
                'tipo_movimiento' => $this->tipo_movimiento,
                'cantidad' => (int)$this->cantidad,
                'motivo' => htmlspecialchars(strip_tags($this->motivo)),
                'usuario' => htmlspecialchars(strip_tags($this->usuario)),
                'fecha_movimiento' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $resultado = $this->collection->insertOne($documento);
            return $resultado->getInsertedId();
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerTodos() {
        try {
            $pipeline = [
                [
                    '$lookup' => [
                        'from' => 'productos',
                        'localField' => 'producto_id',
                        'foreignField' => '_id',
                        'as' => 'producto_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'codigo_producto' => ['$arrayElemAt' => ['$producto_info.codigo', 0]],
                        'producto' => ['$arrayElemAt' => ['$producto_info.nombre', 0]]
                    ]
                ],
                ['$sort' => ['fecha_movimiento' => -1]]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerPorProducto() {
        try {
            $pipeline = [
                ['$match' => ['producto_id' => new MongoDB\BSON\ObjectId($this->producto_id)]],
                [
                    '$lookup' => [
                        'from' => 'productos',
                        'localField' => 'producto_id',
                        'foreignField' => '_id',
                        'as' => 'producto_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'producto_nombre' => ['$arrayElemAt' => ['$producto_info.nombre', 0]]
                    ]
                ],
                ['$sort' => ['fecha_movimiento' => -1]]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>
