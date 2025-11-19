<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    /** @use HasFactory<\Database\Factories\StockFactory> */
    use HasFactory;

    // Tabla categoria
    protected $table = 'stock';
    //Habilitamos la insercion de datos
    protected $fillable = [
        'cantidad',
    ];

    public function productos() {
        return $this->hasMany(Producto::class,'id_stock', 'id_stock');
    }
}
