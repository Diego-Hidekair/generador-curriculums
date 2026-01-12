
<form method="POST" action="{{ route('cvs.store') }}">
    @csrf

    <input name="nombre_completo" placeholder="Nombre completo">
    <input name="lugar_nacimiento" placeholder="Lugar de nacimiento">
    <input type="date" name="fecha_nacimiento">
    <input name="nacionalidad" placeholder="Nacionalidad">
    <input name="documento_identidad" placeholder="Documento de identidad">
    <input name="direccion" placeholder="Dirección">
    <input name="zona" placeholder="Zona">
    <input name="telefono" placeholder="Teléfono">
    <input name="nit" placeholder="NIT">
    <input name="email" placeholder="Email">

    <button type="submit">Guardar CV</button>
</form>
