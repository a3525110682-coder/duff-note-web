<?php
namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderByDesc('idCategoria')->get();
        return view('dashboard.categorias', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|string|max:100|unique:categorias,categoria',
            'ubicacion' => 'nullable|string|max:100',
        ]);

        Categoria::create([
            'categoria' => $request->categoria,
            'ubicacion' => $request->ubicacion ?? '',
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría creada correctamente.');
    }
}
