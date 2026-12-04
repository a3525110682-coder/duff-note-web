<?php
namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresa = Empresa::first();
        return view('dashboard.empresa', compact('empresa'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'rfc' => 'required|string|max:18',
            'nombre' => 'required|string|max:30',
            'slogan' => 'required|string|max:60',
            'mensaje' => 'required|string|max:50',
        ]);

        $empresa = Empresa::first();
        if ($empresa) {
            $empresa->update($request->only(['rfc', 'nombre', 'slogan', 'mensaje']));
        } else {
            Empresa::create([
                'rfc' => $request->rfc,
                'nombre' => $request->nombre,
                'slogan' => $request->slogan,
                'logo' => 'logo_duffnote.png',
                'mensaje' => $request->mensaje,
            ]);
        }

        return redirect()->route('empresa.index')->with('success', 'Datos de la empresa actualizados.');
    }
}
