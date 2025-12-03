<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use App\Models\Respuesta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RespuestaController extends Controller
{
    public function store(Request $request, Pregunta $pregunta)
    {
        $request->validate([
            'respuesta' => 'required'
        ]);

        Respuesta::create([
            'pregunta_id' => $pregunta->id,
            'user_id' => Auth::id(),
            'respuesta' => $request->respuesta
        ]);

        return back()->with('success', 'Respuesta guardada');
    }
}
