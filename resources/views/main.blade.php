@extends('layouts.administrador')

@section('encabezado')
    <h5 class="h3 mb-0 text-gray-800">
        Bienvenido {{ session('enlace') }}
    </h5>
@endsection

@section('content')
    @php
        $esAdministrador = $esAdministrador ?? false;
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

    {{-- Encabezado institucional visible para todos los usuarios --}}
    <div class="text-center mb-4">
        <img style="width:300px;opacity:.20" src="{{ asset('images/col_gabinete.svg') }}" alt="">
        <h1>Sistema para el Seguimiento Integral de Indicadores del Bienestar</h1>
        <h1>SIIBien</h1>
    </div>

    {{-- Vista del administrador general --}}
    @includeWhen($esAdministrador, 'dashboard_principal.dashboard_admin')

    <!--
    {{-- Vista de enlaces / dependencias --}}
    @unless($esAdministrador)
        @include('dashboard_principal.dashboard_enlaces')
    @endunless
-->
@endsection

@section('scripts')
    @includeWhen($esAdministrador, 'dashboard_principal.dashboard_admin_scripts')
@endsection