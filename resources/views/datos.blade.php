<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>ENVIAR MENSAJE</h2>
    <form method="post" action="{{ route('store') }}">
    {{ csrf_field() }}
            <input type="text" name="nombre" class="form-control" placeholder="Escribe tu mensaje aqui" value="{{old('nombre')}}"><br><br>
            <input type="email" name="email" class="form-control" placeholder="Escribe tu correo aqui" value="{{old('email')}}"> <br><br>
            <input type="text" name="mensaje" class="form-control" placeholder="Escribe tus comentarios" value="{{old('mensaje')}}"><br><br>
            <input type="submit" value="Enviar" class="btn btn-primary"><br>
    </form>
    @if($errors->any())
    <div class='alert alert-danger'>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
                @endforeach
        </ul>
    </div>
    @endif
</body>
</html>