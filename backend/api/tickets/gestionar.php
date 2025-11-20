<?php
/**
 * Endpoint: POST /api/tickets/gestionar
 * Permite al técnico Aceptar o Finalizar un ticket
 * Requiere autenticación con token
 */

require_once '../../bd.php';

// Permitir CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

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

// Obtener headers
$headers = getallheaders();

// Validar token
$token = validarToken($headers);

// Obtener datos del body
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $input = $_POST;
}

// Validar campos requeridos
if (!isset($input['id_ticket']) || !isset($input['id_tecnico']) || !isset($input['accion'])) {
    enviarJSON([
        'success' => false,
        'error' => 'id_ticket, id_tecnico y accion son requeridos'
    ], 400);
}

$idTicket = (int)$input['id_ticket'];
$idTecnico = (int)$input['id_tecnico'];
$accion = strtolower(trim($input['accion']));

// Validar acción
if (!in_array($accion, ['aceptar', 'finalizar'])) {
    enviarJSON([
        'success' => false,
        'error' => 'Acción debe ser "aceptar" o "finalizar"'
    ], 400);
}

try {
    $pdo = conectarBD();
    
    // Verificar que el ticket existe
    $stmt = $pdo->prepare("SELECT Id_Ticket, Estado, Id_Tecnico FROM Tickets WHERE Id_Ticket = :id_ticket");
    $stmt->execute(['id_ticket' => $idTicket]);
    $ticket = $stmt->fetch();
    
    if (!$ticket) {
        enviarJSON([
            'success' => false,
            'error' => 'Ticket no encontrado'
        ], 404);
    }
    
    // Convertir Estado a boolean explícitamente (PostgreSQL puede devolver strings)
    $estado = $ticket['Estado'];
    if (is_string($estado)) {
        $estadoLower = strtolower(trim($estado));
        // Convertir strings comunes de PostgreSQL/boolean a boolean primitivo
        $estado = ($estadoLower === 'true' || $estadoLower === 't' || $estadoLower === '1' || $estadoLower === 'yes' || $estadoLower === 'on');
    } else {
        // Asegurar que sea boolean primitivo, no string
        $estado = (bool)$estado;
    }
    $ticket['Estado'] = $estado;
    
    // Verificar que el ticket está abierto
    if ($estado === true) {
        enviarJSON([
            'success' => false,
            'error' => 'El ticket ya está finalizado'
        ], 400);
    }
    
    if ($accion === 'aceptar') {
        // Verificar que el ticket no esté asignado a otro técnico
        if ($ticket['Id_Tecnico'] !== null && $ticket['Id_Tecnico'] != $idTecnico) {
            enviarJSON([
                'success' => false,
                'error' => 'El ticket ya está asignado a otro técnico'
            ], 400);
        }
        
        // Asignar ticket al técnico
        $stmt = $pdo->prepare("
            UPDATE Tickets 
            SET Id_Tecnico = :id_tecnico 
            WHERE Id_Ticket = :id_ticket AND Estado = FALSE
        ");
        $stmt->execute([
            'id_tecnico' => $idTecnico,
            'id_ticket' => $idTicket
        ]);
        
        enviarJSON([
            'success' => true,
            'message' => 'Ticket aceptado correctamente',
            'ticket' => [
                'Id_Ticket' => (int)$idTicket,
                'Id_Tecnico' => (int)$idTecnico,
                'Estado' => (bool)false // Boolean primitivo false garantizado
            ]
        ], 200);
        
    } elseif ($accion === 'finalizar') {
        // Verificar que el ticket está asignado a este técnico
        if ($ticket['Id_Tecnico'] != $idTecnico) {
            enviarJSON([
                'success' => false,
                'error' => 'Solo puedes finalizar tickets asignados a ti'
            ], 403);
        }
        
        // Finalizar ticket (Estado = TRUE)
        $stmt = $pdo->prepare("
            UPDATE Tickets 
            SET Estado = TRUE 
            WHERE Id_Ticket = :id_ticket AND Id_Tecnico = :id_tecnico
        ");
        $stmt->execute([
            'id_tecnico' => $idTecnico,
            'id_ticket' => $idTicket
        ]);
        
        enviarJSON([
            'success' => true,
            'message' => 'Ticket finalizado correctamente',
            'ticket' => [
                'Id_Ticket' => (int)$idTicket,
                'Id_Tecnico' => (int)$idTecnico,
                'Estado' => (bool)true // Boolean primitivo true garantizado
            ]
        ], 200);
    }
    
} catch (PDOException $e) {
    enviarJSON([
        'success' => false,
        'error' => 'Error en la base de datos',
        'message' => $e->getMessage()
    ], 500);
}
?>

