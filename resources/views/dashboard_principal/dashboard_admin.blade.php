@php
    // 5. Resumen ITAR por Eje del PED
    $labelsItarEjes = $labelsItarEjes ?? ['I', 'II', 'III', 'IV', 'T1', 'T2', 'T3', 'T4', 'V'];
    $datosItarBsPorEje = $datosItarBsPorEje ?? [427, 182, 152, 265, 64, 105, 47, 31, 269];
    $totalItarBs = $totalItarBs ?? array_sum($datosItarBsPorEje);
    $totalItarPpas = $totalItarPpas ?? 638;

    // 6. Resumen ITAR Prioritarios
    $totalPrioritarios = $totalPrioritarios ?? 195;
    $pctPrioritarios = $pctPrioritarios ?? 30.6;
    $prioritariosVigentes = $prioritariosVigentes ?? 160;
    $bsPrioritarios = $bsPrioritarios ?? 633;
    $bsOrdinarios = $bsOrdinarios ?? max(0, $totalItarBs - $bsPrioritarios);
    $depsPrioritarios = $depsPrioritarios ?? 44;
    $datosPrioritariosBsPorEje = $datosPrioritariosBsPorEje ?? [163, 29, 63, 123, 44, 26, 14, 8, 163];
    $datosOrdinariosBsPorEje = $datosOrdinariosBsPorEje ?? [264, 153, 89, 142, 20, 79, 33, 23, 106];

    // 7. Solicitudes de alta de PPAs
    $datosSolicitudesPorEje = $datosSolicitudesPorEje ?? [0, 0, 0, 0, 0, 0, 0, 0, 0];
    $totalSolicitudesAlta = $totalSolicitudesAlta ?? array_sum($datosSolicitudesPorEje);

    // 8. Dashboard de Solicitudes PPA
    $labelsEstados = $labelsEstados ?? ['Aceptadas', 'Rechazadas', 'Pendientes'];
    $datosEstados = $datosEstados ?? [0, 0, 0];
    $labelsTipos = $labelsTipos ?? ['Acciones', 'Programas', 'Proyectos'];
    $datosTipos = $datosTipos ?? [0, 0, 0];
    $labelsDependencias = $labelsDependencias ?? [];
    $datosDependencias = $datosDependencias ?? [];
@endphp

<div id="carruselKpisSIIBien"
     class="carousel slide mb-4"
     data-ride="carousel"
     data-interval="6000">

    <div class="carousel-inner">

        <div class="carousel-item active">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-primary h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Párrafos Redactados
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalParrafos }}
                            </div>
                            <small class="text-muted">
                                Ordenados: {{ $parrafosOrdenados }} · Sin ordenar: {{ $parrafosSinOrdenar }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-success h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Enviados a Revisión
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $enviadosRevision }} / {{ $totalAsignacionesInfo }}
                            </div>
                            <small class="text-muted">
                                Asignaciones con párrafos cargados
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-warning h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Complementos
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalComplementos }}
                            </div>
                            <small class="text-muted">
                                Medios vinculados a párrafos
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-info h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Ordenamiento CT
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $pctOrdenamiento }}%
                            </div>
                            <small class="text-muted">
                                Avance de ordenamiento por eje
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-primary h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Participantes (P)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalP }}
                            </div>
                            <small class="text-muted">
                                Registros tipo P en Matriz
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-success h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Coordinadoras (CT)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalCT }}
                            </div>
                            <small class="text-muted">
                                Registros tipo CT en Matriz
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-warning h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Dependencias Activas
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $depsActivas }} / {{ $totalDependencias }}
                            </div>
                            <small class="text-muted">
                                Con presencia en Matriz (Inf. 2)
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-info h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Vínculos
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalVinculos }}
                            </div>
                            <small class="text-muted">
                                Suma de asignaciones P y CT
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-primary h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Acciones Registradas
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalAccionesInforme }}
                            </div>
                            <small class="text-muted">
                                Activas: {{ $accionesActivas }} · Con anexo: {{ $accionesConAnexo }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-success h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Reportan 4to Trimestre
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $accionesReportan4to }} / {{ $totalAccionesInforme }}
                            </div>
                            <small class="text-muted">
                                No reportan: {{ $accionesNoReportan4to }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-warning h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Origen de Creación
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $accionesAutomaticas }} / {{ $accionesManuales }}
                            </div>
                            <small class="text-muted">
                                Automáticas vs. Manuales
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-info h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Párrafos vs. Límite
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalParrafosAcciones }} / {{ $limiteTotalParrafos }}
                            </div>
                            <small class="text-muted">
                                Capturados vs. límite acumulado
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div id="carruselResumenSIIBien"
             class="carousel slide card shadow"
             data-ride="carousel"
             data-interval="6000">

            <div class="card-header py-3 d-flex justify-content-between align-items-center"
                 style="background-color:#681b2e">
                <h6 class="m-0 font-weight-bold text-light">
                    Tablero de Seguimiento (Carrusel)
                </h6>

                <div>
                    <button type="button" class="btn btn-sm btn-light" data-target="#carruselResumenSIIBien" data-slide="prev" title="Anterior">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-light" data-target="#carruselResumenSIIBien" data-slide="next" title="Siguiente">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="card-body">
                        <div class="font-weight-bold text-dark mb-2">
                            Resumen de Párrafos por Eje (Ordenados vs. Sin Ordenar)
                        </div>
                        <div style="height:320px; position:relative;">
                            <canvas id="graficaInfoCargadaEjes"></canvas>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-weight-bold text-dark">Resumen Matriz de Coordinación (P vs. CT)</span>
                            <span class="badge badge-secondary">
                                {{ $depsActivas }} / {{ $totalDependencias }} dependencias
                            </span>
                        </div>
                        <div style="height:320px; position:relative;">
                            <canvas id="graficaMatrizResumen"></canvas>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-weight-bold text-dark">Resumen de Acciones del Informe</span>
                            <span class="badge badge-secondary">
                                {{ $accionesReportan4to }} reportan · {{ $accionesNoReportan4to }} no reportan
                            </span>
                        </div>
                        <div style="height:320px; position:relative;">
                            <canvas id="graficaAccionesInforme"></canvas>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<div class="mt-2">
    <div class="row mb-4" id="tarjetasItarDinamicas">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow border-left-primary h-100 py-2">
                <div class="card-body">
                    <div id="itarKpi0Titulo" class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        BS Prioritarios
                    </div>
                    <div id="itarKpi0Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($bsPrioritarios) }}
                    </div>
                    <small id="itarKpi0Sub" class="text-muted">
                        {{ $totalPrioritarios }} PPAs prioritarios
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow border-left-success h-100 py-2">
                <div class="card-body">
                    <div id="itarKpi1Titulo" class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        BS Ordinarios
                    </div>
                    <div id="itarKpi1Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($bsOrdinarios) }}
                    </div>
                    <small id="itarKpi1Sub" class="text-muted">
                        Bienes y servicios no prioritarios
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow border-left-danger h-100 py-2">
                <div class="card-body">
                    <div id="itarKpi2Titulo" class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        PPAs Prioritarios
                    </div>
                    <div id="itarKpi2Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($totalPrioritarios) }}
                    </div>
                    <small id="itarKpi2Sub" class="text-muted">
                        {{ $prioritariosVigentes }} vigentes
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card shadow border-left-warning h-100 py-2">
                <div class="card-body">
                    <div id="itarKpi3Titulo" class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Dependencias Prioritarias
                    </div>
                    <div id="itarKpi3Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($depsPrioritarios) }}
                    </div>
                    <small id="itarKpi3Sub" class="text-muted">
                        Con al menos un PPA prioritario
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">

            <div id="carouselItarFull"
                 class="carousel slide card shadow"
                 data-ride="carousel"
                 data-interval="6000">

                <div class="card-header py-3 d-flex align-items-center justify-content-between"
                     style="background-color:#681b2e;">

                    <h6 class="m-0 font-weight-bold text-white">
                        Resumen ITAR - Bienes y Servicios (Carrusel)
                    </h6>

                    <div>
                        <button type="button"
                                class="btn btn-sm btn-light"
                                data-target="#carouselItarFull"
                                data-slide="prev">
                            <i class="fas fa-chevron-left"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-light"
                                data-target="#carouselItarFull"
                                data-slide="next">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                </div>

                <div class="carousel-inner">

                    <div class="carousel-item active" data-itar-slide="0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="font-weight-bold text-dark">
                                    Bienes y Servicios Prioritarios vs Ordinarios por Eje
                                </span>
                                <span class="badge badge-secondary px-2 py-1">
                                    {{ $totalPrioritarios }} prioritarios · {{ number_format($bsPrioritarios) }} BS
                                </span>
                            </div>
                            <div style="height:360px;position:relative;">
                                <canvas id="graficaItarPrioritariosEjeFull"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item" data-itar-slide="1">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="font-weight-bold text-dark">
                                    Estado de Solicitudes de Alta de PPAs
                                </span>
                                <span class="badge badge-secondary px-2 py-1">
                                    {{ number_format($totalSolicitudesAlta) }} solicitudes
                                </span>
                            </div>
                            <div style="height:360px;position:relative;">
                                <canvas id="graficaEstadoSolicitudes"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item" data-itar-slide="2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="font-weight-bold text-dark">
                                    Solicitudes por Tipo
                                </span>
                                <span class="badge badge-secondary px-2 py-1">
                                    {{ number_format($totalSolicitudesAlta) }} solicitudes
                                </span>
                            </div>
                            <div style="height:360px;position:relative;">
                                <canvas id="graficaTiposSolicitudes"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item" data-itar-slide="3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="font-weight-bold text-dark">
                                    Dependencias con más Solicitudes
                                </span>
                                <span class="badge badge-secondary px-2 py-1">
                                    Top {{ count($datosDependencias) }} dependencias
                                </span>
                            </div>
                            <div style="height:360px;position:relative;">
                                <canvas id="graficaDependenciasSolicitudes"></canvas>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>