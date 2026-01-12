<h1>Listado de CVs</h1>

<a href="{{ route('cvs.create') }}">Crear nuevo CV</a>

<ul>
@foreach ($cvs as $cv)
    <li>
        {{ $cv->persona->nombre_completo }}
        <a href="{{ route('cvs.edit', $cv) }}">Editar</a>
    </li>
@endforeach
</ul>
