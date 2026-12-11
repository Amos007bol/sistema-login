<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel / DASHBOARD</title>

    <style>
        *{
            margin: 0;
        }
        body{
            background-color: #008080;
        }
        .principal{
            width: 800px;
            height: 1500px;
            border: solid 1px;
            margin-left: 30%;
        }
        .interna{
            width: 800px;
            height: 40px;
            background-color: #2f4f4f;
            margin: 0;
            color: white;
        }
        h3{
            text-align: center;
            line-height: 40px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
        h4{
            text-align: center;
            color: white;
        }
         h2{ /*h2*/
            color: white;
            line-height: 90px;
            margin-left: 20px;
        }
        p{ /*h2*/
            color: white;
            line-height: 90px;
            margin-left: 20px;
        }
    </style>
</head>
<body>
  
      <!--
       <header>
        <h1>Fast Táxi</h1>
        <nav>
        <a href="index.html">Home</a>
        <a href="cad_usuarios.php">Cadastro de Usuário</a>
        <a href="painel_logado.php">Painel Logado</a>
        <a href="tela_inicial_login.php">Tela Inicial Login</a>
        <a href="trocar_senha.php">Trocar Senha</a>
        </nav>
        </header> 
     -->  

    <?php
    include('verifica_login.php');
    ?>
    <h2>Olá, <?php echo $_SESSION['usuarios'];?> <a href="logout.php">Encerrar Sessão</a></h2> 
    <p>Olá, <?php echo $_SESSION['usuarios'];?> <a href="index.php">Ir Para o Site</a></p>
    
    <br>
    <hr>

    <div class="principal">
        <div class="interna">
            <h3>DASHBOARD DO USUÁRIOS</h3>
        </div>
        <hr>

    </div>
    <hr>
    <br>
    <h4>&copy; Fast Táxi Ltda</h4>
    <hr>
</body>
</html>