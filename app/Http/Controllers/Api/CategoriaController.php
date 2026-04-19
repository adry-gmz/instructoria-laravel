<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        return response()->json(Categoria::all(), 200); // [cite: 19]
    }

    public function store(Request $request)
    {
        $categoria = Categoria::create($request->all()); // [cite: 23]
        return response()->json($categoria, 201);
    }

    public function show($id)
    {
        $categoria = Categoria::find($id); // [cite: 22]
        if (!$categoria) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($categoria, 200);
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::find($id); // [cite: 24]
        if (!$categoria) return response()->json(['message' => 'No encontrado'], 404);
        $categoria->update($request->all());
        return response()->json($categoria, 200);
    }

    public function destroy($id)
    {
        $categoria = Categoria::find($id); // [cite: 25]
        if (!$categoria) return response()->json(['message' => 'No encontrado'], 404);
        $categoria->delete();
        return response()->json(['message' => 'Eliminado'], 200);
    }
}