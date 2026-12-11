<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário</title>

    <style>
       body {
        background-color: #008080;
       }
       p{
        font-size: 30px;
        color: white;
       }
       input{
        margin: 5px;
        padding: 10px;
        font-size: 18px;
        border-radius: 4px;
       }
       .botao{
        border-radius: 4px;
        width: 110px;
       }
       .botao:hover{
        background-color: #deb887;
        cursor: pointer;
       } 
       input::placeholder{
        color: black;
       }
       a{
        color: white;
        font-size: 20px;
       }
       form{
        margin-left: 40%;
       }
       h4{
        background-color: red;
       }
       h5{
        background-color: green;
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
    include('conexao.php');
    //Capturando as VAR
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $usuarios = htmlspecialchars($_POST['usuarios']); 
        $cpf = htmlspecialchars($_POST['cpf']);
        $data_nascimento = htmlspecialchars($_POST['data_nascimento']); 
        $data_nasc_sql = date('Y-m-d', strtotime($data_nascimento));
        
        $senha = htmlspecialchars($_POST['senha']);
        $conf_senha = htmlspecialchars($_POST['conf_senha']); 

        if($senha === $conf_senha){
            $sql = "SELECT *FROM usuarios where usuarios = '$usuarios'";
            $retorno = $con->query($sql);
            $registro = $retorno->num_rows; 

        if($registro){
            echo "<h4 style='color:white; text-align:center; font-size:25px'>Esse usuarios ja existe, tente outro!</h4>";
        }else{
            $hashsenha = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios(usuarios,cpf,data_nascimento,senha)values('$usuarios','$cpf','$data_nasc_sql','$hashsenha')";
            $retorno=$con->query($sql);

            if($retorno==true){
                echo "<h5 style='color:white; text-align:center; font-size:25px'>CADASTRO REALIZADO COM SUCESSO!</h5>";
            }else{
                echo "<h4 style='color:white; text-align:center; font-size:25px'>Usuarios não cadastrado no banco de dados!</h4>";
            }
        }    

            }else{
                echo "<h4 style='color:white; text-align:center; font-size:25px'>As senhas não coicidem!</h4>";

      }
    }

    ?>
    
<p>Cadastro de Usuários:</p>
<a href="tela_inicial_login.php">Fazer Login</a>
<hr>
<div class="blococadastro">
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
        <input type="text" name="usuarios" placeholder="Usuarios:" required><br>
        <input type="text" name="cpf" placeholder="CPF:" required><br> 
        <input type="date" name="data_nascimento" placeholder="Data de Nascimento:" required><br>

          <input type="password" name="senha" placeholder="Senha:" required><br>
          <input type="password" name="conf_senha" placeholder="Confirme sua Senha:" required><br>  

          <input class="botao" type="submit" value="cadastrar"> |
          <input class="botao" type="reset" value="Limpar">
    </form>
    <hr>
</div>
</body>
</html>