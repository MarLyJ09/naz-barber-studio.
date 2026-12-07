<?php

include_once __DIR__ . '/includes/conecta.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre   = $_POST['cliente_nombre'] ?? '';
    $telefono = $_POST['cliente_telefono'] ?? '';
    $correo   = $_POST['correo_cliente'] ?? '';
    $servicio = $_POST['servicio'] ?? '';
    $fecha    = $_POST['fecha'] ?? '';
    $hora     = $_POST['hora'] ?? '';

    if (
        !empty($nombre) &&
        !empty($telefono) &&
        !empty($correo) &&
        !empty($servicio) &&
        !empty($fecha) &&
        !empty($hora)
    ) {

        try {

            $stmtBloq = $conexion->prepare(
                "SELECT id
                 FROM tb_dias_bloqueados
                 WHERE fecha = :fecha"
            );

            $stmtBloq->execute([
                ':fecha' => $fecha
            ]);

            if ($stmtBloq->fetch()) {

                header("Location: index.php?status=day_closed");
                exit;
            }

            $sql = "
                INSERT INTO tb_citas
                (
                    cliente_nombre,
                    cliente_telefono,
                    correo_cliente,
                    servicio,
                    fecha,
                    hora
                )
                VALUES
                (
                    :nombre,
                    :telefono,
                    :correo,
                    :servicio,
                    :fecha,
                    :hora
                )
            ";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ':nombre'   => $nombre,
                ':telefono' => $telefono,
                ':correo'   => $correo,
                ':servicio' => $servicio,
                ':fecha'    => $fecha,
                ':hora'     => $hora
            ]);

            require_once __DIR__ . '/includes/enviar_correo.php';

            $mensaje = "
            <h2>✅ Cita registrada correctamente</h2>

            <p>Hola <b>{$nombre}</b></p>

            <p>Tu cita fue registrada correctamente en Naz Barber Studio.</p>

            <p>
                <b>Servicio:</b> {$servicio}<br>
                <b>Fecha:</b> {$fecha}<br>
                <b>Hora:</b> {$hora}
            </p>

            <p>
                Te notificaremos por correo si existe alguna modificación.
            </p>
            ";

            enviarCorreoCliente(
                $correo,
                $nombre,
                'Cita registrada - Naz Barber Studio',
                $mensaje
            );

            header("Location: index.php?status=success");
            exit;

        } catch (PDOException $e) {

            die(
                "Error al insertar cita: " .
                $e->getMessage()
            );

        }

    } else {

        header("Location: index.php?status=error");
        exit;

    }
}