<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        // Validamos los datos
        $validated = $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'bus_stop_id' => 'required|exists:bus_stops,id',
        ]);

        // Insertamos el registro en la base de datos
        $registerId = DB::table('registers')->insertGetId([
            'bus_id' => $validated['bus_id'],
            'bus_stop_id' => $validated['bus_stop_id'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => '✅ Registro creado correctamente',
            'register_id' => $registerId,
        ], 201);
    }
}
