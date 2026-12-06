<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPurchasingFieldsToProveedores extends Migration {

    public function up() {
        $driver = $this->db->getPlatform();

        // 1. Cambiar codigoPostal a VARCHAR(10) para conservar ceros a la izquierda y soportar CP extranjero
        if ($driver === 'Postgre') {
            $this->db->query('
                ALTER TABLE proveedores
                ALTER COLUMN "codigoPostal" TYPE VARCHAR(10)
                USING (
                    CASE
                        WHEN "codigoPostal" IS NULL OR "codigoPostal" = 0 THEN NULL
                        ELSE LPAD("codigoPostal"::text, 5, \'0\')
                    END
                )
            ');
        } elseif ($driver === 'SQLSRV') {
            $this->db->query('ALTER TABLE proveedores ALTER COLUMN codigoPostal VARCHAR(10) NULL');
        } else {
            $this->db->query('ALTER TABLE proveedores MODIFY COLUMN codigoPostal VARCHAR(10) NULL');
        }

        // 2. Nuevos campos para flujo Requisición -> Cotización -> Orden de Compra
        $fields = [
            // Identificación y contacto
            'codigo' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
                'after' => 'idEmpresa',
            ],
            'nombreComercial' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'codigo',
            ],
            'tipoProveedor' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'default' => 'nacional',
                'null' => true,
            ],
            'categoria' => [
                'type' => 'VARCHAR',
                'constraint' => 128,
                'null' => true,
            ],
            'telefono' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
            ],
            'whatsapp' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
            ],
            'emailPagos' => [
                'type' => 'VARCHAR',
                'constraint' => 128,
                'null' => true,
            ],
            'sitioWeb' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'ciudad' => [
                'type' => 'VARCHAR',
                'constraint' => 128,
                'null' => true,
            ],
            'estado' => [
                'type' => 'VARCHAR',
                'constraint' => 128,
                'null' => true,
            ],
            'pais' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'default' => 'México',
                'null' => true,
            ],
            'estatus' => [
                'type' => 'VARCHAR',
                'constraint' => 16,
                'default' => 'activo',
                'null' => false,
            ],
            // Condiciones comerciales y compras
            'monedaDefault' => [
                'type' => 'VARCHAR',
                'constraint' => 8,
                'default' => 'MXN',
                'null' => false,
            ],
            'diasCredito' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'null' => false,
            ],
            'limiteCredito' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0.00,
                'null' => false,
            ],
            'tiempoEntregaDias' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'null' => false,
            ],
            'condicionesEntrega' => [
                'type' => 'VARCHAR',
                'constraint' => 128,
                'null' => true,
            ],
            'calificacion' => [
                'type' => 'SMALLINT',
                'default' => 5,
                'null' => false,
            ],
            // Datos bancarios
            'banco' => [
                'type' => 'VARCHAR',
                'constraint' => 128,
                'null' => true,
            ],
            'numeroCuenta' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'null' => true,
            ],
            'clabe' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
            ],
            'swift' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
            ],
            'beneficiario' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            // Observaciones
            'notas' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('proveedores', $fields);
    }

    public function down() {
        $columns = [
            'codigo',
            'nombreComercial',
            'tipoProveedor',
            'categoria',
            'telefono',
            'whatsapp',
            'emailPagos',
            'sitioWeb',
            'ciudad',
            'estado',
            'pais',
            'estatus',
            'monedaDefault',
            'diasCredito',
            'limiteCredito',
            'tiempoEntregaDias',
            'condicionesEntrega',
            'calificacion',
            'banco',
            'numeroCuenta',
            'clabe',
            'swift',
            'beneficiario',
            'notas',
        ];

        $this->forge->dropColumn('proveedores', $columns);
    }
}
