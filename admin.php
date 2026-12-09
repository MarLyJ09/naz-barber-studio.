<?php
session_start();

if (empty($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

include_once __DIR__ . '/includes/conecta.php';

$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$filtro_estado = isset($_GET['filtro_estado']) ? trim($_GET['filtro_estado']) : '';

try {
    $sql = "SELECT * FROM tb_citas WHERE 1=1";
    $params = [];

    if ($buscar !== '') {
        $sql .= " AND (cliente_nombre LIKE :buscar OR cliente_telefono LIKE :buscar OR servicio LIKE :buscar OR fecha LIKE :buscar)";
        $params[':buscar'] = '%' . $buscar . '%';
    }

    if ($filtro_estado !== '') {
        $sql .= " AND estado = :estado";
        $params[':estado'] = $filtro_estado;
    }

    $sql .= " ORDER BY fecha ASC, hora ASC";

    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
    $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmtDias = $conexion->query("SELECT * FROM tb_dias_bloqueados ORDER BY fecha ASC");
    $diasBloqueados = $stmtDias->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al consultar datos: " . $e->getMessage());
}

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naz Barber Studio - Panel General</title>
    <link rel="stylesheet" href="bootstrap-5.2.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="estilos.css">
    <style>
        .grid-horarios {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
            gap: 8px;
            max-height: 200px;
            overflow-y: auto;
            padding: 5px;
        }
    </style>
</head>
<body>
    <div class="barber-stripe"></div>

    <div class="container mt-4 mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="logo.jpg" alt="Logo Naz Barber Studio" class="brand-logo">
                <div>
                    <h2 class="brand-title m-0 fs-3">Naz Barber Studio</h2>
                    <span class="badge bg-secondary text-uppercase">Panel Ejecutivo • <?= htmlspecialchars($_SESSION['admin_usuario']) ?></span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-dark btn-sm">Ver Vista Cliente</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($status === 'updated'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>¡Cita actualizada correctamente!</strong> Se ha enviado una notificación automática al panel del cliente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($status === 'cancelled'): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>¡Cita cancelada correctamente!</strong> El horario fue liberado y el cliente fue notificado en el sistema.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($status === 'deleted'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ¡Registro eliminado permanentemente y numeración reordenada!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($status === 'day_blocked'): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>¡Día cerrado!</strong> La fecha seleccionada ha sido bloqueada y los clientes afectados recibieron aviso automático.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($status === 'day_unblocked'): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>¡Día habilitado nuevamente!</strong> Los clientes ya pueden agendar en esa fecha.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>🗓️ Control de Días Cerrados (Cerrar Agenda por Día Completo)</span>
                <small class="text-muted">Impide que los clientes reserven en fechas específicas</small>
            </div>
            <div class="card-body">
                <form action="gestionar_dias.php" method="POST" class="row g-2 align-items-end mb-3" onsubmit="return confirm('¿Seguro que deseas cerrar todo este día? Si existen citas pendientes ese día, pasarán a estado Cancelada y se notificará a los clientes.');">
                    <div class="col-md-4">
                        <label class="form-label">Seleccionar Fecha a Cerrar</label>
                        <input type="date" name="fecha_bloqueo" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Motivo (Opcional)</label>
                        <input type="text" name="motivo_bloqueo" class="form-control" placeholder="Ej. Día festivo, capacitación, descanso...">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-danger w-100">🚫 Cancelar Todo el Día</button>
                    </div>
                </form>

                <?php if (!empty($diasBloqueados)): ?>
                    <div class="d-flex flex-wrap gap-2 pt-2 border-top border-secondary border-opacity-25">
                        <span class="small text-muted align-self-center me-2">Días cerrados actualmente:</span>
                        <?php foreach ($diasBloqueados as $db): ?>
                            <span class="badge bg-danger d-flex align-items-center gap-2 py-2 px-3">
                                📅 <?= htmlspecialchars($db['fecha']) ?> (<?= htmlspecialchars($db['motivo']) ?>)
                                <a href="gestionar_dias.php?desbloquear_id=<?= $db['id'] ?>" class="text-white text-decoration-none fw-bold ms-1" title="Volver a abrir este día">✖</a>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form action="admin.php" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por cliente, teléfono, servicio o fecha..." value="<?= htmlspecialchars($buscar) ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="filtro_estado" class="form-select">
                            <option value="">-- Todos los estados --</option>
                            <option value="Pendiente" <?= $filtro_estado === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="Confirmada" <?= $filtro_estado === 'Confirmada' ? 'selected' : '' ?>>Confirmada</option>
                            <option value="Completada" <?= $filtro_estado === 'Completada' ? 'selected' : '' ?>>Completada</option>
                            <option value="Cancelada" <?= $filtro_estado === 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-dark flex-grow-1">🔍 Buscar</button>
                        <?php if ($buscar !== '' || $filtro_estado !== ''): ?>
                            <a href="admin.php" class="btn btn-outline-dark">Limpiar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Gestión de Citas</span>
                <span class="badge bg-dark border border-secondary">Horario: 12:00 - 20:00 h (Receso 16:30 - 17:30)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Teléfono</th>
                                <th>Servicio</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($citas)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No se encontraron registros que coincidan con la búsqueda.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($citas as $cita): ?>
                                    <tr>
                                        <td><?= $cita['id'] ?></td>
                                        <td><strong><?= htmlspecialchars($cita['cliente_nombre']) ?></strong></td>
                                        <td>📱 <?= htmlspecialchars($cita['cliente_telefono']) ?></td>
                                        <td><?= htmlspecialchars($cita['servicio']) ?></td>
                                        <td><?= $cita['fecha'] ?></td>
                                        <td><?= date("H:i", strtotime($cita['hora'])) ?> hrs</td>
                                        <td>
                                            <?php
                                                $badgeClass = 'bg-warning text-dark';
                                                if ($cita['estado'] === 'Confirmada') $badgeClass = 'bg-info text-dark';
                                                if ($cita['estado'] === 'Completada') $badgeClass = 'bg-success';
                                                if ($cita['estado'] === 'Cancelada') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= $cita['estado'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <button 
                                                class="btn btn-sm btn-primary btn-editar"
                                                data-id="<?= $cita['id'] ?>"
                                                data-nombre="<?= htmlspecialchars($cita['cliente_nombre']) ?>"
                                                data-telefono="<?= htmlspecialchars($cita['cliente_telefono']) ?>"
                                                data-servicio="<?= htmlspecialchars($cita['servicio']) ?>"
                                                data-fecha="<?= $cita['fecha'] ?>"
                                                data-hora="<?= substr($cita['hora'], 0, 5) ?>"
                                                data-estado="<?= $cita['estado'] ?>"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditarCita">
                                                ✏️ Modificar
                                            </button>

                                            <?php if ($cita['estado'] !== 'Cancelada'): ?>
                                                <a href="cancelar_cita.php?id=<?= $cita['id'] ?>" 
                                                   class="btn btn-sm btn-warning ms-1"
                                                   onclick="return confirm('¿Seguro que deseas cancelar esta cita?');">
                                                   🚫 Cancelar
                                                </a>
                                            <?php endif; ?>

                                            <a href="eliminar_cita.php?id=<?= $cita['id'] ?>" 
                                               class="btn btn-sm btn-danger ms-1"
                                               onclick="return confirm('¿Seguro que deseas ELIMINAR permanentemente esta cita de la base de datos?');">
                                               🗑️ Eliminar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end py-3">
                <small class="fw-bold">Total de registros encontrados: <?= count($citas) ?></small>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditarCita" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="actualizar_cita.php" method="POST" id="formEditar">
                    <div class="modal-header">
                        <h5 class="modal-title">Modificar Cita #<span id="label_id"></span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <input type="hidden" id="edit_hora" name="hora" required>

                        <div class="mb-3">
                            <label class="form-label">Nombre del Cliente</label>
                            <input type="text" id="edit_nombre" name="cliente_nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" id="edit_telefono" name="cliente_telefono" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Servicio</label>
                            <select id="edit_servicio" name="servicio" class="form-select" required>
                                <option value="Corte de Cabello">Corte de Cabello ($150 - 30 min)</option>
                                <option value="Barba">Barba ($100 - 30 min)</option>
                                <option value="Combo Corte + Barba">Combo Corte + Barba ($220 - 45 min)</option>
                                <option value="Perfilado">Perfilado ($80 - 30 min)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fecha</label>
                            <input type="date" id="edit_fecha" name="fecha" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Seleccionar Horario Disponible</label>
                            <div id="contenedor_horarios_edit" class="grid-horarios border rounded p-2">
                                <small class="text-muted">Selecciona una fecha para cargar horarios.</small>
                            </div>
                            <small id="error_hora" class="text-danger d-none mt-1">Por favor, selecciona una hora.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estado de la Cita</label>
                            <select id="edit_estado" name="estado" class="form-select" required>
                                <option value="Pendiente">Pendiente</option>
                                <option value="Confirmada">Confirmada</option>
                                <option value="Completada">Completada</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-dark">Actualizar Datos</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="bootstrap-5.2.3-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let horaSeleccionadaActual = '';
        let idCitaActual = '';

        function generarHorariosEdit() {
            const fecha = document.getElementById('edit_fecha').value;
            const servicio = document.getElementById('edit_servicio').value;
            const contenedor = document.getElementById('contenedor_horarios_edit');

            if (!fecha) {
                contenedor.innerHTML = '<small class="text-muted">Selecciona una fecha para ver horarios.</small>';
                return;
            }

            contenedor.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Cargando...';

            fetch(`obtener_horarios.php?fecha=${fecha}`)
                .then(res => res.json())
                .then(citas => {
                    if (citas.length > 0 && citas[0].hora === 'DIA_BLOQUEADO') {
                        contenedor.innerHTML = `<span class="text-danger fw-bold">🚫 Día cerrado por administración (${citas[0].motivo}).</span>`;
                        return;
                    }

                    const ocupadas = citas
                        .filter(c => String(c.id) !== String(idCitaActual))
                        .map(c => c.hora.substring(0, 5));

                    contenedor.innerHTML = '';
                    const intervalo = servicio.includes('Combo') ? 45 : 30;
                    
                    let inicio = 12 * 60;
                    const fin = 20 * 60;
                    const descansoInicio = 16 * 60 + 30;
                    const descansoFin = 17 * 60 + 30;

                    while (inicio < fin) {
                        const h = String(Math.floor(inicio / 60)).padStart(2, '0');
                        const m = String(inicio % 60).padStart(2, '0');
                        const horaTexto = `${h}:${m}`;

                        const esReceso = inicio >= descansoInicio && inicio < descansoFin;
                        const esOcupado = ocupadas.includes(horaTexto);

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'btn btn-sm text-center ';

                        if (esReceso) {
                            btn.className += 'btn-outline-secondary disabled';
                            btn.textContent = `${horaTexto} (Receso)`;
                        } else if (esOcupado) {
                            btn.className += 'btn-danger disabled';
                            btn.textContent = `${horaTexto} (Ocupado)`;
                        } else {
                            if (horaTexto === horaSeleccionadaActual) {
                                btn.className += 'btn-primary';
                            } else {
                                btn.className += 'btn-outline-primary';
                            }
                            btn.textContent = horaTexto;

                            btn.addEventListener('click', function() {
                                document.querySelectorAll('#contenedor_horarios_edit button').forEach(b => {
                                    if (!b.classList.contains('disabled')) {
                                        b.classList.replace('btn-primary', 'btn-outline-primary');
                                    }
                                });
                                this.classList.replace('btn-outline-primary', 'btn-primary');
                                horaSeleccionadaActual = horaTexto;
                                document.getElementById('edit_hora').value = horaTexto;
                                document.getElementById('error_hora').classList.add('d-none');
                            });
                        }

                        contenedor.appendChild(btn);
                        inicio += intervalo;
                    }
                })
                .catch(err => {
                    contenedor.innerHTML = '<span class="text-danger">Error al cargar horarios.</span>';
                });
        }

        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', function() {
                idCitaActual = this.dataset.id;
                horaSeleccionadaActual = this.dataset.hora;

                document.getElementById('label_id').textContent = this.dataset.id;
                document.getElementById('edit_id').value = this.dataset.id;
                document.getElementById('edit_nombre').value = this.dataset.nombre;
                document.getElementById('edit_telefono').value = this.dataset.telefono;
                document.getElementById('edit_servicio').value = this.dataset.servicio;
                document.getElementById('edit_fecha').value = this.dataset.fecha;
                document.getElementById('edit_hora').value = horaSeleccionadaActual;
                
                const estadoPrevio = this.dataset.estado;
                document.getElementById('edit_estado').value = (estadoPrevio === 'Cancelada') ? 'Pendiente' : estadoPrevio;

                generarHorariosEdit();
            });
        });

        document.getElementById('edit_fecha').addEventListener('change', generarHorariosEdit);
        document.getElementById('edit_servicio').addEventListener('change', generarHorariosEdit);

        document.getElementById('formEditar').addEventListener('submit', function(e) {
            const hora = document.getElementById('edit_hora').value;
            if (!hora) {
                e.preventDefault();
                document.getElementById('error_hora').classList.remove('d-none');
            }
        });
    </script>
</body>
</html>
