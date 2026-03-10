<?php

namespace App\Core;

class Router {
    private array $routes = [];

    public function get(string $path, string $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * QUESTA È LA FUNZIONE MAGICA
     * Risolve una classe e tutte le sue dipendenze ricorsivamente
     */
    private function resolveClass(string $className) 
    {
        $reflectionClass = new \ReflectionClass($className);
        $constructor = $reflectionClass->getConstructor();

        // Se la classe non ha un costruttore, la creiamo e basta
        if (!$constructor) {
            return new $className();
        }

        $parameters = $constructor->getParameters();
        $dependencies = [];

        foreach ($parameters as $parameter) {
            $type = $parameter->getType();
            
            if ($type && !$type->isBuiltin()) {
                // RICORSIONE: Se il parametro è una classe, 
                // chiamiamo di nuovo resolveClass per quella dipendenza
                $dependencies[] = $this->resolveClass($type->getName());
            }
        }

        // Crea l'istanza con le dipendenze appena risolte
        return $reflectionClass->newInstanceArgs($dependencies);
    }

    public function resolve(): void 
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo "404 - Not Found";
            return;
        }

        [$controllerName, $methodName] = explode('@', $handler);
        $controllerClass = "App\\Controllers\\" . $controllerName;

        if (class_exists($controllerClass)) {
            // USIAMO LA FUNZIONE RICORSIVA PER CREARE IL CONTROLLER
            $controller = $this->resolveClass($controllerClass);

            if (method_exists($controller, $methodName)) {
                // Ricordati l'echo se il controller ora fa 'return'
                echo $controller->$methodName();
                return;
            }
        }

        echo "Errore: Impossibile trovare il controller o il metodo.";
    }
}