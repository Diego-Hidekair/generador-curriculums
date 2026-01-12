<h3>Nueva Formación Académica</h3>

<form method="POST" action="{{ route('formaciones.store', $cv) }}">
    @csrf
    <input name="nivel" placeholder="Nivel">
    <input name="titulo" placeholder="Título">
    <input name="institucion" placeholder="Institución">
    <input type="date" name="fecha_titulacion">
    <input name="folio" placeholder="Folio">
    <button type="submit">Guardar</button>
</form>
