<?php
/**
 * Punto de Entrada Principal - Router
 * 
 * Este archivo actúa como el SERVIDOR que recibe todas las peticiones HTTP del CLIENTE.
 * 
 * Flujo Cliente-Servidor:
 * 1. CLIENTE (navegador) → Envía petición HTTP a este archivo
 * 2. SERVIDOR (este archivo) → Interpreta la URL y delega al controlador apropiado
 * 3. CONTROLADOR → Procesa la petición, accede al MODELO
 * 4. MODELO → Consulta/actualiza la base de datos
 * 5. CONTROLADOR → Genera respuesta HTML usando la VISTA
 * 6. SERVIDOR → Envía respuesta HTML al CLIENTE
 * 7. CLIENTE → Renderiza la respuesta en el navegador
 */

// Configuración de rutas base
define('BASE_PATH', dirname(__DIR__));

// SEGURIDAD: cabeceras HTTP que el SERVIDOR envía al CLIENTE
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

// SEGURIDAD: sesión con cookie HttpOnly y SameSite (necesaria para el token CSRF)
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();
define('PUBLIC_PATH', __DIR__);

// Autocarga de clases
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/models/' . $class . '.php',
        BASE_PATH . '/controllers/' . $class . '.php',
        BASE_PATH . '/config/' . $class . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            break;
        }
    }
});

// SERVIDOR: Obtiene parámetros de la petición HTTP del CLIENTE
$controllerName = $_GET['controller'] ?? 'member';
$action = $_GET['action'] ?? 'index';

// SERVIDOR: Mapea nombres de controladores a clases
$controllers = [
    'member' => 'MemberController',
    'class' => 'ClassController',
    'payment' => 'PaymentController',
    // Módulos nuevos
    'service' => 'ServiceController',
    'locker' => 'LockerController',
    'routine' => 'RoutineController',
    'diet' => 'DietController',
    'access' => 'AccessController',
    'product' => 'ProductController'
];

// SERVIDOR: Valida que el controlador existe
if (!is_string($controllerName) || !isset($controllers[$controllerName])) {
    http_response_code(404);
    die('Controlador no encontrado');
}

// SEGURIDAD: el nombre de la acción solo puede tener letras
if (!is_string($action) || !preg_match('/^[a-zA-Z]+$/', $action)) {
    http_response_code(400);
    die('Acción no válida');
}

$controllerClass = $controllers[$controllerName];

// SERVIDOR: Valida que la clase del controlador existe
if (!class_exists($controllerClass)) {
    die('Clase del controlador no encontrada: ' . $controllerClass);
}

// SERVIDOR: Crea instancia del controlador y ejecuta la acción
try {
    $controller = new $controllerClass();
    
    // SERVIDOR: Valida que el método existe y es público
    if (!is_callable([$controller, $action])) {
        http_response_code(404);
        die('Acción no encontrada: ' . htmlspecialchars($action));
    }
    
    // SERVIDOR: Ejecuta la acción del controlador
    // La acción puede:
    // - Acceder a modelos (base de datos)
    // - Generar vistas (HTML para el CLIENTE)
    // - Redirigir al CLIENTE a otra página
    $controller->$action();
    
} catch (Throwable $e) {
    // SERVIDOR: Maneja errores y envía respuesta al CLIENTE
    // SEGURIDAD: el detalle se registra en el log, no se muestra al CLIENTE
    error_log('Error del servidor: ' . $e->getMessage());
    http_response_code(500);
    die('Error del servidor. Intente nuevamente.');
}

