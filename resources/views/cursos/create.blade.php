<h3>Agregar Curso</h3>

<form method="POST" action="{{ route('cursos.store', $cv) }}">
    @csrf
    <input name="nombre" placeholder="Nombre del curso">
    <input name="institucion" placeholder="Institución">
    <input type="date" name="fecha_inicio">
    <input type="date" name="fecha_fin">
    <input name="duracion_horas" placeholder="Horas">
    <input name="folio" placeholder="Folio">
    <button>Guardar</button>
</form>
