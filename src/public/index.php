<?php
// FRONT CONTROLLER: todas las peticiones entran por aquí.
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/ApiResponse.php';
require_once __DIR__ . '/../app/models/Libro.php';
require_once __DIR__ . '/../app/data/CsvDataHandler.php';
require_once __DIR__ . '/../app/controllers/LibroController.php';

// 1. Qué se pide: método HTTP y ruta (sin query string ni barra final)
$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/') ?: '/';           // '/libros/' y '/libros' se tratan igual

// 2. Tabla de rutas de la API
$router = new Router();
$router->add('GET',    '/libros',      [LibroController::class, 'index']);
$router->add('GET',    '/libros/{id}', [LibroController::class, 'show']);
$router->add('POST',   '/libros',      [LibroController::class, 'store']);
$router->add('PUT',    '/libros/{id}', [LibroController::class, 'update']);
$router->add('DELETE', '/libros/{id}', [LibroController::class, 'destroy']);

// 3. Buscar la ruta; si no existe → 404
$match = $router->match($method, $uri);
if ($match === null) {
    ApiResponse::error(404, "Ruta no encontrada: $method $uri");
    exit;
}

// 4. Instanciar el controlador y llamar al método con los parámetros de la URL
[$class, $action] = $match['handler'];
$controller = new $class();
$controller->$action(...array_values($match['params']));
