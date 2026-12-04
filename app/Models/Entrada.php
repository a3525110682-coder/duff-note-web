<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Entrada extends Model
{
    protected $table = 'entradas';
    protected $primaryKey = 'idEntrada';
    public $timestamps = false;
    protected $fillable = ['codigo', 'nomProd', 'stock', 'fecha', 'precioEntrada', 'precioVenta', 'total', 'idCategoria', 'idProveedor'];

    public function categoria() { return $this->belongsTo(Categoria::class, 'idCategoria', 'idCategoria'); }
    public function proveedor() { return $this->belongsTo(Proveedor::class, 'idProveedor', 'idProveedor'); }
}
