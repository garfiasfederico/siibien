<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartsSeguimiento = {};
        const chartsItar = {};

        if (typeof Chart === 'undefined') {
            return;
        }
        @php
    $labelsEjes = $labelsEjes ?? [];
    $datosOrdenados = $datosOrdenados ?? [];
    $datosSinOrdenar = $datosSinOrdenar ?? [];
    $totalP = $totalP ?? 0;
    $totalCT = $totalCT ?? 0;

    $accionesReportan4to = $accionesReportan4to ?? 0;
    $accionesNoReportan4to = $accionesNoReportan4to ?? 0;
    $accionesAutomaticas = $accionesAutomaticas ?? 0;
    $accionesManuales = $accionesManuales ?? 0;
    $accionesConAnexo = $accionesConAnexo ?? 0;

    $labelsItarEjes = $labelsItarEjes ?? ['I', 'II', 'III', 'IV', 'T1', 'T2', 'T3', 'T4', 'V'];
    $datosItarBsPorEje = $datosItarBsPorEje ?? [427, 182, 152, 265, 64, 105, 47, 31, 269];
    $totalItarBs = $totalItarBs ?? array_sum($datosItarBsPorEje);
    $totalItarPpas = $totalItarPpas ?? 638;
    $totalPrioritarios = $totalPrioritarios ?? 195;
    $prioritariosVigentes = $prioritariosVigentes ?? 160;
    $bsPrioritarios = $bsPrioritarios ?? 633;
    $bsOrdinarios = $bsOrdinarios ?? max(0, $totalItarBs - $bsPrioritarios);
    $depsPrioritarios = $depsPrioritarios ?? 44;
    $datosPrioritariosBsPorEje = $datosPrioritariosBsPorEje ?? [163, 29, 63, 123, 44, 26, 14, 8, 163];
    $datosOrdinariosBsPorEje = $datosOrdinariosBsPorEje ?? [264, 153, 89, 142, 20, 79, 33, 23, 106];

    $datosSolicitudesPorEje = $datosSolicitudesPorEje ?? [0, 0, 0, 0, 0, 0, 0, 0, 0];
    $totalSolicitudesAlta = $totalSolicitudesAlta ?? array_sum($datosSolicitudesPorEje);
    $labelsEstados = $labelsEstados ?? ['Aceptadas', 'Rechazadas', 'Pendientes'];
    $datosEstados = $datosEstados ?? [0, 0, 0];
    $labelsTipos = $labelsTipos ?? ['Acciones', 'Programas', 'Proyectos'];
    $datosTipos = $datosTipos ?? [0, 0, 0];
    $labelsDependencias = $labelsDependencias ?? [];
    $datosDependencias = $datosDependencias ?? [];
@endphp

        const labelsEjes = @json($labelsEjes);
        const datosOrdenados = @json($datosOrdenados);
        const datosSinOrdenar = @json($datosSinOrdenar);
        const totalP = Number(@json($totalP));
        const totalCT = Number(@json($totalCT));

        const accionesReportan4to = Number(@json($accionesReportan4to));
        const accionesNoReportan4to = Number(@json($accionesNoReportan4to));
        const accionesAutomaticas = Number(@json($accionesAutomaticas));
        const accionesManuales = Number(@json($accionesManuales));
        const accionesConAnexo = Number(@json($accionesConAnexo));

        const labelsItarEjes = @json($labelsItarEjes);
        const datosPrioritariosBsPorEje = @json($datosPrioritariosBsPorEje);
        const datosOrdinariosBsPorEje = @json($datosOrdinariosBsPorEje);

        const labelsEstados = @json($labelsEstados);
        const datosEstados = @json($datosEstados);
        const labelsTipos = @json($labelsTipos);
        const datosTipos = @json($datosTipos);
        const labelsDependencias = @json($labelsDependencias);
        const datosDependencias = @json($datosDependencias);

        const ctxEjes = document.getElementById('graficaInfoCargadaEjes');
        if (ctxEjes) {
            chartsSeguimiento[0] = new Chart(ctxEjes, {
                type: 'bar',
                data: {
                    labels: labelsEjes,
                    datasets: [
                        { label: 'Ordenados', data: datosOrdenados, backgroundColor: '#198754' },
                        { label: 'Sin ordenar', data: datosSinOrdenar, backgroundColor: '#dc3545' }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true, beginAtZero: true }
                    }
                }
            });
        }

        const ctxMatriz = document.getElementById('graficaMatrizResumen');
        if (ctxMatriz) {
            chartsSeguimiento[1] = new Chart(ctxMatriz, {
                type: 'doughnut',
                data: {
                    labels: ['Participantes (P)', 'Coordinadoras (CT)'],
                    datasets: [{
                        data: [totalP, totalCT],
                        backgroundColor: ['#480d08', '#595b5b']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        const ctxAcciones = document.getElementById('graficaAccionesInforme');
        if (ctxAcciones) {
            chartsSeguimiento[2] = new Chart(ctxAcciones, {
                type: 'bar',
                data: {
                    labels: ['Reporta 4to Trim.', 'Creación', 'Anexo Estadístico'],
                    datasets: [
                        {
                            label: 'Sí / Automática / Con Anexo',
                            data: [accionesReportan4to, accionesAutomaticas, accionesConAnexo],
                            backgroundColor: '#198754'
                        },
                        {
                            label: 'No / Manual',
                            data: [accionesNoReportan4to, accionesManuales, 0],
                            backgroundColor: '#681b2e'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        const ctxPrioritariosEje = document.getElementById('graficaItarPrioritariosEjeFull');
        if (ctxPrioritariosEje) {
            chartsItar[0] = new Chart(ctxPrioritariosEje, {
                type: 'bar',
                data: {
                    labels: labelsItarEjes,
                    datasets: [
                        {
                            label: 'Prioritarios',
                            data: datosPrioritariosBsPorEje,
                            backgroundColor: '#681b2e',
                            borderColor: '#681b2e',
                            borderWidth: 1
                        },
                        {
                            label: 'Ordinarios',
                            data: datosOrdinariosBsPorEje,
                            backgroundColor: '#6c757d',
                            borderColor: '#6c757d',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        const ctxEstados = document.getElementById('graficaEstadoSolicitudes');
        if (ctxEstados) {
            chartsItar[1] = new Chart(ctxEstados, {
                type: 'doughnut',
                data: {
                    labels: labelsEstados,
                    datasets: [{
                        data: datosEstados,
                        backgroundColor: ['#198754', '#dc3545', '#ffc107']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        const ctxTipos = document.getElementById('graficaTiposSolicitudes');
        if (ctxTipos) {
            chartsItar[2] = new Chart(ctxTipos, {
                type: 'bar',
                data: {
                    labels: labelsTipos,
                    datasets: [{
                        label: 'Solicitudes',
                        data: datosTipos,
                        backgroundColor: '#681b2e'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        const ctxDeps = document.getElementById('graficaDependenciasSolicitudes');
        if (ctxDeps) {
            chartsItar[3] = new Chart(ctxDeps, {
                type: 'bar',
                data: {
                    labels: labelsDependencias,
                    datasets: [{
                        label: 'Solicitudes',
                        data: datosDependencias,
                        backgroundColor: '#480d08'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
    });
</script>