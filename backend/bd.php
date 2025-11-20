<?php
/**
 * Archivo de conexión a la base de datos PostgreSQL
 * Shadow Ticket Support - Backend API
 */

function conectarBD() {
    // Credenciales de PostgreSQL en Render
    $host = 'dpg-d4evo8i4d50c73e4emlg-a.oregon-postgres.render.com';
    $port = '5432';
    $dbname = 'shadowticketsupport_jqr2';
    $user = 'ivan';
    $password = 'lRQPy6PBPUaXTQOHpTqe5ZvbEkLKYGqS';
    
    // Construir la cadena de conexión
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    
    try {
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        // Configurar para devolver booleanos como booleanos, no strings
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Error de conexión a la base de datos',
            'message' => $e->getMessage()
        ]);
        exit;
    }
}

/**
 * Función auxiliar para enviar respuestas JSON
 */
function enviarJSON($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    // JSON_UNESCAPED_UNICODE: mantiene caracteres Unicode sin escapar
    // JSON_NUMERIC_CHECK: convierte strings numéricos a números
    // JSON_PARTIAL_OUTPUT_ON_ERROR: permite salida parcial en caso de error
    // Los booleanos se codifican automáticamente como true/false (no strings)
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK | JSON_PARTIAL_OUTPUT_ON_ERROR);
    exit;
}

/**
 * Función para validar token de autenticación
 */
function validarToken($headers) {
    $token = null;
    
    // Buscar token en headers
    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        }
    } elseif (isset($headers['authorization'])) {
        $authHeader = $headers['authorization'];
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        }
    }
    
    if (!$token) {
        enviarJSON([
            'success' => false,
            'error' => 'Token de autenticación requerido'
        ], 401);
    }
    
    return $token;
}

/**
 * Función para obtener el usuario desde el token
 */
function obtenerUsuarioDesdeToken($token) {
    // En una implementación real, aquí se validaría el JWT
    // Por ahora, simulamos la validación del token
    // En producción, deberías usar JWT real con verificación de firma
    
    $pdo = conectarBD();
    
    // Simulación: buscar usuario por token (en producción usar JWT)
    // Por ahora, asumimos que el token contiene el ID del usuario
    // Esto es solo para desarrollo - en producción usar JWT real
    
    return $token; // Retornamos el token como referencia
}
?>

