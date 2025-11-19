<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CategoriaFormRequest;
use App\Models\Categoria;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Consultamos todas los categorias que existan, adicional se muestran las categorias paginadas en 10
        return Categoria::query()
        ->withCount('productos')
        ->orderBy('id','desc')
        ->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validamos los datos
        $data = $request->validate([
            'nombre'=> 'required|string|max:255|unique:categorias,nombre',
            'descripcion'=>'nullable|string|',
            'activa' => 'boolean'
        ]);

        // Se agrega el registro a la base de datos
        $categoria =Categoria::create($data);

        //Devolvemos una respuesta
        return response()->json($categoria, Response::HTTP_CREATED);

    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria): JsonResponse
    {
        // Devolvemos las categorias
        return response()->json([
            'success' => true,
            'data' => $categoria
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria): JsonResponse
    {
        // Validamos los datos
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string',
            'activa' => 'boolean',
        ]);

        $categoria->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Categoria actualizada exitosamente',
            'data' => $categoria->fresh()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria): JsonResponse
    {
        // Eliminamos la categoria seleccionada
        $categoria->delete();

        return response()->json([
            'success' => true,
            'message' => 'Categoria eliminada exitosamente'
        ]);
    }
}
