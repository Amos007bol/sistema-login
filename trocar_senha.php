 <!DOCTYPE html>
 <html lang="pt-br">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trocar a Senha</title>

    <style>
        body{
            background-color: #008080;
        }
        input{
            padding: 10px;
            font-size: 18px;
            box-sizing: border-box;
            margin-bottom: 8px;
        }
        input::placeholder{
            color: black;
        }
        .botao{
            width: 240px;
            border-radius: 8px;
        }
        label{
            font-size: 18px;
            color: white;
        }
        h1{
            color: white;
        }
        .botao:hover{
            cursor: pointer;
            background-color: #DEB887;
        }
    </style>
 </head>
 <body>
<!-- Não Está na Pasta senha esquecida
 <form action="cadastra_nova_senha.php" method="POST">
    Site: color css
-->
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

    <hr>
    <h1>Trocar Senha:</h1>
    <hr>
    <div class="senha">
        <form action="cadastrar_nova_senha.php" method="POST">
            <input type="text" name="usuarios" placeholder="Digite o Usuarios:" required><br>
            <input type="text" name="cpf" placeholder="Digite o CPF:" required><br>
            <label for="data">Data de Nascimento:</label><br>
            <input type="date" id="data" name="data_nascimento" required><br> 
            <input type="password" name="senha" placeholder="Digite nova Senha:" required><br>
            <input type="password" name="conf_senha" placeholder="Confirme nova Senha:" required><br> 
            <hr>
            <hr>
            <input class="botao" type="submit" value="Cadastrar Nova Senha"> 
        </form>
    </div>

 </body>
 </html>