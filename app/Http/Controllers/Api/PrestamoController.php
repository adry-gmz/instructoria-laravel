<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        // Lista todos los préstamos [cite: 19]
        return response()->json(Prestamo::with('usuario')->get(), 200);
    }

    public function store(Request $request)
    {
        // Crea un nuevo registro de préstamo [cite: 23]
        $prestamo = Prestamo::create($request->all());
        return response()->json($prestamo, 201);
    }

    public function show($id)
    {
        // Muestra un préstamo en detalle [cite: 22]
        $prestamo = Prestamo::with('usuario')->find($id);
        if (!$prestamo) return response()->json(['message' => 'Préstamo no encontrado'], 404);
        return response()->json($prestamo, 200);
    }

    public function update(Request $request, $id)
    {
        // Actualiza las fechas o el usuario del préstamo [cite: 24]
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['message' => 'Préstamo no encontrado'], 404);
        $prestamo->update($request->all());
        return response()->json($prestamo, 200);
    }

    public function destroy($id)
    {
        // Elimina el registro [cite: 25]
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['message' => 'Préstamo no encontrado'], 404);
        $prestamo->delete();
        return response()->json(['message' => 'Préstamo eliminado'], 200);
    }
}