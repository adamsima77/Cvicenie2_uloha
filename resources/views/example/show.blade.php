<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zobrazenie dát</title>
</head>
<body>
<h1>Postupnosť:</h1>
<ul>
        @foreach ($data as $number)
            <li>{{ $number }}</li>
        @endforeach
    </ul>

<p>
    <a href="/example/create">Späť na formulár</a>
</p>

</body>
</html>