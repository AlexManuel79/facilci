# FACIL_CI (CodeIgniter 4)

Réplica funcional del sistema FACIL migrada desde Django a PHP + CodeIgniter 4.

## Stack

- PHP 8.2 (XAMPP)
- CodeIgniter 4.7
- SQLite
- DOMPDF para PDFs

## Ubicación

`C:\Users\alexm\Documents\TRABAJO\FACIL_CI`

## Módulos implementados

- Autenticación y sesión
- Permisos por módulo (clientes, actividades, planes, ofertas, facturas)
- Dashboard con indicadores y API de tabla por mes
- Clientes (CRUD + subida de contrato PDF)
- Actividades (CRUD)
- Planes (CRUD + filtros)
- Ofertas (CRUD + items + PDF + facturar)
- Facturas (CRUD + items + PDF + exportación `.obl`)

## Datos iniciales

Seeder `InitialSeeder` crea:

- Usuario admin:
  - Usuario: `alex`
  - Contraseña: `s3cr3t4`
- Permisos base
- Estados de factura
- Datos demo mínimos si no hay datos heredados

## Migración de datos heredados

El seeder intenta importar automáticamente desde:

`C:\Users\alexm\Documents\TRABAJO\FACIL1\db.sqlite3`

Si las tablas existen y contienen datos, los incorpora al esquema de FACIL_CI.

## Comandos

Instalar dependencias:

```powershell
& 'C:\xampp\php\php.exe' .\composer.phar install -n
```

Migrar BD:

```powershell
& 'C:\xampp\php\php.exe' spark migrate -n App
```

Sembrar datos:

```powershell
& 'C:\xampp\php\php.exe' spark db:seed InitialSeeder
```

Ejecutar servidor:

```powershell
& 'C:\xampp\php\php.exe' spark serve --host 127.0.0.1 --port 8081
```

URL:

`http://127.0.0.1:8081`

## Notas

- La base SQLite de CI está en: `FACIL_CI\facil_ci.sqlite`
- Subidas de contratos en: `FACIL_CI\public\uploads\contratos`
