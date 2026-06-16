<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>OPERACION DE ÁREA DEL CÍRCULO</h1>

<form action="/circulo" method="POST">
    @csrf

    <label>
        Radio:
        <br>
        <input type="number" name="radio">
    </label>

    <br><br>

    <button type="submit">Calcular</button>
</form>
</body>
</html>