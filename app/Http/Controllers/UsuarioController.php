<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderBy('idUsuario')->get();
        return view('dashboard.usuarios', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'nullable|string|max:50',
            'correo' => 'nullable|email|max:50',
            'tipoUsuario' => 'required|in:Administrador,Cajero,Almacenista',
            'usuario' => 'required|string|max:25|unique:usuarios,usuario',
            'password' => 'required|string|min:4',
        ]);

        Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido ?? '',
            'correo' => $request->correo ?? '',
            'tipoUsuario' => $request->tipoUsuario,
            'usuario' => $request->usuario,
            'password' => Hash::make($request->password),
            'activo' => 1,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }
}
