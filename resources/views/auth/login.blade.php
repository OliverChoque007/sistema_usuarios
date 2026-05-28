<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INCIO SESIONM</title>
</head>
<body>
    <h1>OLIVER CHOQUE PACHACUTI</h1>
    <h1>INCIOO DE SESION</h1>

    @if ($errors->any())
        <p style="color:red">{{$errors->first()}}</p>
    @endif

    <form action="{{route('auth.login')}}" method="POST">
        @csrf
        <label> Usuario: </label>
        <input type="text" name="username" required> <br>
        <label>CONTRASENA: </label>
        <input type="password" name="password" required> <br> <br>
        <button type="submit">INGRESAR</button>
    </form>
</body>
</html>