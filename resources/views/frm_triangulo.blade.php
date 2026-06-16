<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>OPERACION DE ÁREA DEL TRIÁNGULO</h1>

<form action="/triangulo" method="POST">
    @csrf

    <label>
        Base:
        <br>
        <input type="number" name="base">
    </label>

    <br><br>

    <label>
        Altura:
        <br>
        <input type="number" name="altura">
    </label>

    <br><br>

    <button type="submit">Calcular</button>
</form>
</body>
</html>