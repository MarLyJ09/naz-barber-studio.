<?php
session_start();
if (empty($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

include_once __DIR__ . '/includes/conecta.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fecha_bloqueo'])) {
    $fecha = $_POST['fecha_bloqueo'];
    $motivo = trim($_POST['motivo_bloqueo']) !== '' ? trim($_POST['motivo_bloqueo']) : 'Día cerrado por administración';

    try {
        $sql = "INSERT IGNORE INTO tb_dias_bloqueados (fecha, motivo) VALUES (:fecha, :motivo)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':fecha'  => $fecha,
            ':motivo' => $motivo
        ]);

        $avisoDia = "❌ Cita cancelada automáticamente debido a cierre del estudio el día {$fecha} ({$motivo}).";
        $stmtClientes = $conexion->prepare("
SELECT cliente_nombre,
       correo_cliente
FROM tb_citas
WHERE fecha = :fecha
AND estado != 'Completada'
");

$stmtClientes->execute([
    ':fecha' => $fecha
]);

$clientes = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);
        $sqlCitas = "UPDATE tb_citas SET estado = 'Cancelada', aviso_cliente = :aviso WHERE fecha = :fecha AND estado != 'Completada'";
        require_once __DIR__ . '/includes/enviar_correo.php';

foreach ($clientes as $cliente) {

    $mensajeCorreo = "
    <h2>❌ Cita Cancelada</h2>

    <p>
    La barbería estará cerrada el día $fecha.
    </p>

    <p>
    Motivo: $motivo
    </p>

    <p>
    Tu cita fue cancelada automáticamente.
    </p>
    ";

    enviarCorreoCliente(
        $cliente['correo_cliente'],
        $cliente['cliente_nombre'],
        'Cancelación por cierre de agenda',
        $mensajeCorreo
    );
}
        $stmtCitas = $conexion->prepare($sqlCitas);
        $stmtCitas->execute([
            ':aviso' => $avisoDia,
            ':fecha' => $fecha
        ]);

        header("Location: admin.php?status=day_blocked");
        exit;
    } catch (PDOException $e) {
        die("Error al bloquear el día: " . $e->getMessage());
    }
}

if (isset($_GET['desbloquear_id'])) {
    $id = $_GET['desbloquear_id'];
    try {
        $stmt = $conexion->prepare("DELETE FROM tb_dias_bloqueados WHERE id = :id");
        $stmt->execute([':id' => $id]);

        header("Location: admin.php?status=day_unblocked");
        exit;
    } catch (PDOException $e) {
        die("Error al desbloquear el día: " . $e->getMessage());
    }
}

header("Location: admin.php");
exit;