<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetalleSalida extends Model
{
    protected $table = 'detalle_salida';
    protected $primaryKey = 'idDetalle';
    public $timestamps = false;
    protected $fillable = ['idSalida', 'idProducto', 'cantidad', 'precio_unitario', 'importe'];

    public function producto() { return $this->belongsTo(Entrada::class, 'idProducto', 'idEntrada'); }
}
