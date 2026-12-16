@extends('layouts.administrador')

@section('encabezado')
    <h5 class="h3 mb-0 text-gray-800">
        Bienvenido {{ session('enlace') }}
    </h5>
@endsection

@section('content')
    @php
        // 1. Información cargada
        $totalParrafos = $totalParrafos ?? 0;
        $parrafosOrdenados = $parrafosOrdenados ?? 0;
        $parrafosSinOrdenar = $parrafosSinOrdenar ?? 0;
        $enviadosRevision = $enviadosRevision ?? 0;
        $totalAsignacionesInfo = $totalAsignacionesInfo ?? 0;
        $totalComplementos = $totalComplementos ?? 0;
        $pctOrdenamiento = $pctOrdenamiento ?? 0;

        // 2. Matriz de Coordinación
        $totalP = $totalP ?? 0;
        $totalCT = $totalCT ?? 0;
        $depsActivas = $depsActivas ?? 0;
        $totalDependencias = $totalDependencias ?? 0;
        $totalVinculos = $totalVinculos ?? ($totalP + $totalCT);

        // 3. Resumen por Eje
        $labelsEjes = $labelsEjes ?? [];
        $datosOrdenados = $datosOrdenados ?? [];
        $datosSinOrdenar = $datosSinOrdenar ?? [];

        // 4. Acciones del Informe (informe_acciones)
        $totalAccionesInforme = $totalAccionesInforme ?? 0;
        $accionesReportan4to = $accionesReportan4to ?? 0;
        $accionesNoReportan4to = $accionesNoReportan4to ?? 0;
        $accionesActivas = $accionesActivas ?? 0;
        $accionesAutomaticas = $accionesAutomaticas ?? 0;
        $accionesManuales = $accionesManuales ?? 0;
        $limiteTotalParrafos = $limiteTotalParrafos ?? 0;
        $accionesConAnexo = $accionesConAnexo ?? 0;
        $totalParrafosAcciones = $totalParrafosAcciones ?? 0;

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

    <style>
        .encabezado-siibien {
            position: relative;
            overflow: hidden;
        }

        .contenedor-colibri {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 10px;
            min-height: 110px;
        }

        .colibri-vuelo {
            position: absolute;
            left: 0;
            top: 50%;
            width: 100px;
            opacity: 0.20;
            will-change: transform;
            animation: volarDerecha 2.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes volarDerecha {
            0% {
                left: 0;
                transform: translateY(-50%) scaleX(-1) rotate(-6deg);
            }

            25% {
                transform: translateY(calc(-50% - 12px)) scaleX(-1) rotate(5deg);
            }

            50% {
                transform: translateY(calc(-50% + 10px)) scaleX(-1) rotate(-5deg);
            }

            75% {
                transform: translateY(calc(-50% - 8px)) scaleX(-1) rotate(4deg);
            }

            100% {
                left: calc(100% - 100px);
                transform: translateY(-50%) scaleX(-1) rotate(0deg);
            }
        }
    </style>

    <div class="text-center encabezado-siibien">
        <h1>Sistema para el Seguimiento Integral de Indicadores del Bienestar</h1>
        <h1>SIIBien</h1>

        <div class="contenedor-colibri">
            <img
                class="colibri-vuelo"
                src="{{ asset('images/col_gabinete.svg') }}"
                alt="Colibrí SIIBien">
        </div>
    </div>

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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="h5 mb-0 font-weight-bold text-gray-800">
                Resumen ITAR — Bienes y Servicios por Eje del PED
            </h5>
            <span class="badge badge-secondary px-3 py-2">
                {{ number_format($totalItarBs) }} BS · {{ number_format($totalItarPpas) }} PPAs ({{ $totalPrioritarios }} prioritarios)
            </span>
        </div>

        <div class="row mb-4" id="tarjetasItarDinamicas">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card shadow border-left-primary h-100 py-2">
                    <div class="card-body">
                        <div id="itarKpi0Titulo" class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Bienes y Servicios
                        </div>
                        <div id="itarKpi0Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalItarBs) }}
                        </div>
                        <small id="itarKpi0Sub" class="text-muted">
                            Suma acumulada por eje del PED
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card shadow border-left-success h-100 py-2">
                    <div class="card-body">
                        <div id="itarKpi1Titulo" class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total PPAs Registrados
                        </div>
                        <div id="itarKpi1Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalItarPpas) }}
                        </div>
                        <small id="itarKpi1Sub" class="text-muted">
                            Universo ITAR reportado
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
                            {{ $pctPrioritarios }}% del total · {{ $prioritariosVigentes }} vigentes
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card shadow border-left-warning h-100 py-2">
                    <div class="card-body">
                        <div id="itarKpi3Titulo" class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            BS Prioritarios
                        </div>
                        <div id="itarKpi3Valor" class="h4 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($bsPrioritarios) }}
                        </div>
                        <small id="itarKpi3Sub" class="text-muted">
                            {{ $depsPrioritarios }} dependencias vinculadas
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

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="font-weight-bold text-dark">
                                        Suma de Bienes y Servicios por Eje del PED
                                    </span>
                                    <span class="badge badge-secondary px-2 py-1">
                                        {{ number_format($totalItarBs) }} BS / {{ number_format($totalItarPpas) }} PPAs
                                    </span>
                                </div>
                                <div style="height:360px;position:relative;">
                                    <canvas id="graficaBienesPorEjeFull"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item">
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

                        <!-- Slide 3 -->
                        <div class="carousel-item">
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

                        <!-- Slide 4 -->
                        <div class="carousel-item">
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

                        <!-- Slide 5 -->
                        <div class="carousel-item">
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
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartsSeguimiento = {};
    const chartsItar = {};

    if (typeof Chart === 'undefined') {
        return;
    }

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
    const datosItarBsPorEje = @json($datosItarBsPorEje);
    const totalItarBs = Number(@json($totalItarBs));
    const totalItarPpas = Number(@json($totalItarPpas));
    const totalPrioritarios = Number(@json($totalPrioritarios));
    const pctPrioritarios = @json($pctPrioritarios);
    const prioritariosVigentes = Number(@json($prioritariosVigentes));
    const bsPrioritarios = Number(@json($bsPrioritarios));
    const depsPrioritarios = Number(@json($depsPrioritarios));
    const bsOrdinarios = Math.max(0, totalItarBs - bsPrioritarios);
    const datosPrioritariosBsPorEje = @json($datosPrioritariosBsPorEje);
    const datosOrdinariosBsPorEje = @json($datosOrdinariosBsPorEje);

    const totalSolicitudesAlta = Number(@json($totalSolicitudesAlta));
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
                labels: [`Participante - P (${totalP})`, `Coordinadora - CT (${totalCT})`],
                datasets: [{
                    data: [totalP, totalCT],
                    backgroundColor: ['#681b2e', '#919090']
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
                    x: { stacked: true },
                    y: { stacked: true, beginAtZero: true }
                },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const ctxBienesFull = document.getElementById('graficaBienesPorEjeFull');
    if (ctxBienesFull) {
        chartsItar[0] = new Chart(ctxBienesFull, {
            type: 'bar',
            data: {
                labels: labelsItarEjes,
                datasets: [{
                    label: 'Suma de bienes_servicios',
                    data: datosItarBsPorEje,
                    backgroundColor: '#681b2e'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const ctxPrioFull = document.getElementById('graficaItarPrioritariosEjeFull');
    if (ctxPrioFull) {
        chartsItar[1] = new Chart(ctxPrioFull, {
            type: 'bar',
            data: {
                labels: labelsItarEjes,
                datasets: [
                    { label: 'Prioritarios', data: datosPrioritariosBsPorEje, backgroundColor: '#681b2e' },
                    { label: 'Ordinarios', data: datosOrdinariosBsPorEje, backgroundColor: '#919090' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const ctxEstadoSol = document.getElementById('graficaEstadoSolicitudes');
    if (ctxEstadoSol) {
        chartsItar[2] = new Chart(ctxEstadoSol, {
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
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const ctxTiposSol = document.getElementById('graficaTiposSolicitudes');
    if (ctxTiposSol) {
        chartsItar[3] = new Chart(ctxTiposSol, {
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
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }

    const ctxDepsSol = document.getElementById('graficaDependenciasSolicitudes');
    if (ctxDepsSol) {
        chartsItar[4] = new Chart(ctxDepsSol, {
            type: 'bar',
            data: {
                labels: labelsDependencias,
                datasets: [{
                    label: 'Solicitudes',
                    data: datosDependencias,
                    backgroundColor: '#919090'
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }

    const slidesItarConfig = [
        [
            { titulo: 'Total Bienes y Servicios', valor: totalItarBs.toLocaleString('es-MX'), sub: 'Suma en los 9 ejes del PED' },
            { titulo: 'Total PPAs Registrados', valor: totalItarPpas.toLocaleString('es-MX'), sub: 'Universo ITAR reportado' },
            { titulo: 'PPAs Prioritarios', valor: totalPrioritarios.toLocaleString('es-MX'), sub: `${pctPrioritarios}% del total de PPAs` },
            { titulo: 'BS Prioritarios', valor: bsPrioritarios.toLocaleString('es-MX'), sub: `${depsPrioritarios} dependencias vinculadas` }
        ],
        [
            { titulo: 'BS Prioritarios', valor: bsPrioritarios.toLocaleString('es-MX'), sub: `${totalPrioritarios} PPAs prioritarios` },
            { titulo: 'BS Ordinarios', valor: bsOrdinarios.toLocaleString('es-MX'), sub: 'Bienes y servicios no prioritarios' },
            { titulo: 'PPAs Prioritarios', valor: totalPrioritarios.toLocaleString('es-MX'), sub: `${prioritariosVigentes} vigentes` },
            { titulo: 'Dependencias Prioritarias', valor: depsPrioritarios.toLocaleString('es-MX'), sub: 'Con al menos un PPA prioritario' }
        ],
        [
            { titulo: 'Total Solicitudes', valor: totalSolicitudesAlta.toLocaleString('es-MX'), sub: 'Solicitudes de alta registradas' },
            { titulo: 'Aceptadas', valor: Number(datosEstados[0] || 0).toLocaleString('es-MX'), sub: 'Solicitudes aprobadas' },
            { titulo: 'Rechazadas', valor: Number(datosEstados[1] || 0).toLocaleString('es-MX'), sub: 'Solicitudes no proceden' },
            { titulo: 'Pendientes', valor: Number(datosEstados[2] || 0).toLocaleString('es-MX'), sub: 'En revisión o trámite' }
        ],
        [
            { titulo: 'Total Solicitudes', valor: totalSolicitudesAlta.toLocaleString('es-MX'), sub: 'Desglose por tipo de PPA' },
            { titulo: 'Acciones', valor: Number(datosTipos[0] || 0).toLocaleString('es-MX'), sub: 'Solicitudes tipo Acción' },
            { titulo: 'Programas', valor: Number(datosTipos[1] || 0).toLocaleString('es-MX'), sub: 'Solicitudes tipo Programa' },
            { titulo: 'Proyectos', valor: Number(datosTipos[2] || 0).toLocaleString('es-MX'), sub: 'Solicitudes tipo Proyecto' }
        ],
        [
            { titulo: 'Total Solicitudes', valor: totalSolicitudesAlta.toLocaleString('es-MX'), sub: 'Acumulado institucional' },
            { titulo: 'Dependencias en Top', valor: Number(labelsDependencias.length || 0).toLocaleString('es-MX'), sub: 'Con solicitudes registradas' },
            { titulo: 'Mayor Registro', valor: Number(datosDependencias[0] || 0).toLocaleString('es-MX'), sub: labelsDependencias[0] || 'Sin registros' },
            { titulo: 'Suma Top Dependencias', valor: (datosDependencias || []).reduce((a, b) => a + Number(b || 0), 0).toLocaleString('es-MX'), sub: 'Concentradas en el top' }
        ]
    ];

    function actualizarTarjetasItar(index) {
        const tarjetas = slidesItarConfig[index] || slidesItarConfig[0];
        tarjetas.forEach((item, idx) => {
            const elT = document.getElementById(`itarKpi${idx}Titulo`);
            const elV = document.getElementById(`itarKpi${idx}Valor`);
            const elS = document.getElementById(`itarKpi${idx}Sub`);
            if (elT) elT.textContent = item.titulo;
            if (elV) elV.textContent = item.valor;
            if (elS) elS.textContent = item.sub;
        });

        const chartActiva = chartsItar[index];
        if (chartActiva && typeof chartActiva.resize === 'function') {
            setTimeout(() => chartActiva.resize(), 50);
        }
    }

    if (window.jQuery) {
        const $carruselSeg = window.jQuery('#carruselResumenSIIBien');
        const $carruselKpiSeg = window.jQuery('#carruselKpisSIIBien');
        const $carruselItar = window.jQuery('#carouselItarFull');

        $carruselSeg.on('slid.bs.carousel', function (e) {
            if ($carruselKpiSeg.length) {
                $carruselKpiSeg.carousel(e.to);
            }
            const chartSeg = chartsSeguimiento[e.to];
            if (chartSeg && typeof chartSeg.resize === 'function') {
                setTimeout(() => chartSeg.resize(), 50);
            }
        });

        $carruselItar.on('slid.bs.carousel', function (e) {
            actualizarTarjetasItar(e.to);
        });
    }
});
</script>
@endsection