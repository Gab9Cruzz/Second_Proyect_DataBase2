<?php

class FacturaVenta {
    private $db;
    private $collection;
    private $client;

    public $id;
    public $numero_factura;
    public $cliente_id;
    public $fecha_emision;
    public $subtotal;
    public $iva_total;
    public $total;
    public $forma_pago;
    public $estado;
    public $observaciones;

    public function __construct($database, $client = null) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('facturas_venta');
        $this->client = $client;
    }

    public function crearVenta($detalles) {
        try {
            $facturaDoc = [
                'numero_factura' => htmlspecialchars(strip_tags($this->numero_factura)),
                'cliente_id' => !empty($this->cliente_id) ? new MongoDB\BSON\ObjectId($this->cliente_id) : null,
                'fecha_emision' => new MongoDB\BSON\UTCDateTime(strtotime($this->fecha_emision) * 1000),
                'subtotal' => (float)$this->subtotal,
                'iva_total' => (float)$this->iva_total,
                'total' => (float)$this->total,
                'forma_pago' => htmlspecialchars(strip_tags($this->forma_pago)),
                'estado' => $this->estado,
                'observaciones' => htmlspecialchars(strip_tags($this->observaciones)),
                'detalles' => [],
                'fecha_creacion' => new MongoDB\BSON\UTCDateTime()
            ];

            $productosCollection = $this->db->selectCollection('productos');
            $movimientosCollection = $this->db->selectCollection('movimientos_inventario');

            foreach ($detalles as $detalle) {
                $producto = $productosCollection->findOne(
                    ['_id' => new MongoDB\BSON\ObjectId($detalle['producto_id'])]
                );

                if (!$producto || $producto['stock_actual'] < $detalle['cantidad']) {
                    throw new Exception("Stock insuficiente para el producto: " . ($producto['nombre'] ?? 'desconocido'));
                }

                $resultadoStock = $productosCollection->updateOne(
                    [
                        '_id' => new MongoDB\BSON\ObjectId($detalle['producto_id']),
                        'stock_actual' => ['$gte' => (int)$detalle['cantidad']]
                    ],
                    ['$inc' => ['stock_actual' => -(int)$detalle['cantidad']]]
                );

                if ($resultadoStock->getModifiedCount() == 0) {
                    throw new Exception("Error al actualizar stock para el producto: " . $producto['nombre']);
                }

                $movimientosCollection->insertOne([
                    'producto_id' => new MongoDB\BSON\ObjectId($detalle['producto_id']),
                    'tipo_movimiento' => 'salida',
                    'cantidad' => (int)$detalle['cantidad'],
                    'motivo' => 'Venta - Factura #' . $this->numero_factura,
                    'usuario' => isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'vendedor',
                    'fecha_movimiento' => new MongoDB\BSON\UTCDateTime()
                ]);

                $facturaDoc['detalles'][] = [
                    'producto_id' => new MongoDB\BSON\ObjectId($detalle['producto_id']),
                    'producto_nombre' => $producto['nombre'],
                    'producto_marca' => $producto['marca'] ?? '',
                    'marca' => $producto['marca'] ?? '',
                    'cantidad' => (int)$detalle['cantidad'],
                    'precio_unitario' => (float)$detalle['precio_unitario'],
                    'subtotal' => (float)$detalle['subtotal'],
                    'iva_porcentaje' => (float)$detalle['iva_porcentaje'],
                    'iva_valor' => (float)$detalle['iva_valor'],
                    'total' => (float)$detalle['total']
                ];
            }

            $resultado = $this->collection->insertOne($facturaDoc);
            
            return (string)$resultado->getInsertedId();

        } catch (Exception $e) {
            echo "Error al crear venta: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerTodos() {
        try {
            $pipeline = [
                [
                    '$lookup' => [
                        'from' => 'clientes',
                        'localField' => 'cliente_id',
                        'foreignField' => '_id',
                        'as' => 'cliente_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'cliente' => [
                            '$concat' => [
                                ['$arrayElemAt' => ['$cliente_info.nombres', 0]],
                                ' ',
                                ['$arrayElemAt' => ['$cliente_info.apellidos', 0]]
                            ]
                        ],
                        'tipo_identificacion' => ['$arrayElemAt' => ['$cliente_info.tipo_identificacion', 0]],
                        'numero_identificacion' => ['$arrayElemAt' => ['$cliente_info.numero_identificacion', 0]]
                    ]
                ],
                ['$sort' => ['fecha_emision' => -1]]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            return iterator_to_array($cursor);
        } catch (Exception $e) {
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
                        'from' => 'clientes',
                        'localField' => 'cliente_id',
                        'foreignField' => '_id',
                        'as' => 'cliente_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'cliente_nombre' => [
                            '$concat' => [
                                ['$arrayElemAt' => ['$cliente_info.nombres', 0]],
                                ' ',
                                ['$arrayElemAt' => ['$cliente_info.apellidos', 0]]
                            ]
                        ]
                    ]
                ]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            $resultado = iterator_to_array($cursor);
            return !empty($resultado) ? $resultado[0] : false;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerDetalles() {
        try {
            $factura = $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($this->id)]);
            return $factura['detalles'] ?? [];
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerPorFechas($fecha_inicio, $fecha_fin) {
        try {
            $inicio = new MongoDB\BSON\UTCDateTime(strtotime($fecha_inicio) * 1000);
            $fin = new MongoDB\BSON\UTCDateTime(strtotime($fecha_fin . ' 23:59:59') * 1000);
            
            $pipeline = [
                [
                    '$match' => [
                        'fecha_emision' => [
                            '$gte' => $inicio,
                            '$lte' => $fin
                        ]
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'clientes',
                        'localField' => 'cliente_id',
                        'foreignField' => '_id',
                        'as' => 'cliente_info'
                    ]
                ],
                [
                    '$addFields' => [
                        'cliente_nombre' => [
                            '$concat' => [
                                ['$arrayElemAt' => ['$cliente_info.nombres', 0]],
                                ' ',
                                ['$arrayElemAt' => ['$cliente_info.apellidos', 0]]
                            ]
                        ]
                    ]
                ],
                ['$sort' => ['fecha_emision' => -1]]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            return iterator_to_array($cursor);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function obtenerEstadisticasPorFechas($fecha_inicio, $fecha_fin) {
        try {
            $inicio = new MongoDB\BSON\UTCDateTime(strtotime($fecha_inicio) * 1000);
            $fin = new MongoDB\BSON\UTCDateTime(strtotime($fecha_fin . ' 23:59:59') * 1000);
            
            $pipeline = [
                [
                    '$match' => [
                        'fecha_emision' => [
                            '$gte' => $inicio,
                            '$lte' => $fin
                        ],
                        'estado' => 'pagada'
                    ]
                ],
                [
                    '$group' => [
                        '_id' => null,
                        'total_ventas' => ['$sum' => 1],
                        'ingresos_totales' => ['$sum' => '$total'],
                        'promedio_venta' => ['$avg' => '$total'],
                        'venta_minima' => ['$min' => '$total'],
                        'venta_maxima' => ['$max' => '$total']
                    ]
                ]
            ];
            
            $cursor = $this->collection->aggregate($pipeline);
            $resultado = iterator_to_array($cursor);
            
            if (empty($resultado)) {
                return [
                    'total_ventas' => 0,
                    'ingresos_totales' => 0,
                    'promedio_venta' => 0,
                    'venta_minima' => 0,
                    'venta_maxima' => 0
                ];
            }
            
            return $resultado[0];
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>
