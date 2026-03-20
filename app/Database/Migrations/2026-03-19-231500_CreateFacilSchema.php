<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFacilSchema extends Migration
{
    public function up()
    {
        // Users
        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'username'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'password_hash'=> ['type' => 'VARCHAR', 'constraint' => 255],
            'is_active'    => ['type' => 'BOOLEAN', 'default' => 1],
            'is_superuser' => ['type' => 'BOOLEAN', 'default' => 0],
            'is_staff'     => ['type' => 'BOOLEAN', 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'   => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('permissions', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INTEGER', 'unsigned' => true],
            'permission_id' => ['type' => 'INTEGER', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'permission_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('permission_id', 'permissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_permissions', true);

        $this->forge->addField([
            'id'                     => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'nombre'                 => ['type' => 'VARCHAR', 'constraint' => 255],
            'codigo_reeup'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'codigo_nit'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'cuenta_bancaria_cup'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'titular_cuenta_bancaria'=> ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'direccion_postal'       => ['type' => 'TEXT', 'null' => true],
            'correo_electronico'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'telefonos'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'portal_web'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'logo'                   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('empresas', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'nombre'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'centrocosto'=> ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('areas_venta', true);

        $this->forge->addField([
            'id'                         => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'nombre'                     => ['type' => 'VARCHAR', 'constraint' => 255],
            'numero_contrato'            => ['type' => 'VARCHAR', 'constraint' => 50],
            'fecha_contrato'             => ['type' => 'DATE', 'null' => true],
            'codigo_reeup'               => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'codigo_nit'                 => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'cuenta_bancaria_cup'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'direccion_postal'           => ['type' => 'TEXT', 'null' => true],
            'correo_electronico'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'telefonos'                  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nombre_director'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ci_director'                => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nombre_economico'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ci_economico'               => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nombre_autorizado1'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ci_autorizado1'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nombre_autorizado2'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ci_autorizado2'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nombre_autorizado3'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ci_autorizado3'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'fecha_vencimiento_contrato' => ['type' => 'DATE', 'null' => true],
            'contrato_pdf'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'activo'                     => ['type' => 'BOOLEAN', 'default' => 1],
            'clienteversat'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'cuentaversat'               => ['type' => 'INTEGER', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('clientes', true);

        $this->forge->addField([
            'id'        => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'codigo'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'actividad' => ['type' => 'VARCHAR', 'constraint' => 255],
            'precio'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'activo'    => ['type' => 'BOOLEAN', 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('codigo');
        $this->forge->createTable('actividades', true);

        $this->forge->addField([
            'id'      => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'nombre'  => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nombre');
        $this->forge->createTable('estados_factura', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'numero_oferta' => ['type' => 'VARCHAR', 'constraint' => 20],
            'fecha_oferta'  => ['type' => 'DATE', 'null' => true],
            'area_venta_id' => ['type' => 'INTEGER', 'unsigned' => true],
            'cliente_id'    => ['type' => 'INTEGER', 'unsigned' => true],
            'observaciones' => ['type' => 'TEXT', 'null' => true],
            'created_by'    => ['type' => 'INTEGER', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('numero_oferta');
        $this->forge->addForeignKey('area_venta_id', 'areas_venta', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('ofertas', true);

        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'oferta_id'    => ['type' => 'INTEGER', 'unsigned' => true],
            'actividad_id' => ['type' => 'INTEGER', 'unsigned' => true],
            'cantidad'     => ['type' => 'INTEGER', 'unsigned' => true],
            'precio'       => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'importe'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('oferta_id', 'ofertas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('actividad_id', 'actividades', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('oferta_items', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'numero_factura'=> ['type' => 'VARCHAR', 'constraint' => 20],
            'fecha_factura' => ['type' => 'DATE', 'null' => true],
            'area_venta_id' => ['type' => 'INTEGER', 'unsigned' => true],
            'cliente_id'    => ['type' => 'INTEGER', 'unsigned' => true],
            'observaciones' => ['type' => 'TEXT', 'null' => true],
            'estado_id'     => ['type' => 'INTEGER', 'unsigned' => true],
            'created_by'    => ['type' => 'INTEGER', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('numero_factura');
        $this->forge->addForeignKey('area_venta_id', 'areas_venta', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('estado_id', 'estados_factura', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('facturas', true);

        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'factura_id'   => ['type' => 'INTEGER', 'unsigned' => true],
            'actividad_id' => ['type' => 'INTEGER', 'unsigned' => true],
            'cantidad'     => ['type' => 'INTEGER', 'unsigned' => true],
            'precio'       => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'importe'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('factura_id', 'facturas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('actividad_id', 'actividades', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('factura_items', true);

        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'area_venta_id' => ['type' => 'INTEGER', 'unsigned' => true],
            'plan'          => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'anno'          => ['type' => 'INTEGER'],
            'mes'           => ['type' => 'INTEGER'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['area_venta_id', 'anno', 'mes']);
        $this->forge->addForeignKey('area_venta_id', 'areas_venta', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('planes', true);

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INTEGER', 'unsigned' => true],
            'action'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'details'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_logs', true);
    }

    public function down()
    {
        $tables = [
            'user_logs',
            'planes',
            'factura_items',
            'facturas',
            'oferta_items',
            'ofertas',
            'estados_factura',
            'actividades',
            'clientes',
            'areas_venta',
            'empresas',
            'user_permissions',
            'permissions',
            'users',
        ];

        foreach ($tables as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
