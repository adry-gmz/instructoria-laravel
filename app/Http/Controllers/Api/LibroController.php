<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        // Retorna todos los libros con su categoría [cite: 19]
        return response()->json(Libro::with('categoria')->get(), 200);
    }

    public function store(Request $request)
    {
        // Guarda un nuevo libro [cite: 23]
        $libro = Libro::create($request->all());
        return response()->json($libro, 201);
    }

    public function show($id)
    {
        // Busca un libro específico [cite: 22]
        $libro = Libro::with(['categoria', 'autores'])->find($id);
        if (!$libro) return response()->json(['message' => 'Libro no encontrado'], 404);
        return response()->json($libro, 200);
    }

    public function update(Request $request, $id)
    {
        // Actualiza los datos de un libro [cite: 24]
        $libro = Libro::find($id);
        if (!$libro) return response()->json(['message' => 'Libro no encontrado'], 404);
        $libro->update($request->all());
        return response()->json($libro, 200);
    }

    public function destroy($id)
    {
        // Elimina un libro [cite: 25]
        $libro = Libro::find($id);
        if (!$libro) return response()->json(['message' => 'Libro no encontrado'], 404);
        $libro->delete();
        return response()->json(['message' => 'Libro eliminado'], 200);
    }
}