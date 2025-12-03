<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Empresa;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    public function index()
    {
        $encuestas = Encuesta::with('empresa')->get();
        return view('encuestas.index', compact('encuestas'));
    }

    public function create()
    {
        $empresas = Empresa::all();
        return view('encuestas.create', compact('empresas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'empresa_id' => 'required',
            'titulo' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
        ]);

        Encuesta::create($request->all());

        return redirect()->route('encuestas.index')->with('success', 'Encuesta creada');
    }

    public function edit(Encuesta $encuesta)
    {
        $empresas = Empresa::all();
        return view('encuestas.edit', compact('encuesta', 'empresas'));
    }

    public function update(Request $request, Encuesta $encuesta)
    {
        $encuesta->update($request->all());
        return redirect()->route('encuestas.index')->with('success', 'Encuesta actualizada');
    }

    public function destroy(Encuesta $encuesta)
    {
        $encuesta->delete();
        return redirect()->route('encuestas.index')->with('success', 'Encuesta eliminada');
    }
}
