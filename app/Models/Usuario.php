<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'idUsuario';
    public $timestamps = false;
    protected $fillable = ['nombre', 'apellido', 'correo', 'tipoUsuario', 'usuario', 'password', 'activo'];
    protected $hidden = ['password'];
}
