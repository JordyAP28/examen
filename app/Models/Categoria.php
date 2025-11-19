<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    /** @use HasFactory<\Database\Factories\CategoriasFactory> */
    use HasFactory;

    // Tabla categoria
    protected $table = 'categorias';
    //Habilitamos la insercion de datos
    protected $fillable = [
        'nombre',
        'descripcion',
        'activa',
    ];

    //Relacionamos con la tabla productos
    public function productos() {
        return $this->hasMany(Producto::class,'id_categoria', 'id_categoria');
    }
}
