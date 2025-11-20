<?php
/**
 * Endpoint: GET /api/tickets/tecnico
 * Obtiene la lista de tickets abiertos (Estado=FALSE)
 * Requiere autenticación con token
 */

require_once '../../bd.php';

// Permitir CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

// Manejar preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Solo permitir método GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    enviarJSON([
        'success' => false,
        'error' => 'Método no permitido'
    ], 405);
}

// Obtener headers
$headers = getallheaders();

// Validar token
$token = validarToken($headers);

try {
    $pdo = conectarBD();
    
    // Obtener tickets abiertos (Estado = FALSE)
    // Incluir información del creador
    $stmt = $pdo->prepare("
        SELECT 
            t.Id_Ticket,
            t.Titulo,
            t.Descripcion,
            t.Prioridad,
            t.Id_Tecnico,
            t.Estado,
            t.Fecha_Creacion,
            u.Nombre as CreadorNombre,
            u.Id_usuario as CreadorId
        FROM Tickets t
        LEFT JOIN Usuarios u ON t.Id_Creador = u.Id_usuario
        WHERE t.Estado = FALSE
        ORDER BY 
            CASE t.Prioridad
                WHEN 'Alta' THEN 1
                WHEN 'Media' THEN 2
                WHEN 'Baja' THEN 3
                ELSE 4
            END,
            t.Fecha_Creacion DESC
    ");
    
    $stmt->execute();
    $tickets = $stmt->fetchAll();
    
    // Formatear respuesta
    $ticketsFormateados = array_map(function($ticket) {
        // Convertir Estado a boolean explícitamente
        // PostgreSQL puede devolver booleanos como strings "t"/"f" o "true"/"false"
        $estado = $ticket['Estado'];
        if (is_string($estado)) {
            $estadoLower = strtolower(trim($estado));
            // Convertir strings comunes de PostgreSQL/boolean a boolean primitivo
            $estado = ($estadoLower === 'true' || $estadoLower === 't' || $estadoLower === '1' || $estadoLower === 'yes' || $estadoLower === 'on');
        } else {
            // Asegurar que sea boolean primitivo, no string
            $estado = (bool)$estado;
        }
        
        // Asegurar que el Id_Tecnico sea null o int
        $idTecnico = null;
        if ($ticket['Id_Tecnico'] !== null && $ticket['Id_Tecnico'] !== '') {
            $idTecnico = (int)$ticket['Id_Tecnico'];
        }
        
        return [
            'Id_Ticket' => (int)$ticket['Id_Ticket'],
            'Titulo' => (string)$ticket['Titulo'],
            'Descripcion' => $ticket['Descripcion'] ? (string)$ticket['Descripcion'] : '',
            'Id_Tecnico' => $idTecnico,
            'CreadorNombre' => $ticket['CreadorNombre'] ? (string)$ticket['CreadorNombre'] : 'Usuario desconocido',
            'Prioridad' => $ticket['Prioridad'] ? (string)$ticket['Prioridad'] : 'Media',
            'Estado' => $estado, // Boolean primitivo garantizado (true o false, nunca string)
            'Fecha_Creacion' => $ticket['Fecha_Creacion'] ?? null
        ];
    }, $tickets);
    
    enviarJSON($ticketsFormateados, 200);
    
} catch (PDOException $e) {
    enviarJSON([
        'success' => false,
        'error' => 'Error en la base de datos',
        'message' => $e->getMessage()
    ], 500);
}
?>

