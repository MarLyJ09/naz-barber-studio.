<?php
session_start();
if (empty($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

include_once __DIR__ . '/includes/conecta.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 1. Eliminar la cita seleccionada
        $sql = "DELETE FROM tb_citas WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $id]);

        // 2. Reordenar los IDs existentes de forma consecutiva (1, 2, 3...)
        $conexion->exec("SET @num := 0;");
        $conexion->exec("UPDATE tb_citas SET id = @num := (@num + 1) ORDER BY id ASC;");

        // 3. Reiniciar el contador AUTO_INCREMENT al siguiente número exacto
        $conexion->exec("ALTER TABLE tb_citas AUTO_INCREMENT = 1;");

        header("Location: admin.php?status=deleted");
        exit;
    } catch (PDOException $e) {
        die("Error al eliminar la cita: " . $e->getMessage());
    }
}

header("Location: admin.php");
exit;