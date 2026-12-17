<?php
// Guarda la tabla de rutas y decide qué controlador/método atiende cada petición.
class Router
{
    private array $routes = [];

    // Registra una ruta. Ej.: add('GET', '/libros/{id}', [LibroController::class, 'show'])
    public function add(string $method, string $path, array $handler): void
    {
        // Convierte '/libros/{id}' en la regex '#^/libros/(?P<id>[^/]+)$#'
        // (?P<id>...) es un "grupo con nombre": así recuperamos el parámetro por su nombre.
        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path);

        $this->routes[] = [
            'method'  => $method,
            'pattern' => '#^' . $regex . '$#',   // ^ y $: la URL tiene que coincidir entera
            'handler' => $handler,
        ];
    }

    // Busca la ruta que coincide con el método y la URL.
    // Devuelve ['handler' => [...], 'params' => ['id' => '3']] o null si no hay ninguna.
    public function match(string $method, string $uri): ?array
    {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                // preg_match devuelve también claves numéricas; nos quedamos solo con las de nombre
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return ['handler' => $route['handler'], 'params' => $params];
            }
        }
        return null;   // ninguna ruta coincide → el Front Controller responderá 404
    }
}
