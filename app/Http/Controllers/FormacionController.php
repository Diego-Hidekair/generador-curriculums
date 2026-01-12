<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Formacion;
use Illuminate\Http\Request;

class FormacionController extends Controller
{
    public function create(Cv $cv)
    {
        return view('formaciones.create', compact('cv'));
    }

    public function store(Request $request, Cv $cv)
    {
        $cv->formaciones()->create([
            'nivel' => $request->nivel,
            'titulo' => $request->titulo,
            'institucion' => $request->institucion,
            'fecha_titulacion' => $request->fecha_titulacion,
            'folio' => $request->folio,
        ]);

        return redirect()->route('cvs.edit', $cv);
    }

    public function edit(Cv $cv, Formacion $formacion)
    {
        return view('formaciones.edit', compact('cv', 'formacion'));
    }

    public function update(Request $request, Cv $cv, Formacion $formacion)
    {
        $formacion->update($request->all());

        return redirect()->route('cvs.edit', $cv);
    }

    public function destroy(Cv $cv, Formacion $formacion)
    {
        $formacion->delete();

        return redirect()->route('cvs.edit', $cv);
    }
}

