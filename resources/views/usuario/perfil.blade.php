<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
</head>
<body>

    <h2>Mi Perfil</h2>

    <p><strong>Nombre:</strong> {{ $usuario->name }}</p>
    <p><strong>Usuario:</strong> {{ $usuario->username }}</p>
    <p><strong>Email:</strong> {{ $usuario->email }}</p>
    <p><strong>Rol:</strong> {{ $usuario->rol }}</p>
    <p><strong>Registrado el:</strong> {{ $usuario->created_at }}</p>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar Sesión</button>
    </form>

</body>
</html>