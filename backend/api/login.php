<?php
/**
 * Endpoint: POST /api/login
 * Autentica al usuario usando Correo y Contraseña
 */

require_once '../bd.php';

// Permitir CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Solo permitir método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    enviarJSON([
        'success' => false,
        'error' => 'Método no permitido'
    ], 405);
}

// Obtener datos del body
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $input = $_POST;
}

// Validar campos requeridos
if (!isset($input['correo']) || !isset($input['contraseña'])) {
    enviarJSON([
        'success' => false,
        'error' => 'Correo y contraseña son requeridos'
    ], 400);
}

$correo = trim($input['correo']);
$contraseña = $input['contraseña'];

if (empty($correo) || empty($contraseña)) {
    enviarJSON([
        'success' => false,
        'error' => 'Correo y contraseña no pueden estar vacíos'
    ], 400);
}

try {
    $pdo = conectarBD();
    
    // Buscar usuario por correo
    $stmt = $pdo->prepare("
        SELECT Id_usuario, Nombre, Correo, Contraseña, Id_rol 
        FROM Usuarios 
        WHERE Correo = :correo
    ");
    $stmt->execute(['correo' => $correo]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        enviarJSON([
            'success' => false,
            'error' => 'Credenciales inválidas'
        ], 401);
    }
    
    // Verificar contraseña (asumiendo que está hasheada en la BD)
    // Si la contraseña está en texto plano, comparar directamente
    // Si está hasheada, usar password_verify()
    $contraseñaValida = false;
    
    // Intentar verificar con password_verify (si está hasheada)
    if (password_verify($contraseña, $usuario['Contraseña'])) {
        $contraseñaValida = true;
    } 
    // Si no funciona, comparar directamente (para desarrollo)
    elseif ($usuario['Contraseña'] === $contraseña) {
        $contraseñaValida = true;
    }
    
    if (!$contraseñaValida) {
        enviarJSON([
            'success' => false,
            'error' => 'Credenciales inválidas'
        ], 401);
    }
    
    // Generar token de sesión (simulado)
    // En producción, usar JWT real
    $token = base64_encode(json_encode([
        'Id_usuario' => $usuario['Id_usuario'],
        'Correo' => $usuario['Correo'],
        'Id_rol' => $usuario['Id_rol'],
        'timestamp' => time()
    ]));
    
    // Respuesta exitosa
    enviarJSON([
        'success' => true,
        'user' => [
            'Id_usuario' => (int)$usuario['Id_usuario'],
            'Nombre' => $usuario['Nombre'],
            'Id_rol' => (int)$usuario['Id_rol'],
            'token' => $token
        ]
    ], 200);
    
} catch (PDOException $e) {
    enviarJSON([
        'success' => false,
        'error' => 'Error en la base de datos',
        'message' => $e->getMessage()
    ], 500);
}
?>









