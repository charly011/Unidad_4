<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Sensor;

class SensorController extends Controller
{
    public function index()
    {
        // Se obtiene un array/colección para la vista
        $datos = DB::table('sensors')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->pluck('sensor1')
            ->reverse() // opcional: que los más recientes queden al final
            ->map(fn($v) => floatval($v))
            ->values();

        return view('welcome', compact('datos'));
    }

    // Endpoint API para que fetch('/api/sensores') devuelva JSON
    public function apiIndex()
    {
        $datos = DB::table('sensors')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->pluck('sensor1')
            ->reverse()
            ->map(fn($v) => floatval($v))
            ->values();

        return response()->json($datos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'valor' => 'required|numeric',
        ]);

        $sensor = new Sensor();
        $sensor->sensor1 = $request->valor;
        $sensor->save();

        // mantener máximo 20 registros
        $maxRegistros = 20;
        $total = Sensor::count();
        if ($total > $maxRegistros) {
            $excedente = $total - $maxRegistros;
            Sensor::orderBy('created_at', 'asc')->limit($excedente)->delete();
        }

        return response()->json(['mensaje' => 'Datos guardados y limpieza realizada']);
    }
}
