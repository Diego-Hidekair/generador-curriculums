
<form method="POST" action="{{ route('cvs.update', $cv) }}">
    @csrf
    @method('PUT')

    <input name="nombre_completo" value="{{ $cv->persona->nombre_completo }}">
    <input name="lugar_nacimiento" value="{{ $cv->persona->lugar_nacimiento }}">
    <input type="date" name="fecha_nacimiento" value="{{ $cv->persona->fecha_nacimiento }}">
    <input name="nacionalidad" value="{{ $cv->persona->nacionalidad }}">
    <input name="documento_identidad" value="{{ $cv->persona->documento_identidad }}">
    <input name="direccion" value="{{ $cv->persona->direccion }}">
    <input name="zona" value="{{ $cv->persona->zona }}">
    <input name="telefono" value="{{ $cv->persona->telefono }}">
    <input name="nit" value="{{ $cv->persona->nit }}">
    <input name="email" value="{{ $cv->persona->email }}">

    <button type="submit">Actualizar CV</button>
</form>