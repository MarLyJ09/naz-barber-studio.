<?php
header('Content-Type: application/json');
include_once __DIR__ . '/includes/conecta.php';

$fecha = $_GET['fecha'] ?? '';

if (empty($fecha)) {
    echo json_encode([]);
    exit;
}

try {
    $stmtBloq = $conexion->prepare("SELECT motivo FROM tb_dias_bloqueados WHERE fecha = :fecha");
    $stmtBloq->execute([':fecha' => $fecha]);
    $diaBloqueado = $stmtBloq->fetch(PDO::FETCH_ASSOC);

    if ($diaBloqueado) {
        echo json_encode([
            [
                'id'       => 0,
                'hora'     => 'DIA_BLOQUEADO',
                'servicio' => '',
                'motivo'   => $diaBloqueado['motivo']
            ]
        ]);
        exit;
    }

    $stmt = $conexion->prepare("SELECT id, hora, servicio FROM tb_citas WHERE fecha = :fecha AND estado != 'Cancelada'");
    $stmt->execute([':fecha' => $fecha]);
    $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($citas);
} catch (PDOException $e) {
    echo json_encode([]);
}