<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    {{ 'Este es un ciclo for en Blade' }}
    @for ($i = 0; $i < 10; $i++)
        <p>El valor de i es: {{ $i }}</p>
    @endfor


    {{ 'Ciclo while' }}

    @php $i=1; @endphp

    @while($i<10)
        <br> El valor de i es: {{ $i++ }}
    @endwhile

        <br>
        <br>

    {{ 'Este es un condicional simple' }}

    @php
        $dias = 6;
    @endphp

    @if ($dias == 6)
        El día es sábado!
    @endif

        <br>
        <br>

    {{'Este es un condicional compuesto'}}
    {{$users=6}}
    @if($users===1)
        Solo hay un usuario!
        <br>
    @elseif ($users>1)
        Hay muchos usuarios!
        <br>
    @else
        No hay ningún usuario:
        <br>
    @endif

    {{'Este es un switch'}}
    @php $letra="a"; @endphp
    @switch ($letra)
    @case ("a")
        la letra es "a"
    @break
    @case ("b")
        la letra es "b"
    @break
    @default
        Este es un código que se ejecutará si no era ninguno de los estados anteriores.
    @endswitch

</body>
</html>