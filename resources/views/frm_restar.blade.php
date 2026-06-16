<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<h1>OPERACION DE RESTAR</h1>
    
<form action="/restar" method="POST">
    @csrf

    <label>
        Numero 1:
        <br>
        <input type="number" name="numero1">
    </label>

    <br><br>

    <label>
        Numero 2:
        <br>
        <input type="number" name="numero2">
    </label>

    <br><br>

    <button type="submit">Restar</button>
</form>

</body>
</html>