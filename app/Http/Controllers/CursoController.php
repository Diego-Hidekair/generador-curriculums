<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function create(Cv $cv)
    {
        return view('cursos.create', compact('cv'));
    }

    public function store(Request $request, Cv $cv)
    {
        $cv->cursos()->create($request->all());
        return redirect()->route('cvs.edit', $cv);
    }
}

