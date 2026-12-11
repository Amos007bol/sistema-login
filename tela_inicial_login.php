<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
   <!-- 
    <style>
         input {        
            box-sizing: border-box;
        } 
    </style>
    -->
 <style>
    body {
        background-color: #008080;
    }
    .login {
        width: 300px;
        height: 200px;
        margin-left: 38%;
        margin-top: 5%;
    }
    input {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        font-size: 20px;
        box-sizing: border-box;
    }
    h3 {
    margin-left: 35%;
    color: white; 
    }
    a {
        font-size: 20px;
    }
    a:hover {
        color: white;
    } 
    .erro {
        color: white;
        width: 100%;
        height: 30px;
        background-color: red;
    }
    .botao:hover {
        background-color: #deb887;
        cursor: pointer;
    }    
    input:focus {
        border: 2px solid blue;
        outline: none;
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
  session_start();
 ?>

 <h3>LOGIN V13</h3>
 <hr>

 <?php
  if(isset($_SESSION['nao_autenticado'])):

 ?>

 <div class="erro">
    <h3>Erro: Senha Inválida.</h3>
 </div>

 <?php
  endif;
  unset($_SESSION['nao_autenticado']);
 ?>

    <div class="login">
        <form action="login.php" method="POST">
            <input type="text" name="usuarios" placeholder="usuarios">
            <input type="password" name="senha" placeholder="senha">

            <input class="botao" type="submit" value="ENTRAR"><br><br>

            <a href="cad_usuarios.php">Cadastra-se</a><br><br>

            <a href="trocar_senha.php">Esqueceu a Senha</a><hr>
          
  

        </form>
    </div>
<!-- 
 <a href="senha_esquecida/trocar_senha.php">Esqueceu a Senha</a><hr>
-->
</body>
</html>