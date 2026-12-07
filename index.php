<?php
include_once __DIR__ . '/includes/conecta.php';

try {
    $consulta = $conexion->query("SELECT * FROM tb_citas ORDER BY fecha DESC, hora ASC");
    $citas = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar citas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naz Barber Studio - Agendar Cita</title>
    <link rel="stylesheet" href="bootstrap-5.2.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="barber-stripe"></div>

    <div id="appVue" class="container mt-4 mb-5" style="max-width: 650px;">
        <div class="text-center mb-4">
            <img src="logo.jpeg" alt="Logo Naz Barber Studio" class="brand-logo-lg mb-2">
            <h2 class="brand-title mb-1">Naz Barber Studio</h2>
            <p class="text-muted small mb-0">Reserva tu cita • Lunes a Viernes de 12:00 PM a 8:00 PM</p>
        </div>

        <div class="d-flex justify-content-center gap-2 mb-4">
            <button type="button" class="btn btn-sm px-4" :class="vistaActual === 'agendar' ? 'btn-dark' : 'btn-outline-dark'" @click="vistaActual = 'agendar'">
                📅 Agendar Cita
            </button>
            <button type="button" class="btn btn-sm px-4" :class="vistaActual === 'consultar' ? 'btn-dark' : 'btn-outline-dark'" @click="vistaActual = 'consultar'">
                🔔 Consultar mi Cita / Avisos
            </button>
        </div>

        <div v-if="notificacionEnVivo" class="alert alert-info alert-dismissible fade show shadow border-2" role="alert">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-primary">NUEVA NOTIFICACIÓN EN VIVO</span>
            </div>
            <p class="mb-0 fw-bold">{{ notificacionEnVivo }}</p>
            <button type="button" class="btn-close" @click="notificacionEnVivo = ''"></button>
        </div>

        <div v-if="statusParam === 'success' && vistaActual === 'agendar'" class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <h5 class="fw-bold mb-1">¡Cita agendada con éxito!</h5>
            <p class="mb-0 small">Puedes ver el estado y recibir avisos automáticos de tu cita en la pestaña <strong>"Consultar mi Cita / Avisos"</strong> ingresando tu teléfono.</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'day_closed'): ?>
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                <strong>Fecha no disponible:</strong> El día seleccionado está cerrado por administración. Por favor elige otra fecha.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div v-if="vistaActual === 'agendar'" class="card">
            <div class="card-header text-center">
                Agendar Nueva Cita
            </div>
            <div class="card-body p-4">
                <form action="insertar_cita.php" method="POST" @submit="validarFormulario">
            
                    <input type="hidden" name="hora" :value="horaSeleccionada" required>

                   <div class="mb-3">
    <label class="form-label fw-semibold">
        Nombre Completo
    </label>

    <input
        type="text"
        name="cliente_nombre"
        class="form-control"
        required
        placeholder="Ej. David Martínez García">
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">
        Teléfono
    </label>

    <input
        type="tel"
        name="cliente_telefono"
        class="form-control"
        required
        placeholder="Ej. 4271645609">
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">
        Correo Electrónico
    </label>

    <input
        type="email"
        name="correo_cliente"
        class="form-control"
        required
        placeholder="ejemplo@gmail.com">
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">
        Servicio
    </label>

    <select
        name="servicio"
        v-model="servicioSeleccionado"
        @change="actualizarHorarios"
        class="form-select"
        required>

        <option value="" disabled>
            Selecciona un servicio
        </option>

        <option value="Corte de Cabello">
            Corte de Cabello ($150 - 30 min)
        </option>

        <option value="Barba">
            Barba ($100 - 30 min)
        </option>

        <option value="Combo Corte + Barba">
            Combo Corte + Barba ($220 - 45 min)
        </option>

        <option value="Perfilado">
            Perfilado ($80 - 30 min)
        </option>

    </select>
</div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha</label>
                        <input type="date" name="fecha" class="form-control" :min="fechaMinima" @change="cargarCitasYValidar" v-model="fechaSeleccionada" required>
                        <small v-if="errorFecha" class="text-danger fw-bold d-block mt-1">🚫 {{ mensajeErrorFecha }}</small>
                    </div>

                    <div v-if="fechaSeleccionada && !errorFecha && servicioSeleccionado" class="mb-4">
                        <label class="form-label fw-semibold d-block">Selecciona un Horario Disponible</label>
                        <div class="table-responsive rounded" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-bordered table-sm text-center align-middle mb-0">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        <th>Hora</th>
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="h in listaHorarios" :key="h.hora" :class="{'opacity-50': !h.disponible}">
                                        <td class="fw-bold">{{ h.horaFormato }}</td>
                                        <td>
                                            <span v-if="h.disponible" class="badge bg-success">Disponible</span>
                                            <span v-else class="badge bg-danger">{{ h.motivo }}</span>
                                        </td>
                                        <td>
                                            <button 
                                                type="button" 
                                                class="btn btn-sm" 
                                                :class="horaSeleccionada === h.hora ? 'btn-dark' : 'btn-outline-dark'"
                                                :disabled="!h.disponible"
                                                @click="seleccionarHora(h.hora)">
                                                {{ horaSeleccionada === h.hora ? '✓ Seleccionado' : 'Elegir' }}
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <small v-if="!horaSeleccionada" class="text-warning d-block mt-1 fw-bold">Por favor elige un horario de la tabla.</small>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2" :disabled="errorFecha || !horaSeleccionada">Confirmar Cita</button>
                </form>
            </div>
        </div>

        <div v-if="vistaActual === 'consultar'" class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Mis Citas y Avisos</span>
                <span class="badge bg-success" v-if="misCitas.length > 0">● Monitoreo en vivo activo</span>
            </div>
            <div class="card-body p-4">
                <label class="form-label">Ingresa el teléfono con el que agendaste:</label>
                <div class="input-group mb-3">
                    <input type="tel" v-model="telefonoConsulta" class="form-control" placeholder="Ej. 4271645609" @keyup.enter="buscarMisCitas(false)">
                    <button type="button" class="btn btn-dark" @click="buscarMisCitas(false)">🔍 Buscar</button>
                </div>

                <div v-if="errorConsulta" class="alert alert-warning py-2 small text-center">
                    {{ errorConsulta }}
                </div>

                <div v-for="c in misCitas" :key="c.id" class="p-3 mb-3 rounded border" style="background-color: #1a1a20; border-color: rgba(255,255,255,0.15) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-white">{{ c.servicio }}</span>
                        <span class="badge" :class="{
                            'bg-warning text-dark': c.estado === 'Pendiente',
                            'bg-info text-dark': c.estado === 'Confirmada',
                            'bg-success': c.estado === 'Completada',
                            'bg-danger': c.estado === 'Cancelada'
                        }">{{ c.estado }}</span>
                    </div>
                    <p class="small text-muted mb-2">📅 Fecha: <strong class="text-white">{{ c.fecha }}</strong> • ⏰ Hora: <strong class="text-white">{{ c.hora.substring(0,5) }} hrs</strong></p>
                    <div class="p-2 rounded small" :class="c.estado === 'Cancelada' ? 'bg-danger bg-opacity-25 text-white' : 'bg-primary bg-opacity-25 text-white'">
                        <strong>Último aviso:</strong> {{ c.aviso_cliente }}
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="login.php" class="text-muted small text-decoration-none">Acceso Lady Barber</a>
        </div>
    </div>

    <script src="bootstrap-5.2.3-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="vue.js"></script>
</body>
</html>