<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        // Consultamos todos los productos con su categoria asociada
        return Producto::query()
        ->with('categoria')
        ->orderBy('id','desc')
        ->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        //
        $data = $request->validate([
            'id_categoria' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'codigo' => 'required|string|max:255|unique:productos,sku',
            'precio' => 'required|numeric|min:0',
            'activo' => 'boolean',

        ]);
        
        // Se agrega el registro a la base de datos
        $producto = Producto::create($data);
        
        //Devolvemos una respuesta
        return response()->json([
            'success' => true,
            'message' => 'Producto creado exitosamente',
            'data' => $producto
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto): JsonResponse
    {
        // Devolvemos los productos
        return response()->json([
            'success' => true,
            'data' => $producto
        ]);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto): JsonResponse
    {
        //
        $data = $request->validate([
            'categoria_id' => 'sometimes|required|exists:categorias,id',
            'nombre' => 'sometimes|required|string|max:255|unique:productos,nombre,' . $producto->id,
            'sku' => 'sometimes|required|string|max:255|unique:productos,sku,' . $producto->id,
            'stock' => 'sometimes|required|integer|min:0',
            'precio' => 'sometimes|required|numeric|min:0',
            'activo' => 'sometimes|boolean',

        ]);

        $producto->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado exitosamente',
            'data' => $producto->fresh()
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto): JsonResponse
    {
        // Elimina el producto
        $producto->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado exitosamente'
        ]);
    }

}
