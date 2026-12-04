<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Salida extends Model
{
    protected $table = 'salidas';
    protected $primaryKey = 'idSalida';
    public $timestamps = false;
    protected $fillable = ['numero_salida', 'fecha', 'idCliente', 'responsable', 'total', 'monto_recibido', 'cambio', 'estado', 'metodo_pago', 'referencia'];

    public function cliente() { return $this->belongsTo(Cliente::class, 'idCliente', 'idCliente'); }
    public function detalles() { return $this->hasMany(DetalleSalida::class, 'idSalida', 'idSalida'); }
}
