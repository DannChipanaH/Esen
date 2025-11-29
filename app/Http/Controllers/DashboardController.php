<?php

namespace App\Http\Controllers;

use App\Models\Acta;
use App\Models\Asistencia;
use App\Models\Documento;
use App\Models\Reunion;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isSecretario()) {
            return $this->dashboardSecretario();
        } else {
            return $this->dashboardMiembro();
        }
    }

    /**
     * Dashboard for secretaries with full system statistics.
     */
    private function dashboardSecretario()
    {
        // Estadísticas de Reuniones
        $totalReuniones = Reunion::count();
        $reunionesProgramadas = Reunion::where('estado', 'programada')->count();
        $reunionesFinalizadas = Reunion::where('estado', 'finalizada')->count();

        // Estadísticas de Actas
        $totalActas = Acta::count();
        $actasBorradores = Acta::where('estado_acta', 'borrador')->count();
        $actasAprobadas = Acta::where('estado_acta', 'aprobada')->count();

        // Estadísticas de Documentos
        $totalDocumentos = Documento::count();
        $documentosCurriculos = Documento::where('categoria', 'curriculo')->count();
        $documentosResoluciones = Documento::where('categoria', 'resolucion')->count();
        $documentosOtros = Documento::where('categoria', 'otro')->count();

        // Estadísticas de Miembros
        $miembrosActivos = User::where('activo', true)->count();
        $miembrosInactivos = User::where('activo', false)->count();

        // Próximas 5 reuniones
        $proximasReuniones = Reunion::with('creador')
            ->where('fecha_hora', '>=', now())
            ->orderBy('fecha_hora', 'asc')
            ->limit(5)
            ->get();

        // Reuniones sin acta (finalizadas sin acta)
        $reunionesSinActa = Reunion::with('creador')
            ->where('estado', 'finalizada')
            ->whereDoesntHave('acta')
            ->orderBy('fecha_hora', 'desc')
            ->get();

        // Actas en borrador
        $actasEnBorrador = Acta::with('reunion')
            ->where('estado_acta', 'borrador')
            ->orderBy('created_at', 'desc')
            ->get();

        // Últimos 5 documentos
        $documentosRecientes = Documento::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $data = compact(
            'totalReuniones',
            'reunionesProgramadas',
            'reunionesFinalizadas',
            'totalActas',
            'actasBorradores',
            'actasAprobadas',
            'totalDocumentos',
            'documentosCurriculos',
            'documentosResoluciones',
            'documentosOtros',
            'miembrosActivos',
            'miembrosInactivos',
            'proximasReuniones',
            'reunionesSinActa',
            'actasEnBorrador',
            'documentosRecientes'
        );

        return view('dashboard', $data);
    }

    /**
     * Dashboard for members with personal statistics.
     */
    private function dashboardMiembro()
    {
        $user = auth()->user();

        // Mis estadísticas de asistencia
        $misAsistencias = Asistencia::where('user_id', $user->id)->get();
        $misReunionesTotal = $misAsistencias->count();
        $misPresentes = $misAsistencias->where('estado', 'presente')->count();
        $misFaltas = $misAsistencias->where('estado', 'falta')->count();
        $misLicencias = $misAsistencias->where('estado', 'licencia')->count();

        // Calcular porcentaje de asistencia
        $miAsistenciaPorcentaje = $misReunionesTotal > 0 
            ? round(($misPresentes / $misReunionesTotal) * 100, 1)
            : 0;

        // Mis próximas 5 reuniones
        $misProximasReuniones = Reunion::with(['asistencias' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }])
            ->where('fecha_hora', '>=', now())
            ->orderBy('fecha_hora', 'asc')
            ->limit(5)
            ->get();

        // Última acta aprobada
        $ultimaActaAprobada = Acta::with('reunion')
            ->where('estado_acta', 'aprobada')
            ->orderBy('fecha_aprobacion', 'desc')
            ->first();

        // Últimos 5 documentos del sistema
        $documentosRecientes = Documento::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $data = compact(
            'misReunionesTotal',
            'miAsistenciaPorcentaje',
            'misPresentes',
            'misFaltas',
            'misLicencias',
            'misProximasReuniones',
            'ultimaActaAprobada',
            'documentosRecientes'
        );

        return view('dashboard', $data);
    }
}
