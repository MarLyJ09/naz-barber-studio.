<?php
session_start();

if (empty($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

include_once __DIR__ . '/includes/conecta.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'] ?? '';
    $nombre   = $_POST['cliente_nombre'] ?? '';
    $telefono = $_POST['cliente_telefono'] ?? '';
    $servicio = $_POST['servicio'] ?? '';
    $fecha    = $_POST['fecha'] ?? '';
    $hora     = $_POST['hora'] ?? '';
    $estado   = $_POST['estado'] ?? 'Pendiente';

    if (!empty($id) && !empty($nombre) && !empty($telefono) && !empty($servicio) && !empty($fecha) && !empty($hora)) {
        try {
            $horaCorta = substr($hora, 0, 5);
            if ($estado === 'Confirmada') {
                $aviso = "✅ ¡Tu cita fue CONFIRMADA! Te esperamos el {$fecha} a las {$horaCorta} hrs para {$servicio}.";
            } elseif ($estado === 'Completada') {
                $aviso = "💈 Servicio completado. ¡Gracias por visitar Naz Barber Studio!";
            } else {
                $aviso = "✏️ Tu cita fue MODIFICADA por administración: Nueva fecha {$fecha} a las {$horaCorta} hrs ({$servicio}).";
            }

            $sql = "UPDATE tb_citas 
            require_once __DIR__ . '/includes/enviar_correo.php';

$stmtCorreo = $conexion->prepare("
SELECT correo_cliente
FROM tb_citas
WHERE id = :id
");

$stmtCorreo->execute([
    ':id' => $id
]);

$clienteCorreo = $stmtCorreo->fetch(PDO::FETCH_ASSOC);

if ($clienteCorreo) {

    $mensajeCorreo = "
    <h2>✏️ Actualización de cita</h2>

    <p>$aviso</p>

    <p>
    Servicio: $servicio <br>
    Fecha: $fecha <br>
    Hora: $hora
    </p>
    ";

    enviarCorreoCliente(
        $clienteCorreo['correo_cliente'],
        $nombre,
        'Actualización de cita - Naz Barber Studio',
        $mensajeCorreo
    );
}
                    SET cliente_nombre = :nombre, 
                        cliente_telefono = :telefono, 
                        servicio = :servicio, 
                        fecha = :fecha, 
                        hora = :hora, 
                        estado = :estado,
                        aviso_cliente = :aviso
                    WHERE id = :id";

            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nombre'   => $nombre,
                ':telefono' => $telefono,
                ':servicio' => $servicio,
                ':fecha'    => $fecha,
                ':hora'     => $hora,
                ':estado'   => $estado,
                ':aviso'    => $aviso,
                ':id'       => $id
            ]);

            header("Location: admin.php?status=updated");
            exit;
        } catch (PDOException $e) {
            die("Error al actualizar la cita: " . $e->getMessage());
        }
    } else {
        header("Location: admin.php?status=error");
        exit;
    }
}