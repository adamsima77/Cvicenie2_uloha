<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulár</title>
</head>
<body>
<h1>Fibonacci</h1>
<form method="POST" action="/example/show_result">
    @csrf
    <input type = "text" name = "fibonacci">
    <button type="submit">Odoslať</button>
</form>

</body>
</html>