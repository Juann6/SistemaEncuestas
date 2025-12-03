<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use App\Models\Encuesta;
use Illuminate\Http\Request;

class PreguntaController extends Controller
{
    public function index(Encuesta $encuesta)
    {
        $preguntas = $encuesta->preguntas;
        return view('preguntas.index', compact('preguntas', 'encuesta'));
    }

    public function create(Encuesta $encuesta)
    {
        return view('preguntas.create', compact('encuesta'));
    }

    public function store(Request $request, Encuesta $encuesta)
    {
        $request->validate([
            'texto' => 'required',
            'tipo' => 'required',
        ]);

        Pregunta::create([
            'encuesta_id' => $encuesta->id,
            'texto' => $request->texto,
            'tipo' => $request->tipo
        ]);

        return redirect()->route('preguntas.index', $encuesta->id)
            ->with('success', 'Pregunta agregada');
    }

    public function destroy(Pregunta $pregunta)
    {
        $pregunta->delete();
        return back()->with('success', 'Pregunta eliminada');
    }
}
