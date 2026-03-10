<?php

/**
 * public/index.php
 * * Il "Front Controller" dell'applicazione.
 * Tutte le richieste HTTP passano da qui grazie alla configurazione di Nginx.
 */

// 1. Visualizzazione errori (disabilitare in produzione)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Caricamento Autoloader di Composer
// Grazie a questo, le classi in src/ verranno trovate automaticamente
$autoloadPath = __DIR__ . '/../vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die("Errore: Esegui 'composer install' nel container PHP per generare l'autoloader.");
}

require_once $autoloadPath;

// 3. Inizializzazione del Router
use App\Core\Router;

$router = new Router();

// 4. Caricamento delle rotte definite in web.php
// La variabile $router sarà accessibile all'interno di web.php
$routesPath = __DIR__ . '/../routes/web.php';

if (!file_exists($routesPath)) {
    die("Errore: Il file delle rotte 'routes/web.php' non esiste.");
}

require_once $routesPath;

// 5. Risoluzione della richiesta
// Il router analizzerà l'URI e il metodo HTTP per chiamare il Controller@metodo corretto
try {
    $router->resolve();
} catch (\Exception $e) {
    http_response_code(500);
    echo "Errore del server: " . $e->getMessage();
}