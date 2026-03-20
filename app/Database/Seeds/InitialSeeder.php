<?php

namespace App\Database\Seeds;

use App\Models\PermissionModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    private string $legacyDb = 'C:/Users/alexm/Documents/TRABAJO/FACIL1/db.sqlite3';

    public function run()
    {
        $this->seedPermissionsAndAdmin();
        $this->seedEstadosFactura();

        if (is_file($this->legacyDb)) {
            $this->importLegacyData();
            $this->syncAdminPermissions();
        }

        $this->ensureBasicData();
    }

    private function seedPermissionsAndAdmin(): void
    {
        $permissions = [
            'facturas.view_factura',
            'facturas.add_factura',
            'facturas.change_factura',
            'ofertas.view_oferta',
            'ofertas.add_oferta',
            'ofertas.change_oferta',
            'clientes.view_cliente',
            'clientes.add_cliente',
            'clientes.change_cliente',
            'actividades.view_actividad',
            'actividades.add_actividad',
            'actividades.change_actividad',
            'planes.view_plan',
            'planes.add_plan',
            'planes.change_plan',
        ];

        $permissionModel = new PermissionModel();
        foreach ($permissions as $name) {
            if (! $permissionModel->where('name', $name)->first()) {
                $permissionModel->insert(['name' => $name]);
            }
        }

        $userModel = new UserModel();
        $alex      = $userModel->where('username', 'alex')->first();

        if (! $alex) {
            $alexId = $userModel->insert([
                'username'     => 'alex',
                'password_hash'=> password_hash('s3cr3t4', PASSWORD_BCRYPT),
                'is_active'    => 1,
                'is_staff'     => 1,
                'is_superuser' => 1,
            ]);
        } else {
            $alexId = (int) $alex['id'];
            $userModel->update($alexId, [
                'password_hash'=> password_hash('s3cr3t4', PASSWORD_BCRYPT),
                'is_active'    => 1,
                'is_staff'     => 1,
                'is_superuser' => 1,
            ]);
        }

        $allPermissions = $permissionModel->findAll();
        foreach ($allPermissions as $permission) {
            $exists = $this->db->table('user_permissions')
                ->where('user_id', $alexId)
                ->where('permission_id', $permission['id'])
                ->countAllResults();
            if (! $exists) {
                $this->db->table('user_permissions')->insert([
                    'user_id'       => $alexId,
                    'permission_id' => $permission['id'],
                ]);
            }
        }
    }

    private function seedEstadosFactura(): void
    {
        $estados = ['NO FIRMADA', 'FIRMADA', 'PAGADA'];
        foreach ($estados as $estado) {
            $exists = $this->db->table('estados_factura')->where('nombre', $estado)->countAllResults();
            if (! $exists) {
                $this->db->table('estados_factura')->insert(['nombre' => $estado]);
            }
        }
    }

    private function importLegacyData(): void
    {
        $pdo = new \PDO('sqlite:' . $this->legacyDb);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        $this->db->transStart();

        $this->importSimpleTable($pdo, 'core_areaventa', 'areas_venta', ['id', 'nombre', 'centrocosto']);
        $this->importSimpleTable($pdo, 'core_empresa', 'empresas', [
            'id', 'nombre', 'codigo_reeup', 'codigo_nit', 'cuenta_bancaria_cup', 'titular_cuenta_bancaria',
            'direccion_postal', 'correo_electronico', 'telefonos', 'portal_web', 'logo',
        ]);
        $this->importSimpleTable($pdo, 'actividades_actividad', 'actividades', ['id', 'codigo', 'actividad', 'precio', 'activo']);

        $this->importSimpleTable($pdo, 'clientes_cliente', 'clientes', [
            'id', 'nombre', 'numero_contrato', 'fecha_contrato', 'codigo_reeup', 'codigo_nit', 'cuenta_bancaria_cup',
            'direccion_postal', 'correo_electronico', 'telefonos', 'nombre_director', 'ci_director', 'nombre_economico',
            'ci_economico', 'nombre_autorizado1', 'ci_autorizado1', 'nombre_autorizado2', 'ci_autorizado2',
            'nombre_autorizado3', 'ci_autorizado3', 'fecha_vencimiento_contrato', 'contrato_pdf', 'activo',
            'clienteversat', 'cuentaversat',
        ]);

        $this->importSimpleTable($pdo, 'facturas_estado', 'estados_factura', ['id', 'nombre'], true);

        $this->importSimpleTable($pdo, 'ofertas_oferta', 'ofertas', [
            'id', 'numero_oferta', 'fecha_oferta', 'area_venta_id', 'cliente_id', 'observaciones', 'created_by_id',
        ], false, static function (array $row): array {
            $row['created_by'] = $row['created_by_id'] ?: 1;
            unset($row['created_by_id']);
            $row['created_at'] = date('Y-m-d H:i:s');
            $row['updated_at'] = date('Y-m-d H:i:s');
            return $row;
        });

        $this->importSimpleTable($pdo, 'ofertas_ofertaitem', 'oferta_items', [
            'id', 'oferta_id', 'actividad_id', 'cantidad', 'precio', 'importe',
        ]);

        $this->importSimpleTable($pdo, 'facturas_factura', 'facturas', [
            'id', 'numero_factura', 'fecha_factura', 'area_venta_id', 'cliente_id', 'observaciones', 'estado_id', 'created_by_id',
        ], false, static function (array $row): array {
            $row['created_by'] = $row['created_by_id'] ?: 1;
            unset($row['created_by_id']);
            $row['created_at'] = date('Y-m-d H:i:s');
            $row['updated_at'] = date('Y-m-d H:i:s');
            return $row;
        });

        $this->importSimpleTable($pdo, 'facturas_facturaitem', 'factura_items', [
            'id', 'factura_id', 'actividad_id', 'cantidad', 'precio', 'importe',
        ]);

        $this->importSimpleTable($pdo, 'planes_plan', 'planes', [
            'id', 'area_venta_id', 'plan', 'anno', 'mes',
        ]);

        $this->db->transComplete();
    }

    private function importSimpleTable(\PDO $pdo, string $source, string $target, array $columns, bool $ignoreDuplicates = false, ?callable $transform = null): void
    {
        $query = $pdo->query('SELECT ' . implode(',', $columns) . ' FROM ' . $source);
        $rows  = $query->fetchAll(\PDO::FETCH_ASSOC);

        if (! $rows) {
            return;
        }

        foreach ($rows as $row) {
            if ($transform) {
                $row = $transform($row);
            }

            if ($ignoreDuplicates && isset($row['id'])) {
                $exists = $this->db->table($target)->where('id', $row['id'])->countAllResults();
                if ($exists) {
                    continue;
                }
            }

            $this->db->table($target)->ignore(true)->insert($row);
        }
    }

    private function syncAdminPermissions(): void
    {
        $userModel = new UserModel();
        $alex      = $userModel->where('username', 'alex')->first();

        if (! $alex) {
            return;
        }

        $permissionRows = $this->db->table('permissions')->get()->getResultArray();
        foreach ($permissionRows as $permission) {
            $exists = $this->db->table('user_permissions')
                ->where('user_id', $alex['id'])
                ->where('permission_id', $permission['id'])
                ->countAllResults();
            if (! $exists) {
                $this->db->table('user_permissions')->insert([
                    'user_id'       => $alex['id'],
                    'permission_id' => $permission['id'],
                ]);
            }
        }
    }

    private function ensureBasicData(): void
    {
        if ($this->db->table('areas_venta')->countAllResults() === 0) {
            $this->db->table('areas_venta')->insert([
                'nombre' => 'VENTAS GENERALES',
                'centrocosto' => 'CC-001',
            ]);
        }

        if ($this->db->table('actividades')->countAllResults() === 0) {
            $this->db->table('actividades')->insert([
                'codigo' => 'ACT-001',
                'actividad' => 'Servicio base',
                'precio' => 100.00,
                'activo' => 1,
            ]);
        }

        if ($this->db->table('clientes')->countAllResults() === 0) {
            $this->db->table('clientes')->insert([
                'nombre' => 'CLIENTE DEMO',
                'numero_contrato' => 'CT-001',
                'fecha_contrato' => date('Y-m-d'),
                'activo' => 1,
            ]);
        }

        if ($this->db->table('empresas')->countAllResults() === 0) {
            $this->db->table('empresas')->insert([
                'nombre' => 'EMPRESA DEMO',
                'codigo_reeup' => '0000',
                'codigo_nit' => '0000',
            ]);
        }
    }
}
