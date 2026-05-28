<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
</head>
<body>

    <h2>Agregar Usuario</h2>

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('admin.guardar') }}" method="POST">
        @csrf

        <label>Nombre completo:</label>
        <input type="text" name="name" required><br>

        <label>Usuario:</label>
        <input type="text" name="username" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br>

        <label>Rol:</label>
        <select name="rol">
            <option value="usuario">Usuario</option>
            <option value="admin">Administrador</option>
        </select><br><br>

        <button type="submit">Guardar</button>
        <a href="{{ route('admin.index') }}"><button type="button">Cancelar</button></a>
    </form>

</body>
</html>