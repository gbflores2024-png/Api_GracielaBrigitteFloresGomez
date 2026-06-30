<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaApiController extends Controller
{
    public function index()
    {
        return response()->json(Categoria::all());
    }

    public function store(Request $request)
    {
        $categoria = Categoria::create($request->all());

        return response()->json($categoria, 201);
    }

    public function show(string $id)
    {
        return response()->json(
            Categoria::findOrFail($id)
        );
    }

    public function update(Request $request, string $id)
    {
        $categoria = Categoria::findOrFail($id);

        $categoria->update($request->all());

        return response()->json($categoria);
    }

    public function destroy(string $id)
    {
        Categoria::destroy($id);

        return response()->json([
            'message' => 'Categoria eliminada'
        ]);
    }
}