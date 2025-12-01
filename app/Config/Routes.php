<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =======================================================================
// RUTAS PÚBLICAS (Accesibles sin iniciar sesión)
// =======================================================================

// Página de inicio (Formulario de Login)
$routes->get('/', 'Home::index');

// Procesar Login
$routes->post('user/login', 'User::login');

// Cerrar Sesión
$routes->get('user/logout', 'User::logout');

// Registro de Nuevos Usuarios
$routes->get('user/create', 'User::create'); // Mostrar formulario
$routes->post('user/store', 'User::store');  // Procesar guardado


// =======================================================================
// RUTAS DEL USUARIO (Requieren iniciar sesión)
// =======================================================================
// (La protección de sesión se maneja dentro de los controladores)

// Dashboard Principal
$routes->get('dashboard', 'Home::dashboard');

// Galería de Imágenes
$routes->get('gallery', 'ImageController::index');
$routes->post('gallery/upload', 'ImageController::upload');
$routes->get('gallery/delete/(:num)', 'ImageController::delete/$1');

// Exportación de la Galería
$routes->get('gallery/exportExcel', 'ImageController::exportExcel');
$routes->get('gallery/exportPdf', 'ImageController::exportPdf');


// =======================================================================
// RUTAS OCULTAS/REDIRIGIDAS (Para que el usuario normal no las vea)
// =======================================================================

// Si un usuario normal intenta acceder a la gestión de usuarios, va a la galería
$routes->get('user', function(){ return redirect()->to('/gallery'); });
$routes->get('user/edit/(:num)', function(){ return redirect()->to('/gallery'); });
$routes->post('user/update/(:num)', function(){ return redirect()->to('/gallery'); });
$routes->get('user/delete/(:num)', function(){ return redirect()->to('/gallery'); });

// Lo mismo para las publicaciones
$routes->get('publication', function(){ return redirect()->to('/gallery'); });
$routes->post('publication/add', function(){ return redirect()->to('/gallery'); });
$routes->get('publication/edit/(:num)', function(){ return redirect()->to('/gallery'); });
$routes->post('publication/edit/(:num)', function(){ return redirect()->to('/gallery'); });
$routes->get('publication/delete/(:num)', function(){ return redirect()->to('/gallery'); });


// =======================================================================
// RUTAS DEL ADMINISTRADOR (Protegidas por Filtro)
// =======================================================================

$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('/', 'AdminController::index'); // Panel principal (/admin)
    $routes->get('delete/(:num)', 'AdminController::deleteUser/$1'); // Borrar usuario
});

