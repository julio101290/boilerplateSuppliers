<?php

$routes->group('admin', function ($routes) {

    // =========================================================================
    // CATÁLOGO DE PROVEEDORES (COMPRAS)
    // =========================================================================
    $routes->group('proveedores', [
        'namespace' => 'julio101290\boilerplatesuppliers\Controllers',
        'filter' => 'permission:proveedores-permission',
            ], static function ($routes) {
                // Listado / DataTable (Ver)
                $routes->get('', 'ProveedoresController::index');

                // Consulta de ficha individual (Ver / Editar)
                $routes->post('getProveedores', 'ProveedoresController::getProveedores');

                // Guardar (valida proveedores-create o proveedores-update en el controlador)
                $routes->post('save', 'ProveedoresController::save');

                // Eliminación lógica (valida proveedores-delete en el controlador)
                $routes->delete('(:num)', 'ProveedoresController::delete/$1');

                // Historial de modificaciones (valida proveedores-log en el controlador)
                $routes->get('getLog/(:num)', 'ProveedoresController::getLog/$1');
            });

    // Buscador Select2 reutilizable desde Requisiciones, Cotizaciones y Órdenes de Compra
    // (fuera del filtro de proveedores-permission para que compradores sin acceso al CRUD puedan buscar)
    $routes->post(
            'proveedores/getProveedoresAjax',
            'ProveedoresController::getProveedoresAjax',
            [
                'filter' => 'login',
                'namespace' => 'julio101290\boilerplatesuppliers\Controllers',
            ]
    );
});
