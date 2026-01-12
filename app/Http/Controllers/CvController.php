<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CvController extends Controller
{
    public function index()
    {
        return view('cvs.index', [
            'cvs' => Cv::with('persona')->get()
        ]);
    }

    public function create()
    {
        return view('cvs.create');
    }

    public function store(Request $request)
    {
        $persona = Persona::create([
            'nombre_completo' => $request->nombre_completo,
            'lugar_nacimiento' => $request->lugar_nacimiento,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'nacionalidad' => $request->nacionalidad,
            'documento_identidad' => $request->documento_identidad,
            'direccion' => $request->direccion,
            'zona' => $request->zona,
            'telefono' => $request->telefono,
            'nit' => $request->nit,
            'email' => $request->email,
            'created_by' => Auth::id() ?? 1
        ]);

        Cv::create([
            'persona_id' => $persona->id,
            'created_by' => Auth::id() ?? 1
        ]);

        return redirect()->route('cvs.index');
    }
    public function edit(Cv $cv)
    {
        $cv->load('persona');

        return view('cvs.edit', compact('cv'));
    }

    public function update(Request $request, Cv $cv)
    {
        $cv->persona->update([
            'nombre_completo' => $request->nombre_completo,
            'lugar_nacimiento' => $request->lugar_nacimiento,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'nacionalidad' => $request->nacionalidad,
            'documento_identidad' => $request->documento_identidad,
            'direccion' => $request->direccion,
            'zona' => $request->zona,
            'telefono' => $request->telefono,
            'nit' => $request->nit,
            'email' => $request->email,
        ]);

        $cv->update([
            'updated_by' => auth()->id() ?? 1
        ]);

        return redirect()->route('cvs.index');
    }
}