<h3>Editar Formación</h3>

<form method="POST" action="{{ route('formaciones.update', [$cv, $formacion]) }}">
    @csrf
    @method('PUT')

    <input name="nivel" value="{{ $formacion->nivel }}">
    <input name="titulo" value="{{ $formacion->titulo }}">
    <input name="institucion" value="{{ $formacion->institucion }}">
    <input type="date" name="fecha_titulacion" value="{{ $formacion->fecha_titulacion }}">
    <input name="folio" value="{{ $formacion->folio }}">

    <button type="submit">Actualizar</button>
</form>

<h3>Formación Académica</h3>

<a href="{{ route('formaciones.create', $cv) }}">Agregar formación</a>

<ul>
@foreach ($cv->formaciones as $formacion)
    <li>
        {{ $formacion->titulo }} - {{ $formacion->institucion }}
        <a href="{{ route('formaciones.edit', [$cv, $formacion]) }}">Editar</a>
    </li>
@endforeach
</ul>
