<?php 

if(isset($_POST['submit']))
{
    //print_r($_POST['nome']);
    //print_r($_POST['email']);
    //print_r($_POST['telefone']);

    include_once('config.php');

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $sexo = $_POST['genero'];
    $data_nasc = $_POST['data_nascimento'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $endereco = $_POST ['endereco'];
    
   $result = mysqli_query($conexao, "INSERT INTO usuarios(nome,email,senha,telefone,sexo,data_nasc,cidade,estado,endereco)
VALUES ('$nome','$email','$senha','$telefone','$sexo','$data_nasc','$cidade','$estado','$endereco')");

header("Location: login.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-image: linear-gradient(45deg,blue, purple);
        }
        .box{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            background-color: rgba(0, 0, 0, 0.5);
            padding: 15px;
            border-radius: 15px;
            width: 20%;
            color: white;
        }

        fieldset{
            border: solid 3px blueviolet;
        }

        legend{
            border: solid 1px blueviolet;
            text-align: center;
            background-color: blueviolet;
            border-radius: 10px;
            padding: 10px;
        }

        .Input-Box{
            position: relative;
        }
        .InputUser{
            background: none;
            border: none;
            border-bottom: 1px solid white;
            outline: none;
            font-size: 15px;
            width: 100%;
            letter-spacing: 2px;
            color: white;
        }

        .labelInput{
            position: absolute;
            top: 0px;
            left: 0px;
            pointer-events: none;
            transition: 0.5s;
        }

        .InputUser:focus ~ .labelInput , .InputUser:valid ~ .labelInput{
            top: -20px;
            font-size: 12px;
            color: darkviolet;
        }

        #data_nascimento{
            border: none;
            padding: 8px;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            
        }

        #submit{
            background-image: linear-gradient(45deg , rgb(255, 0, 255) , rgb(125, 0, 179));
            width: 100%;
            border: none;
            padding: 15px;
            color: white;
            font-size: 15px;
            cursor: pointer;
            border-radius: 15px ;
        }

        #submit:hover{
            background-image: linear-gradient(45deg ,purple, rgb(49, 0, 70));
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

    </style>
</head>
<body>
    <a href="home.php">Voltar</a>
    <div class="box">
        <form action="Formulario.php" method="Post">
            <Fieldset>
                <legend> <b>Formulario de Cadastro</b></legend>
                <br>
                <div class="Input-Box">
                    <input type="text" name="nome" id="nome" class="InputUser" required>
                    <label for="nome" class="labelInput">Nome Completo</label>
                </div>
                <br><br>
                <div class="Input-Box">
                    <input type="text" name="email" id="email" class="InputUser" required>
                    <label for="email" class="labelInput">Email</label>
                </div>
                <br>
                <div class="Input-Box">
                    <input type="password" name="senha" id="senha" class="InputUser" required>
                    <label for="senha" class="labelInput">senha</label>
                </div>
                <br><br>
                <div class="Input-Box">
                    <input type="text" name="telefone" id="telefone" class="InputUser" required>
                    <label for="telefone" class="labelInput">Telefone</label>
                </div>
                <br>
                <p>Sexo</p>
                <input type="radio" id="feminino" name="genero" value="feminino" required>
                <label for="feminino">Feminino</label>
                <br>
                 <input type="radio" id="masculino" name="genero" value="masculino" required>
                <label for="masculino">Masculino</label>
                <br>
                 <input type="radio" id="outro" name="genero" value="outro" required>
                <label for="outro">outro</label>
                <br><br>
                <div class="Input-Box">
                     <label for="data_bascimento"><b>Data de Nascimento</b></label>
                    <input type="date" name="data_nascimento" id="data_nascimento" class="InputUser" required>
                </div>
                <br><br>
                <div class="Input-Box">
                    <input type="text" name="cidade" id="cidade" class="InputUser" required>
                    <label for="cidade" class="labelInput">Cidade</label>
                </div>
                <br><br>
                <div class="Input-Box">
                    <input type="text" name="estado" id="estado" class="InputUser" required>
                    <label for="estado" class="labelInput">Estado</label>
                </div>
                <br><br>
                <div class="Input-Box">
                    <input type="text" name="endereco" id="endereco" class="InputUser" required>
                    <label for="endereco" class="labelInput">Endereço</label>
                </div>
                <br><br>
                <input type="submit" name="submit" id="submit">
            </Fieldset>
        </form>
    </div>
</body>
</html>