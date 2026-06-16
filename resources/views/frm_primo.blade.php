<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>OPERACION DE NÚMEROS PRIMOS</h1>

<form action="/primo" method="POST">
    @csrf

    <label>
        Número:
        <br>
        <input type="number" name="numero">
    </label>

    <br><br>

    <button type="submit">Verificar</button>
</form>
</body>
</html>