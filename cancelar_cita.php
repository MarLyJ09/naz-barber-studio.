<?php
session_start();
if (empty($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'includes/conecta.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $aviso = "❌ Tu cita fue CANCELADA por administración. Por favor agenda un nuevo horario disponible.";
$stmtCliente = $conexion->prepare("
SELECT cliente_nombre,
       correo_cliente
FROM tb_citas
WHERE id = :id
");

$stmtCliente->execute([
    ':id' => $id
]);

$cliente = $stmtCliente->fetch(PDO::FETCH_ASSOC);
    $sql = "UPDATE tb_citas SET estado = 'Cancelada', aviso_cliente = :aviso WHERE id = :id";
    require_once __DIR__ . '/includes/enviar_correo.php';

if ($cliente) {

    $mensajeCorreo = "
    <h2>❌ Cita Cancelada</h2>

    <p>
    Hola {$cliente['cliente_nombre']}
    </p>

    <p>
    Tu cita fue cancelada por administración.
    </p>

    <p>
    Puedes ingresar nuevamente al sistema para agendar otro horario.
    </p>
    ";

    enviarCorreoCliente(
        $cliente['correo_cliente'],
        $cliente['cliente_nombre'],
        'Cita cancelada - Naz Barber Studio',
        $mensajeCorreo
    );
}
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':aviso' => $aviso,
        ':id'    => $id
    ]);

    header('Location: admin.php?status=cancelled');
    exit;
}

header('Location: admin.php');
exit;