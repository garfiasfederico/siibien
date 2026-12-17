@php
    $totalAccionesUsuario       = $totalAccionesUsuario ?? 0;
    $accionesActivasUsuario     = $accionesActivasUsuario ?? 0;
    $accionesReportan4toUsuario = $accionesReportan4toUsuario ?? 0;
    $totalParrafosUsuario       = $totalParrafosUsuario ?? 0;
    $parrafosOrdenadosUsuario   = $parrafosOrdenadosUsuario ?? 0;
    $parrafosSinOrdenarUsuario  = $parrafosSinOrdenarUsuario ?? 0;
    $pctOrdenamientoUsuario     = $pctOrdenamientoUsuario ?? 0;
    $totalComplementosUsuario   = $totalComplementosUsuario ?? 0;
    $solicitudesAltaUsuario     = $solicitudesAltaUsuario ?? 0;
    $vinculosMatrizUsuario      = $vinculosMatrizUsuario ?? 0;
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card shadow-sm border-left-primary">
            <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
                <span class="font-weight-bold text-gray-800">
                    Resumen de tu Dependencia / Enlace
                </span>
                @if(session('enlace'))
                    <small class="text-muted">Enlace: {{ session('enlace') }}</small>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Fila 1: Acciones y Párrafos --}}
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Acciones Asignadas
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($totalAccionesUsuario) }}
                </div>
                <small class="text-muted">
                    Activas: {{ $accionesActivasUsuario }} · Reportan 4to: {{ $accionesReportan4toUsuario }}
                </small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow border-left-success h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Párrafos Redactados
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($totalParrafosUsuario) }}
                </div>
                <small class="text-muted">
                    Ordenados: {{ $parrafosOrdenadosUsuario }} · Sin ordenar: {{ $parrafosSinOrdenarUsuario }}
                </small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow border-left-info h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                    Ordenamiento CT
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $pctOrdenamientoUsuario }}%
                </div>
                <small class="text-muted">
                    Avance en párrafos de tu dependencia
                </small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Complementos
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($totalComplementosUsuario) }}
                </div>
                <small class="text-muted">
                    Medios vinculados a tus párrafos
                </small>
            </div>
        </div>
    </div>
</div>

{{-- Fila 2: Matriz y Solicitudes --}}
<div class="row">
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card shadow border-left-secondary h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                    Asignaciones en Matriz
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($vinculosMatrizUsuario) }}
                </div>
                <small class="text-muted">
                    Participaciones (P / CT) en Informe 2
                </small>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card shadow border-left-danger h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                    Solicitudes de Alta PPA
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($solicitudesAltaUsuario) }}
                </div>
                <small class="text-muted">
                    Registradas por tu dependencia
                </small>
            </div>
        </div>
    </div>
</div>