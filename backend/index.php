<?php
/**
 * Archivo índice del backend
 * Redirige las peticiones a los endpoints correspondientes
 */

// Permitir CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

// Manejar preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Obtener la ruta solicitada
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remover query string
$request_uri = strtok($request_uri, '?');

// Obtener la ruta relativa
$path = str_replace(dirname($script_name), '', $request_uri);
$path = trim($path, '/');

// Si la ruta está vacía, mostrar información
if (empty($path) || $path === 'index.php') {
    header('Content-Type: application/json');
    echo json_encode([
        'message' => 'Shadow Ticket Support API',
        'version' => '1.0.0',
        'endpoints' => [
            'POST /api/login.php' => 'Autenticación de usuario',
            'GET /api/tickets/tecnico.php' => 'Listar tickets abiertos',
            'POST /api/tickets/gestionar.php' => 'Gestionar tickets (aceptar/finalizar)',
        ]
    ]);
    exit;
}

// Si la ruta comienza con 'api/', intentar cargar el archivo correspondiente
if (strpos($path, 'api/') === 0) {
    $file_path = __DIR__ . '/' . $path;
    
    // Verificar que el archivo existe y es seguro
    if (file_exists($file_path) && is_file($file_path)) {
        require_once $file_path;
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'Endpoint no encontrado'
        ]);
    }
} else {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => 'Ruta no válida'
    ]);
}
?>









