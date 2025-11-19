<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductosFactory> */
    use HasFactory;

    // Tabla categoria
    protected $table = 'productos';
    //Habilitamos la insercion de datos
    protected $fillable = [
        'id_categoria',
        'id_stock',
        'nombre',
        'codigo',
        'precio',
        'activo',
    ];

    //Se relaciona con la tabla categorias, un producto solo puede pertenecer a una categoria
    public function categorias()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    //Se relacion con la tabla stock
    public function stock() {
        return $this->hasMany(stock::class,'id_stock', 'id_stock');
    }
}
