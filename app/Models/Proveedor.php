<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedor';
    protected $primaryKey = 'idProveedor';
    public $timestamps = false;
    protected $fillable = ['nombre', 'apellido', 'documento', 'direccion', 'telefono', 'correo'];
}
