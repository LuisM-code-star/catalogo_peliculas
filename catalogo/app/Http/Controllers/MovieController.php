<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // GET: Obtener todas las películas
    public function index() {
        return Movie::all();
    }

    // GET: Obtener una película por ID
    public function show($id) {
        $movie = Movie::find($id);
        if ($movie) {
            return response()->json($movie, 200);
        }
        return response()->json(['message' => 'Película no encontrada'], 404);
    }

    // POST: Insertar nueva película
    public function store(Request $request) {
        $movie = Movie::create($request->all());
        return response()->json($movie, 201);
    }

    // PUT: Actualizar una película existente
    public function update(Request $request, $id) {
        $movie = Movie::find($id);
        if ($movie) {
            $movie->update($request->all());
            return response()->json($movie, 200);
        }
        return response()->json(['message' => 'Película no encontrada'], 404);
    }

    // DELETE: Eliminar una película
    public function destroy($id) {
        $movie = Movie::find($id);
        if ($movie) {
            $movie->delete();
            return response()->json(['message' => 'Película eliminada correctamente'], 200);
        }
        return response()->json(['message' => 'Película no encontrada'], 404);
    }
}