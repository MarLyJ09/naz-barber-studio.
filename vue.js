const { createApp } = Vue;

createApp({
    data() {
        return {
            statusParam: new URLSearchParams(window.location.search).get('status'),
            vistaActual: 'agendar',
            fechaSeleccionada: '',
            servicioSeleccionado: '',
            horaSeleccionada: '',
            fechaMinima: new Date().toISOString().split('T')[0],
            errorFecha: false,
            mensajeErrorFecha: 'Solo atendemos de Lunes a Viernes.',
            citasOcupadas: [],
            listaHorarios: [],
            telefonoConsulta: '',
            misCitas: [],
            errorConsulta: '',
            notificacionEnVivo: '',
            intervaloConsulta: null
        };
    },
    methods: {
        validarDiaSemana() {
            if (!this.fechaSeleccionada) return false;
            const partes = this.fechaSeleccionada.split('-');
            const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
            const diaSemana = fecha.getDay();

            if (diaSemana === 0 || diaSemana === 6) {
                this.errorFecha = true;
                this.mensajeErrorFecha = 'Solo atendemos de Lunes a Viernes.';
                this.listaHorarios = [];
                return false;
            } else {
                this.errorFecha = false;
                return true;
            }
        },
        async cargarCitasYValidar() {
            this.horaSeleccionada = '';
            if (!this.validarDiaSemana()) return;

            try {
                const res = await fetch(`obtener_horarios.php?fecha=${this.fechaSeleccionada}`);
                const datos = await res.json();

                if (datos.length > 0 && datos[0].hora === 'DIA_BLOQUEADO') {
                    this.errorFecha = true;
                    this.mensajeErrorFecha = `Día cerrado por administración (${datos[0].motivo}). Por favor elige otra fecha.`;
                    this.listaHorarios = [];
                    this.citasOcupadas = [];
                    return;
                }

                this.citasOcupadas = datos;
                this.generarTablaHorarios();
            } catch (e) {
                console.error("Error al obtener horarios:", e);
            }
        },
        actualizarHorarios() {
            this.horaSeleccionada = '';
            if (this.fechaSeleccionada && !this.errorFecha) {
                this.generarTablaHorarios();
            }
        },
        generarTablaHorarios() {
            const horarios = [];
            const duracion = this.servicioSeleccionado === 'Combo Corte + Barba' ? 45 : 30;

            let inicioMinutos = 12 * 60;
            const finMinutos = 20 * 60;

            const descansoInicio = 16 * 60 + 30;
            const descansoFin = 17 * 60 + 30;

            while (inicioMinutos + duracion <= finMinutos) {
                const h = Math.floor(inicioMinutos / 60);
                const m = inicioMinutos % 60;

                const horaString = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:00`;
                const horaFormato = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;

                const turnoInicio = inicioMinutos;
                const turnoFin = inicioMinutos + duracion;

                const enDescanso = (turnoInicio < descansoFin && turnoFin > descansoInicio);

                const citaExistente = this.citasOcupadas.some(cita => {
                    const [cH, cM] = cita.hora.split(':').map(Number);
                    const citaInicio = cH * 60 + cM;
                    const citaDuracion = cita.servicio === 'Combo Corte + Barba' ? 45 : 30;
                    const citaFin = citaInicio + citaDuracion;

                    return (turnoInicio < citaFin && turnoFin > citaInicio);
                });

                const estaDisponible = !enDescanso && !citaExistente;

                horarios.push({
                    hora: horaString,
                    horaFormato: horaFormato,
                    disponible: estaDisponible,
                    motivo: enDescanso ? 'Receso (4:30 - 5:30 PM)' : (citaExistente ? 'Ocupado' : 'Disponible')
                });

                inicioMinutos += duracion;
            }

            this.listaHorarios = horarios;
        },
        seleccionarHora(hora) {
            this.horaSeleccionada = hora;
        },
        validarFormulario(e) {
            if (this.errorFecha || !this.horaSeleccionada) {
                e.preventDefault();
                alert('Selecciona una fecha válida y un horario disponible.');
            }
        },
        async buscarMisCitas(esAutomatico = false) {
            if (!esAutomatico) {
                this.errorConsulta = '';
                this.notificacionEnVivo = '';
            }
            if (!this.telefonoConsulta.trim()) {
                this.errorConsulta = 'Por favor escribe tu número de teléfono.';
                return;
            }

            try {
                const res = await fetch(`consultar_cita.php?telefono=${encodeURIComponent(this.telefonoConsulta)}&t=${Date.now()}`);
                const data = await res.json();

                if (data.ok) {
                    if (esAutomatico && this.misCitas.length > 0) {
                        const citaNueva = data.citas[0];
                        const citaAnterior = this.misCitas.find(c => c.id === citaNueva.id);

                        if (citaAnterior && (citaAnterior.estado !== citaNueva.estado || citaAnterior.aviso_cliente !== citaNueva.aviso_cliente || citaAnterior.hora !== citaNueva.hora || citaAnterior.fecha !== citaNueva.fecha)) {
                            this.notificacionEnVivo = citaNueva.aviso_cliente;
                        }
                    }

                    this.misCitas = data.citas;

                    if (!this.intervaloConsulta) {
                        this.intervaloConsulta = setInterval(() => {
                            if (this.vistaActual === 'consultar' && this.telefonoConsulta.trim() !== '') {
                                this.buscarMisCitas(true);
                            }
                        }, 5000);
                    }
                } else {
                    this.misCitas = [];
                    this.errorConsulta = data.mensaje;
                }
            } catch (e) {
                if (!esAutomatico) {
                    this.errorConsulta = 'Error de conexión al buscar tu cita.';
                }
            }
        }
    }
}).mount('#appVue');