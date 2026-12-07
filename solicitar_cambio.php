<?php
header('Content-Type: application/json');
include_once __DIR__ . '/includes/conecta.php';

$input = json_decode(file_get_contents('php://input'), true);

$id          = $input['id'] ?? '';
$tipo        = $input['tipo'] ?? '';
$mensaje     = trim($input['mensaje'] ?? '');
$nueva_fecha = trim($input['nueva_fecha'] ?? '');
$nueva_hora  = trim($input['nueva_hora'] ?? '');

if (empty($id) || empty($tipo)) {
    echo json_encode(['ok' => false, 'mensaje' => 'Datos de solicitud incompletos.']);
    exit;
}

if ($tipo === 'Modificación') {
    if (empty($nueva_fecha) || empty($nueva_hora)) {
        echo json_encode(['ok' => false, 'mensaje' => 'Por favor selecciona la nueva fecha y el horario disponible que deseas.']);
        exit;
    }
    $horaCorta = substr($nueva_hora, 0, 5);
    $detalle = "Solicita cambiar al {$nueva_fecha} a las {$horaCorta} hrs.";
    if ($mensaje !== '') {
        $detalle .= " Comentario: {$mensaje}";
    }
} else {
    if ($mensaje === '') {
        echo json_encode(['ok' => false, 'mensaje' => 'Por favor escribe el motivo de tu cancelación.']);
        exit;
    }
    $detalle = $mensaje;
}

try {
    $stmt = $conexion->prepare("
        UPDATE tb_citas 
        SET tipo_solicitud = :tipo, 
            solicitud_cliente = :mensaje 
        WHERE id = :id
    ");
    $stmt->execute([
        ':tipo'    => $tipo,
        ':mensaje' => $detalle,
        ':id'      => $id
    ]);

    echo json_encode([
        'ok'      => true, 
        'mensaje' => 'Tu solicitud fue enviada a administración. Recibirás una notificación aquí mismo cuando sea atendida.'
    ]);
} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'mensaje' => 'Error al enviar la solicitud.']);
}