<?php

namespace App\Http\Controllers;

use App\Models\Dependencia;
use App\Models\MatrizCoordinacion;
use App\Models\InformeParrafo;
use App\Models\InformeMedio;
use App\Models\TemaPED;
use App\Models\InformeAccion;
use App\Models\InformeAccionTemporal;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $idDependencia = session('idDependencia');

        $esAdministrador = $user
            && $user->hasRole('administrador')
            && $idDependencia == 0
            && $user->cuenta != 'SIIBIEN.IARTO';

        if (! $esAdministrador) {
            $datosDependencia = $this->resumenPorDependencia((int) $idDependencia);

            return view('main', array_merge([
                'esAdministrador' => false,
                'idDependencia'   => $idDependencia,
            ], $datosDependencia));
        }

        $datosAdmin = $this->resumenGeneralAdmin();

        return view('main', array_merge([
            'esAdministrador' => true,
        ], $datosAdmin));
    }

    private function resumenPorDependencia(int $idDependencia): array
    {
        if ($idDependencia <= 0) {
            return [
                'totalAccionesUsuario'      => 0,
                'accionesActivasUsuario'    => 0,
                'accionesReportan4toUsuario'=> 0,
                'totalParrafosUsuario'      => 0,
                'parrafosOrdenadosUsuario'  => 0,
                'parrafosSinOrdenarUsuario' => 0,
                'pctOrdenamientoUsuario'    => 0,
                'totalComplementosUsuario'  => 0,
                'solicitudesAltaUsuario'    => 0,
                'vinculosMatrizUsuario'     => 0,
            ];
        }

        $accionesQuery = InformeAccion::where('idDependencia', $idDependencia);
        $idsAcciones = (clone $accionesQuery)->pluck('id');

        $parrafosQuery = InformeParrafo::whereIn('informe_acciones_id', $idsAcciones);

        $totalParrafos = (clone $parrafosQuery)->count();
        $parrafosOrdenados = (clone $parrafosQuery)->whereNotNull('orden_ct')->count();
        $parrafosSinOrdenar = (clone $parrafosQuery)->whereNull('orden_ct')->count();

        $pctOrdenamiento = $totalParrafos > 0
            ? round(($parrafosOrdenados / $totalParrafos) * 100, 1)
            : 0;

        $totalComplementos = InformeMedio::join(
                'informe_parrafos',
                'informe_parrafos.id',
                '=',
                'informe_medios.idParrafo'
            )
            ->whereIn('informe_parrafos.informe_acciones_id', $idsAcciones)
            ->count();

        $solicitudesAlta = InformeAccionTemporal::where('idDependencia', $idDependencia)
            ->count();

        $vinculosMatriz = MatrizCoordinacion::where('informe', 2)
            ->where('dependencias_id', $idDependencia)
            ->count();

        return [
            'totalAccionesUsuario'       => (clone $accionesQuery)->count(),
            'accionesActivasUsuario'     => (clone $accionesQuery)->where('status', 1)->count(),
            'accionesReportan4toUsuario' => (clone $accionesQuery)->where('reporta4to', 1)->count(),
            'totalParrafosUsuario'       => $totalParrafos,
            'parrafosOrdenadosUsuario'   => $parrafosOrdenados,
            'parrafosSinOrdenarUsuario'  => $parrafosSinOrdenar,
            'pctOrdenamientoUsuario'     => $pctOrdenamiento,
            'totalComplementosUsuario'   => $totalComplementos,
            'solicitudesAltaUsuario'     => $solicitudesAlta,
            'vinculosMatrizUsuario'      => $vinculosMatriz,
        ];
    }

    private function resumenGeneralAdmin(): array
    {
        $totalSolicitudesAlta = InformeAccionTemporal::count();

        $totalDependencias = Dependencia::where('status', 1)->count();

        $totalP = MatrizCoordinacion::where('informe', 2)
            ->where('tipo', 'P')
            ->count();

        $totalCT = MatrizCoordinacion::where('informe', 2)
            ->where('tipo', 'CT')
            ->count();

        $totalVinculos = $totalP + $totalCT;

        $depsActivas = MatrizCoordinacion::where('informe', 2)
            ->distinct('dependencias_id')
            ->count('dependencias_id');

        $totalAsignacionesInfo = MatrizCoordinacion::where('informe', 2)
            ->count();

        $registrosMatriz = MatrizCoordinacion::where('informe', 2)
            ->select('dependencias_id', 'tipo', 'idTemaPED')
            ->get();

        $queryParrafos = InformeParrafo::join(
                'informe_acciones',
                'informe_acciones.id',
                '=',
                'informe_parrafos.informe_acciones_id'
            )
            ->where('informe_acciones.status', 1)
            ->where('informe_acciones.reporta4to', 1);

        $totalParrafos = (clone $queryParrafos)->count();

        $parrafosOrdenados = (clone $queryParrafos)
            ->whereNotNull('informe_parrafos.orden_ct')
            ->count();

        $parrafosSinOrdenar = (clone $queryParrafos)
            ->whereNull('informe_parrafos.orden_ct')
            ->count();

        $parrafosValidos = (clone $queryParrafos)
            ->select(
                'informe_parrafos.id as idParrafo',
                'informe_parrafos.orden_ct',
                'informe_acciones.idTemaPED',
                'informe_acciones.idDependencia'
            )
            ->get();

        $pctOrdenamiento = $totalParrafos > 0
            ? round(($parrafosOrdenados / $totalParrafos) * 100, 1)
            : 0;

        $totalComplementos = InformeMedio::join(
                'informe_parrafos',
                'informe_parrafos.id',
                '=',
                'informe_medios.idParrafo'
            )
            ->join(
                'informe_acciones',
                'informe_acciones.id',
                '=',
                'informe_parrafos.informe_acciones_id'
            )
            ->where('informe_acciones.status', 1)
            ->where('informe_acciones.reporta4to', 1)
            ->count();

        $estados = InformeAccionTemporal::query()
            ->select(
                'estado',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $datosEstados = [
            (int) ($estados['aceptado'] ?? 0),
            (int) ($estados['rechazado'] ?? 0),
            (int) ($estados['pendiente'] ?? 0),
        ];

        $tipos = InformeAccionTemporal::query()
            ->select(
                'tipo',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tipo')
            ->pluck('total', 'tipo');

        $datosTipos = [
            (int) ($tipos['accion'] ?? $tipos['Accion'] ?? 0),
            (int) ($tipos['programa'] ?? $tipos['Programa'] ?? 0),
            (int) ($tipos['proyecto'] ?? $tipos['Proyecto'] ?? 0),
        ];

        $dependenciasSolicitudes = InformeAccionTemporal::join(
                'dependencia',
                'dependencia.idDependencia',
                '=',
                'informe_acciones_temporal.idDependencia'
            )
            ->select(
                'dependencia.dependenciaNombre',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('dependencia.dependenciaNombre')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $labelsDependencias = $dependenciasSolicitudes
            ->pluck('dependenciaNombre')
            ->toArray();

        $datosDependencias = $dependenciasSolicitudes
            ->pluck('total')
            ->toArray();

        $paresConParrafos = [];

        foreach ($parrafosValidos as $p) {
            $paresConParrafos[
                $p->idTemaPED . '-' . $p->idDependencia
            ] = true;
        }

        $enviadosRevision = $registrosMatriz
            ->filter(function ($item) use ($paresConParrafos) {
                $clave =
                    $item->idTemaPED .
                    '-' .
                    $item->dependencias_id;

                return isset($paresConParrafos[$clave]);
            })
            ->count();

        $temas = TemaPED::select(
            'idTemaPED',
            'temaPEDClave',
            'idEjePED'
        )->get();

        $resumenPorEje = [];
        $mapTemaAEje = [];

        foreach ($temas as $tema) {
            $clave = trim((string) $tema->temaPEDClave);
            $prefijo = explode('.', $clave)[0] ?? '';

            if (in_array($prefijo, ['1', '2', '3', '4', '5'], true)) {
                $nombreEje = 'Eje ' . $prefijo;
            } elseif ($prefijo === '6') {
                $nombreEje = 'Transversales';
            } else {
                $nombreEje = $tema->idEjePED
                    ? 'Eje ' . $tema->idEjePED
                    : null;
            }

            if ($nombreEje) {
                $mapTemaAEje[$tema->idTemaPED] = $nombreEje;

                if (!isset($resumenPorEje[$nombreEje])) {
                    $resumenPorEje[$nombreEje] = [
                        'ordenados' => 0,
                        'sin_ordenar' => 0,
                    ];
                }
            }
        }

        foreach ($parrafosValidos as $p) {
            $eje = $mapTemaAEje[$p->idTemaPED] ?? null;

            if (!$eje) {
                continue;
            }

            if ($p->orden_ct === null) {
                $resumenPorEje[$eje]['sin_ordenar']++;
            } else {
                $resumenPorEje[$eje]['ordenados']++;
            }
        }

        ksort($resumenPorEje);

        $labelsEjes = array_keys($resumenPorEje);
        $datosOrdenados = array_column($resumenPorEje, 'ordenados');
        $datosSinOrdenar = array_column($resumenPorEje, 'sin_ordenar');

        $accionesInforme = InformeAccion::select(
            'id',
            'reporta4to',
            'status',
            'creacion',
            'alineacion_la',
            'ae_cuadros',
            'parrafos_max'
        )->get();

        $totalAccionesInforme = $accionesInforme->count();

        $accionesReportan4to = $accionesInforme
            ->where('reporta4to', 1)
            ->count();

        $accionesNoReportan4to = $accionesInforme
            ->where('reporta4to', 0)
            ->count();

        $accionesActivas = $accionesInforme
            ->where('status', 1)
            ->count();

        $accionesAutomaticas = $accionesInforme
            ->where('creacion', 'a')
            ->count();

        $accionesManuales = $totalAccionesInforme - $accionesAutomaticas;

        $limiteTotalParrafos = (int) $accionesInforme
            ->sum('parrafos_max');

        $accionesConAnexo = $accionesInforme
            ->filter(function ($acc) {
                return !empty(trim((string) $acc->ae_cuadros));
            })
            ->count();

        $idsAcciones = $accionesInforme->pluck('id');

        $parrafosPorAccion = $idsAcciones->isNotEmpty()
            ? InformeParrafo::whereIn(
                'informe_acciones_id',
                $idsAcciones
            )
            ->selectRaw(
                'informe_acciones_id, COUNT(*) as total'
            )
            ->groupBy('informe_acciones_id')
            ->pluck('total', 'informe_acciones_id')
            : collect();

        $totalParrafosAcciones = (int) $parrafosPorAccion->sum();

        return compact(
            'totalP',
            'totalCT',
            'totalVinculos',
            'depsActivas',
            'totalDependencias',
            'totalParrafos',
            'parrafosOrdenados',
            'parrafosSinOrdenar',
            'pctOrdenamiento',
            'totalComplementos',
            'enviadosRevision',
            'totalAsignacionesInfo',
            'resumenPorEje',
            'labelsEjes',
            'datosOrdenados',
            'datosSinOrdenar',
            'totalAccionesInforme',
            'accionesReportan4to',
            'accionesNoReportan4to',
            'accionesActivas',
            'accionesAutomaticas',
            'accionesManuales',
            'limiteTotalParrafos',
            'accionesConAnexo',
            'totalParrafosAcciones',
            'totalSolicitudesAlta',
            'datosEstados',
            'datosTipos',
            'labelsDependencias',
            'datosDependencias'
        );
    }
}