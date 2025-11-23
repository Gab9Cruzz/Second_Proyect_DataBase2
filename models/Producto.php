<?php

class Producto {
    private $db;
    private $collection;

    public $id;
    public $codigo;
    public $nombre;
    public $descripcion;
    public $marca;
    public $categoria_id;
    public $proveedor_id;
    public $precio_compra;
    public $precio_venta;
    public $stock_actual;
    public $stock_minimo;
    public $iva;

    public function __construct($database) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('productos');
    }

    public function obtenerTodos() {
        try {
            $pipeline = [
                [
                    '$lookup' => [
                        'from' => 'categorias',
                        'localField' => 'categoria_id',
                        'foreignField' => '_id',
                        'as' => 'categoria_info'
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'proveedores',
                        'localField' => 'proveedor_id',
                        'foreignField' => '_id',
                        'as' => 'proveedor_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'categoria_nombre' => ['$arrayElemAt' => ['$categoria_info.nombre', 0]],
                        'proveedor_nombre' => ['$arrayElemAt' => ['$proveedor_info.nombre', 0]]
                    ]
                ],
                ['$sort' => ['nombre' => 1]]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerPorId() {
        try {
            $pipeline = [
                ['$match' => ['_id' => new MongoDB\BSON\ObjectId($this->id)]],
                [
                    '$lookup' => [
                        'from' => 'categorias',
                        'localField' => 'categoria_id',
                        'foreignField' => '_id',
                        'as' => 'categoria_info'
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'proveedores',
                        'localField' => 'proveedor_id',
                        'foreignField' => '_id',
                        'as' => 'proveedor_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'categoria_nombre' => ['$arrayElemAt' => ['$categoria_info.nombre', 0]],
                        'proveedor_nombre' => ['$arrayElemAt' => ['$proveedor_info.nombre', 0]]
                    ]
                ]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            $resultado = iterator_to_array($cursor);
            
            if (!empty($resultado)) {
                $row = $resultado[0];
                $this->codigo = $row['codigo'] ?? '';
                $this->nombre = $row['nombre'] ?? '';
                $this->descripcion = $row['descripcion'] ?? '';
                $this->marca = $row['marca'] ?? '';
                $this->precio_compra = $row['precio_compra'] ?? 0;
                $this->precio_venta = $row['precio_venta'] ?? 0;
                $this->iva = $row['iva'] ?? 15;
                $this->stock_actual = $row['stock_actual'] ?? 0;
                $this->stock_minimo = $row['stock_minimo'] ?? 5;
                $this->categoria_id = $row['categoria_id'] ?? null;
                $this->proveedor_id = $row['proveedor_id'] ?? null;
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
            $pipeline = [
                [
                    '$match' => [
                        '$or' => [
                            ['nombre' => new MongoDB\BSON\Regex($nombre, 'i')],
                            ['marca' => new MongoDB\BSON\Regex($nombre, 'i')],
                            ['codigo' => new MongoDB\BSON\Regex($nombre, 'i')],
                            ['$expr' => [
                                '$regexMatch' => [
                                    'input' => ['$concat' => ['$nombre', ' ', '$marca']],
                                    'regex' => $nombre,
                                    'options' => 'i'
                                ]
                            ]]
                        ]
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'categorias',
                        'localField' => 'categoria_id',
                        'foreignField' => '_id',
                        'as' => 'categoria_info'
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'proveedores',
                        'localField' => 'proveedor_id',
                        'foreignField' => '_id',
                        'as' => 'proveedor_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'categoria_nombre' => ['$arrayElemAt' => ['$categoria_info.nombre', 0]],
                        'proveedor_nombre' => ['$arrayElemAt' => ['$proveedor_info.nombre', 0]]
                    ]
                ],
                ['$sort' => ['nombre' => 1]]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error al buscar productos: " . $e->getMessage();
            return [];
        }
    }

    public function crear() {
        try {
            $documento = [
                'codigo' => htmlspecialchars(strip_tags($this->codigo)),
                'nombre' => htmlspecialchars(strip_tags($this->nombre)),
                'descripcion' => htmlspecialchars(strip_tags($this->descripcion)),
                'marca' => htmlspecialchars(strip_tags($this->marca)),
                'precio_compra' => (float)$this->precio_compra,
                'precio_venta' => (float)$this->precio_venta,
                'iva' => (float)$this->iva,
                'stock_actual' => (int)$this->stock_actual,
                'stock_minimo' => (int)$this->stock_minimo,
                'categoria_id' => $this->categoria_id ? new MongoDB\BSON\ObjectId($this->categoria_id) : null,
                'proveedor_id' => $this->proveedor_id ? new MongoDB\BSON\ObjectId($this->proveedor_id) : null,
                'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
                'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $resultado = $this->collection->insertOne($documento);
            return $resultado->getInsertedId();
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function actualizar() {
        try {
            $actualizacion = [
                '$set' => [
                    'codigo' => htmlspecialchars(strip_tags($this->codigo)),
                    'nombre' => htmlspecialchars(strip_tags($this->nombre)),
                    'descripcion' => htmlspecialchars(strip_tags($this->descripcion)),
                    'marca' => htmlspecialchars(strip_tags($this->marca)),
                    'precio_compra' => (float)$this->precio_compra,
                    'precio_venta' => (float)$this->precio_venta,
                    'iva' => (float)$this->iva,
                    'stock_actual' => (int)$this->stock_actual,
                    'stock_minimo' => (int)$this->stock_minimo,
                    'categoria_id' => $this->categoria_id ? new MongoDB\BSON\ObjectId($this->categoria_id) : null,
                    'proveedor_id' => $this->proveedor_id ? new MongoDB\BSON\ObjectId($this->proveedor_id) : null,
                    'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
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

    public function actualizarStock($cantidad, $tipo) {
        try {
            if ($tipo == 'entrada') {
                $actualizacion = ['$inc' => ['stock_actual' => (int)$cantidad]];
            } elseif ($tipo == 'salida') {
                $producto = $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($this->id)]);
                if (!$producto || $producto['stock_actual'] < $cantidad) {
                    return false;
                }
                $actualizacion = ['$inc' => ['stock_actual' => -(int)$cantidad]];
            } else {
                return false;
            }
            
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

    public function obtenerStockBajo() {
        try {
            $pipeline = [
                [
                    '$match' => [
                        '$expr' => ['$lte' => ['$stock_actual', '$stock_minimo']]
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'categorias',
                        'localField' => 'categoria_id',
                        'foreignField' => '_id',
                        'as' => 'categoria_info'
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'proveedores',
                        'localField' => 'proveedor_id',
                        'foreignField' => '_id',
                        'as' => 'proveedor_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'categoria' => ['$arrayElemAt' => ['$categoria_info.nombre', 0]],
                        'proveedor' => ['$arrayElemAt' => ['$proveedor_info.nombre', 0]],
                        'telefono_proveedor' => ['$arrayElemAt' => ['$proveedor_info.telefono', 0]],
                        'estado_stock' => [
                            '$cond' => [
                                'if' => ['$eq' => ['$stock_actual', 0]],
                                'then' => 'Sin stock',
                                'else' => [
                                    '$cond' => [
                                        'if' => ['$lt' => ['$stock_actual', '$stock_minimo']],
                                        'then' => 'Stock bajo',
                                        'else' => 'En mínimo'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                ['$sort' => ['stock_actual' => 1]]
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
