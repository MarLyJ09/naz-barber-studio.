<?php
session_start();
include_once __DIR__ . '/includes/conecta.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($usuario) && !empty($password)) {
        try {
            $stmt = $conexion->prepare("SELECT * FROM tb_usuarios WHERE usuario = :usuario AND password = :password");
            $stmt->execute([
                ':usuario'  => $usuario,
                ':password' => $password
            ]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_usuario'] = $user['usuario'];
                header("Location: admin.php");
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            $error = "Error al ingresar: " . $e->getMessage();
        }
    } else {
        $error = "Ingresa usuario y contraseña.";
    }
}
?>
<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naz Barber Studio - Acceso</title>
    <link rel="stylesheet" href="bootstrap-5.2.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="d-flex flex-column justify-content-between" style="min-height: 100vh;">
    <div class="barber-stripe"></div>

    <div class="container d-flex justify-content-center align-items-center my-auto py-4">
        <div class="card" style="width: 100%; max-width: 400px;">
            <div class="card-header text-center py-4">
                <img src="logo.jpeg" alt="Logo Naz Barber Studio" class="brand-logo mb-2">
                <h4 class="brand-title m-0 fs-5">Naz Barber Studio</h4>
                <small class="text-muted">Acceso Administrativo</small>
            </div>
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Usuario</label>
                        <input type="text" name="usuario" class="form-control" required autofocus placeholder="admin">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2 mt-2">Iniciar Sesión</button>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <a href="index.php" class="text-muted small text-decoration-none">← Regresar a Agendar Cita</a>
            </div>
        </div>
    </div>

    <script src="bootstrap-5.2.3-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>