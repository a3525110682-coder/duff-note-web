<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';
    protected $primaryKey = 'idMovimiento';
    public $timestamps = false;
    protected $fillable = ['idProducto', 'tipo', 'cantidad', 'fecha_movimiento', 'observacion'];

    public function producto() { return $this->belongsTo(Entrada::class, 'idProducto', 'idEntrada'); }
}
