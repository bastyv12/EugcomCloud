            // Configurar calendario
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                plugins: ['interaction', 'dayGrid'],
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek'
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana'
                },
                titleFormat: {
                    year: 'numeric',
                    month: 'long'
                },
                events: [
                    // Eventos de vacaciones
                    <?php
                    while ($row = mysqli_fetch_array($vacaciones)) {
                        echo "{
                            id: 'vac_" . $row['Id_Usuario'] . "',
                            title: '" . addslashes($row['Nombre']) . " - Vacaciones',
                            start: '" . date("Y-m-d", strtotime($row['Fecha_Inicio'])) . "',
                            end: '" . date("Y-m-d", strtotime($row['Fecha_Termino'] . ' +1 day')) . "',
                            color: '#28a745',
                            type: 'vacaciones'
                        },";
                    }
                    ?>
                    // Aquí se pueden agregar más eventos
                ],
                // Habilitar interacción
                selectable: true,
                select: function(info) {
                    Swal.fire({
                        title: 'Crear Nueva Solicitud',
                        html: `
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Tipo de Solicitud</label>
                                    <select class="form-select" id="tipoSolicitud">
                                        <option value="vacaciones">Vacaciones</option>
                                        <option value="permiso">Permiso</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha Inicio</label>
                                    <input type="date" class="form-control" id="fechaInicio" value="${info.startStr}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha Fin</label>
                                    <input type="date" class="form-control" id="fechaFin" value="${info.endStr}">
                                </div>
                            </form>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Crear',
                        cancelButtonText: 'Cancelar',
                        preConfirm: () => {
                            const tipo = document.getElementById('tipoSolicitud').value;
                            const url = tipo === 'vacaciones' ? 'solicitar_dias.php' : 'permiso.php';
                            window.location.href = `${url}?start=${document.getElementById('fechaInicio').value}&end=${document.getElementById('fechaFin').value}`;
                        }
                    });
                },
                eventClick: function(info) {
                    Swal.fire({
                        title: info.event.title,
                        html: `
                            <div class="text-start">
                                <p><strong>Inicio:</strong> ${info.event.start.toLocaleDateString('es-CL')}</p>
                                <p><strong>Fin:</strong> ${info.event.end ? info.event.end.toLocaleDateString('es-CL') : 'No especificado'}</p>
                                <p><strong>Tipo:</strong> ${info.event.extendedProps.type === 'vacaciones' ? 'Vacaciones' : 'Permiso'}</p>
                            </div>
                        `,
                        icon: 'info'
                    });
                },
                // Personalización
                height: 'auto',
                firstDay: 1,
                weekNumbers: true,
                weekNumberTitle: 'Sem',
                dayMaxEvents: true
            });

            calendar.render();

            // Manejar filtros
            document.querySelectorAll('.filter-check').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const type = this.value;
                    calendar.getEvents().forEach(event => {
                        if (event.extendedProps.type === type) {
                            if (this.checked) {
                                event.setProp('display', 'auto');
                            } else {
                                event.setProp('display', 'none');
                            }
                        }
                    });
                });
            });

            // Botón Nueva Solicitud
            document.getElementById('btnSolicitudVacaciones').addEventListener('click', function() {
                Swal.fire({
                    title: 'Seleccione el tipo de solicitud',
                    input: 'select',
                    inputOptions: {
                        'vacaciones': 'Solicitud de Vacaciones',
                        'permiso': 'Solicitud de Permiso'
                    },
                    inputPlaceholder: 'Seleccione un tipo',
                    showCancelButton: true,
                    confirmButtonText: 'Continuar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = result.value === 'vacaciones' ? 'solicitar_dias.php' : 'permiso.php';
                        window.location.href = url;
                    }
                });
            });

            // Botón Exportar
            document.getElementById('btnExportar').addEventListener('click', function() {
                const events = calendar.getEvents().filter(event => event.display !== 'none');
                if (events.length === 0) {
                    Swal.fire('Sin eventos', 'No hay eventos para exportar', 'info');
                    return;
                }

                let icsContent = 'BEGIN:VCALENDAR\nVERSION:2.0\nPRODID:-//EugcomCloud//Calendario//ES\n';
                
                events.forEach(event => {
                    icsContent += 'BEGIN:VEVENT\n';
                    icsContent += `DTSTART:${event.start.toISOString().replace(/[-:]/g, '').split('.')[0]}Z\n`;
                    if (event.end) {
                        icsContent += `DTEND:${event.end.toISOString().replace(/[-:]/g, '').split('.')[0]}Z\n`;
                    }
                    icsContent += `SUMMARY:${event.title}\n`;
                    icsContent += `CATEGORIES:${event.extendedProps.type}\n`;
                    icsContent += 'END:VEVENT\n';
                });
                
                icsContent += 'END:VCALENDAR';

                const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'calendario_eugcom.ics';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);
            });
        }