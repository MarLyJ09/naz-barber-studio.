<?php
header('Content-Type: application/json');
include_once __DIR__ . '/includes/conecta.php';

$telefono = preg_replace('/[^0-9]/', '', $_GET['telefono'] ?? '');

if (strlen($telefono) < 7) {
    echo json_encode(['ok' => false, 'mensaje' => 'Ingresa un número de teléfono válido.']);
    exit;
}

try {
    $stmt = $conexion->prepare("
        SELECT id, cliente_nombre, servicio, fecha, hora, estado, aviso_cliente, fecha_actualizacion 
        FROM tb_citas 
        WHERE cliente_telefono LIKE :tel 
        ORDER BY fecha DESC, hora DESC
    ");
    $stmt->execute([':tel' => '%' . $telefono . '%']);
    $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($citas)) {
        echo json_encode(['ok' => false, 'mensaje' => 'No se encontraron citas con ese número de teléfono.']);
    } else {
        echo json_encode(['ok' => true, 'citas' => $citas]);
    }
} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'mensaje' => 'Error al consultar la base de datos.']);
}