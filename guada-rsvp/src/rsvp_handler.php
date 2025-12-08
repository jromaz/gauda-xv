<?php
// src/rsvp_handler.php
// Handles RSVP form submissions for XV años invitation

require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    // Get and validate input data
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $saludo = isset($_POST['saludo']) ? trim($_POST['saludo']) : null;
    $acompanantes = isset($_POST['acompanantes']) ? intval($_POST['acompanantes']) : 0;
    $detalles = isset($_POST['detalles']) ? trim($_POST['detalles']) : null;
    
    // Validation
    $errors = [];
    
    if (empty($nombre)) {
        $errors[] = 'El nombre es requerido';
    }
    
    if (strlen($nombre) > 150) {
        $errors[] = 'El nombre no puede exceder 150 caracteres';
    }
    
    if ($acompanantes < 0) {
        $errors[] = 'El número de acompañantes no puede ser negativo';
    }
    
    if ($acompanantes > 10) {
        $errors[] = 'El número máximo de acompañantes es 10';
    }
    
    // If validation errors, return them
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $errors
        ]);
        exit;
    }
    
    // Connect to database
    $pdo = connect();
    
    // Prepare and execute insert statement
    $stmt = $pdo->prepare(
        'INSERT INTO asistentes (nombre, saludo, acompanantes, detalles) 
         VALUES (:nombre, :saludo, :acompanantes, :detalles)'
    );
    
    $stmt->execute([
        ':nombre' => $nombre,
        ':saludo' => $saludo,
        ':acompanantes' => $acompanantes,
        ':detalles' => $detalles
    ]);
    
    // Success response
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => '¡Gracias por confirmar tu asistencia! Nos vemos el 18 de diciembre.',
        'id' => $pdo->lastInsertId()
    ]);
    
} catch (PDOException $e) {
    // Database error
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al procesar tu confirmación. Por favor intenta nuevamente.',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    // General error
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ocurrió un error inesperado. Por favor intenta nuevamente.',
        'error' => $e->getMessage()
    ]);
}
?>