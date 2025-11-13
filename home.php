<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Gui</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:linear-gradient(45deg,blue, purple);
            text-align: center;
            color: white;
        }

        .box{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            background-color: rgba(0, 0, 0, 0.5);
            padding: 30px;
            border-radius: 15px;
        }

        a{
            text-decoration: none;
            color: white;
            border: 3px solid darkviolet;
            border-radius: 8px;
            padding: 10px;
        }

        a:hover{
        background-color: purple;
        }
    </style>
</head>
<body>
    <h1>Olá Seja Bem vindo</h1>
    <div class="box">

    <a href="login.php">Login</a>
    <a href="Formulario.php">Cadastre-se</a>
    </div>
</body>
</html>