<?php
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode([]);
    exit;
}

include_once __DIR__ . '/includes/conecta.php';

try {
    $stmt = $conexion->query("
        SELECT id, cliente_nombre, cliente_telefono, servicio, fecha, hora, estado, solicitud_cliente, tipo_solicitud 
        FROM tb_citas 
        WHERE solicitud_cliente IS NOT NULL AND solicitud_cliente != '' 
        ORDER BY fecha ASC, hora ASC
    ");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    echo json_encode([]);
}