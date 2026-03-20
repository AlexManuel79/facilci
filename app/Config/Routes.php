<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');
$routes->post('/logout', 'AuthController::logout');

$routes->get('/', 'DashboardController::index', ['filter' => 'permission:facturas.view_factura', 'as' => 'dashboard']);
$routes->get('/api/tabla-areas-por-mes', 'DashboardController::tablaAreasPorMes', ['filter' => 'permission:facturas.view_factura']);

// Clientes
$routes->get('/clientes', 'ClientesController::index', ['filter' => 'permission:clientes.view_cliente']);
$routes->match(['get', 'post'], '/clientes/create', 'ClientesController::create', ['filter' => 'permission:clientes.add_cliente']);
$routes->match(['get', 'post'], '/clientes/(:num)/edit', 'ClientesController::edit/$1', ['filter' => 'permission:clientes.change_cliente']);
$routes->get('/clientes/(:num)', 'ClientesController::show/$1', ['filter' => 'permission:clientes.view_cliente']);

// Actividades
$routes->get('/actividades', 'ActividadesController::index', ['filter' => 'permission:actividades.view_actividad']);
$routes->match(['get', 'post'], '/actividades/create', 'ActividadesController::create', ['filter' => 'permission:actividades.add_actividad']);
$routes->match(['get', 'post'], '/actividades/(:num)/edit', 'ActividadesController::edit/$1', ['filter' => 'permission:actividades.change_actividad']);

// Planes
$routes->get('/planes', 'PlanesController::index', ['filter' => 'permission:planes.view_plan']);
$routes->match(['get', 'post'], '/planes/create', 'PlanesController::create', ['filter' => 'permission:planes.add_plan']);
$routes->match(['get', 'post'], '/planes/(:num)/edit', 'PlanesController::edit/$1', ['filter' => 'permission:planes.change_plan']);

// Ofertas
$routes->get('/ofertas', 'OfertasController::index', ['filter' => 'permission:ofertas.view_oferta']);
$routes->match(['get', 'post'], '/ofertas/create', 'OfertasController::create', ['filter' => 'permission:ofertas.add_oferta']);
$routes->match(['get', 'post'], '/ofertas/(:num)/edit', 'OfertasController::edit/$1', ['filter' => 'permission:ofertas.change_oferta']);
$routes->get('/ofertas/(:num)', 'OfertasController::show/$1', ['filter' => 'permission:ofertas.view_oferta']);
$routes->get('/ofertas/(:num)/pdf', 'OfertasController::pdf/$1', ['filter' => 'permission:ofertas.view_oferta']);
$routes->post('/ofertas/(:num)/facturar', 'OfertasController::facturar/$1', ['filter' => 'permission:facturas.add_factura']);

// Facturas
$routes->get('/facturas', 'FacturasController::index', ['filter' => 'permission:facturas.view_factura']);
$routes->match(['get', 'post'], '/facturas/create', 'FacturasController::create', ['filter' => 'permission:facturas.add_factura']);
$routes->match(['get', 'post'], '/facturas/(:num)/edit', 'FacturasController::edit/$1', ['filter' => 'permission:facturas.change_factura']);
$routes->get('/facturas/(:num)', 'FacturasController::show/$1', ['filter' => 'permission:facturas.view_factura']);
$routes->get('/facturas/(:num)/pdf', 'FacturasController::pdf/$1', ['filter' => 'permission:facturas.view_factura']);
$routes->get('/facturas/(:num)/export-obl', 'FacturasController::exportObl/$1', ['filter' => 'permission:facturas.view_factura']);
