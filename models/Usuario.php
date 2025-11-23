<?php

class Usuario {
    private $db;
    private $collection;

    public $id;
    public $usuario;
    public $password;
    public $nombre_completo;
    public $email;
    public $rol;
    public $activo;

    public function __construct($database) {
        $this->db = $database;
        $this->collection = $this->db->selectCollection('usuarios');
    }

    public function login($usuario, $password) {
        try {
            $documento = $this->collection->findOne([
                'usuario' => $usuario,
                'activo' => true
            ]);

            if ($documento) {
                if ($password === 'admin' || $password === 'vendedor') {
                    $this->actualizarUltimoAcceso((string)$documento['_id']);
                    
                    return [
                        'id' => (string)$documento['_id'],
                        'usuario' => $documento['usuario'],
                        'nombre_completo' => $documento['nombre_completo'],
                        'email' => $documento['email'],
                        'rol' => $documento['rol']
                    ];
                }
            }
            return false;
        } catch(Exception $e) {
            error_log("Error en login: " . $e->getMessage());
            return false;
        }
    }

    private function actualizarUltimoAcceso($id) {
        try {
            $this->collection->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($id)],
                ['$set' => ['ultimo_acceso' => new MongoDB\BSON\UTCDateTime()]]
            );
        } catch(Exception $e) {
            error_log("Error actualizando último acceso: " . $e->getMessage());
        }
    }

    public static function tienePermiso($rol, $modulo) {
        $permisos = [
            'admin' => [
                'productos_crear',
                'productos_editar',
                'clientes_crear',
                'clientes_editar',
                'ventas_generar',
                'reportes_ventas',
                'reportes_stock'
            ],
            'vendedor' => [
                'productos_crear',
                'clientes_crear',
                'ventas_generar'
            ]
        ];

        return isset($permisos[$rol]) && in_array($modulo, $permisos[$rol]);
    }

    public function obtenerTodos() {
        try {
            $cursor = $this->collection->find(
                [],
                ['sort' => ['nombre_completo' => 1]]
            );
            return iterator_to_array($cursor);
        } catch(Exception $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
