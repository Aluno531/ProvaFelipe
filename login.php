<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <Style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background-image:  linear-gradient(45deg, blue,purple);
    }

    div{
        background-color: rgba(0, 0, 0, 0.5);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        padding: 80px;
        border-radius: 20px;
        color: white;
    }

    input{
        padding: 15px;
        border: none;
        outline: none;
        font-size: 15px;
    }

    .InputSubmit{
        background-color: blueviolet;
        border: none;
        padding: 15px;
        width: 100%;
        border-radius: 8px;
        color: white;
        font-size: 15px;
    }

    .InputSubmit:hover{
        background-color: darkviolet;
        cursor: pointer;
    }

    a {
        background-color: darkviolet;
        width: 20px;
        padding: 20px;
        border-radius: 10px;
        color: white;
        text-decoration: none;
    }

    a:hover{
        background-color: purple;
    }



    </Style>
</head>
<body>
    <a href="home.php">Voltar</a>
    
    <div>
    <h1>Login</h1>
    <form action="testeLogin.php" method="POST">
    <input type="text" name="email" placeholder="Email">
    <br><br>
    <input type="Password" name="senha" placeholder="Senha">
    <br><br>
    <input class="InputSubmit" type="Submit" name="submit" value="Enviar" >
    </form>
    </div>
</body>
</html>