<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN</title>
</head>
<body>
    <h1>PANEL DE ADMINISTRADOR</h1>
    <p>BIENVENIDO  {{Auth::user()->name}}</p>
    <form action="{{route('logout')}}" method="POST">
        @csrf 
        <button type="submit"> FINALIZAR MI SESION </button>
    </form>

    <hr>
    <h2>GESTIONAR USUARIOS REGISTRADOS</h2>
    <a href="{{route('admin.crear')}}"><button>NUEVO USUARIO</button></a>
    <br><br>
    <table border="1">
        <tr>
            <th>N~</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
        @foreach ($usuarios as $index => $u)
        <tr>
            <td>{{$index+1}}</td>
            <td>{{$u->name}}</td>
            <td>{{$u->username}}</td>
            <td>{{$u->email}}</td>
            <td>{{$u->rol}}</td>
            <td>
                <a href="{{route('admin.editar', $u->id) }}"><button>EDITAR</button></a>
                <a href="{{route('admin.eliminar', $u->id)}}" onclick = "return confirm('ESTAS SEGURO DE ESTA ACCION?')"><button>BORRAR</button></a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>